<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\UserAddress;
use App\Services\CartVariantService;
use App\Services\PartnerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartVariantService $cartVariants
    ) {}

    private function partnerRate(): int
    {
        try {
            return max(1, (int) app(PartnerService::class)->settings()['price_rate']);
        } catch (\Throwable $e) {
            return 50000;
        }
    }

    private function partnerImageUrls(string $image): array
    {
        $image = trim($image);

        if ($image === '') {
            return ['', ''];
        }

        $path = parse_url($image, PHP_URL_PATH) ?: $image;
        $file = basename($path);

        if ($file === '') {
            return [$image, ''];
        }

        $isFakestore = str_contains($image, 'fakestoreapi.com/img/');
        $isAmazon = str_contains($image, 'm.media-amazon.com/images/I/');

        if (!$isFakestore && !$isAmazon) {
            return [$image, ''];
        }

        $exact = 'https://m.media-amazon.com/images/I/' . $file;
        $baseName = explode('.', $file)[0];
        $base = $baseName ? 'https://m.media-amazon.com/images/I/' . $baseName . '.jpg' : '';

        return [
            $exact,
            ($base && $base !== $exact) ? $base : ''
        ];
    }

    private function normalizePartnerItems($raw): array
    {
        if (is_string($raw)) {
            $raw = json_decode($raw, true);
        }

        if (!is_array($raw)) {
            return [];
        }

        $rate = $this->partnerRate();
        $items = [];

        foreach ($raw as $item) {
            if (!is_array($item)) {
                continue;
            }

            $id = (int) ($item['id'] ?? 0);
            if ($id <= 0) {
                continue;
            }

            [$image, $fallback] = $this->partnerImageUrls((string) ($item['image'] ?? ''));

            $price = (float) ($item['price'] ?? 0);
            $priceToman = (int) ($item['price_toman'] ?? 0);

            if ($priceToman <= 0 && $price > 0) {
                $priceToman = (int) round($price * $rate);
            }

            $items[] = [
                'id' => $id,
                'title' => trim((string) ($item['title'] ?? 'محصول همکار')),
                'image' => $image,
                'image_fallback' => $fallback,
                'price' => $price,
                'price_toman' => $priceToman,
                'quantity' => max(1, (int) ($item['quantity'] ?? 1)),
                'category' => trim((string) ($item['category'] ?? '')),
                'external_link' => trim((string) ($item['external_link'] ?? '')) ?: 'https://fakestoreapi.com/products/' . $id,
            ];
        }

        $merged = [];

        foreach ($items as $item) {
            $id = $item['id'];

            if (isset($merged[$id])) {
                $merged[$id]['quantity'] += $item['quantity'];
            } else {
                $merged[$id] = $item;
            }
        }

        return array_values($merged);
    }

    private function syncPartnerSession(): array
    {
        $items = $this->normalizePartnerItems(session('partner_cart', '[]'));

        if (empty($items)) {
            session()->forget(['partner_cart', 'partner_cart_display', 'show_partner_cart']);
            return [];
        }

        session([
            'partner_cart' => json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'partner_cart_display' => $items,
            'show_partner_cart' => true,
        ]);

        return $items;
    }

    public function index()
    {
        $user = Auth::user()->load('addresses');
        $cart = $user->cart;

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'سبد خرید شما خالی است.');
        }

        $cart->load(['items.product.category', 'items.product.variants', 'items.variant']);

        $variantResult = $this->cartVariants->normalizeCartItems($cart);

        if (!empty($variantResult['errors'])) {
            return redirect()->route('cart.index')
                ->with('error', implode(' | ', $variantResult['errors']));
        }

        $this->syncPartnerSession();

        $cart->load(['items.product.category', 'items.product.variants', 'items.variant']);

        $addresses = $user->addresses;

        return view('checkout.index', compact('cart', 'addresses'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'سبد خرید شما خالی است.');
        }

        $rules = [
            'payment_method' => 'required|in:online,cod',
            'coupon_code' => 'nullable|string',
            'address_id' => 'nullable|exists:user_addresses,id',
            'save_address' => 'nullable|boolean',
            'notes' => 'nullable|string|max:2000',
        ];

        if (!$request->filled('address_id')) {
            $rules += [
                'full_name' => 'required|string|max:255',
                'phone' => ['required', 'string', 'regex:/^09[0-9]{9}$/'],
                'province' => 'required|string|max:100',
                'city' => 'required|string|max:100',
                'address' => 'required|string',
                'postal_code' => 'nullable|string|max:20',
            ];
        }

        $validated = $request->validate($rules);

        $address = null;

        if (!empty($validated['address_id'])) {
            $address = UserAddress::where('user_id', $user->id)
                ->find($validated['address_id']);

            if (!$address) {
                return back()->with('error', 'آدرس انتخاب‌شده معتبر نیست.');
            }
        }

        if ($address) {
            $shipping = [
                'full_name' => $address->full_name,
                'phone' => $address->phone,
                'province' => $address->province,
                'city' => $address->city,
                'address' => $address->address,
                'postal_code' => $address->postal_code,
            ];

            $saveNewAddress = false;
        } else {
            $shipping = [
                'full_name' => $validated['full_name'],
                'phone' => $validated['phone'],
                'province' => $validated['province'],
                'city' => $validated['city'],
                'address' => $validated['address'],
                'postal_code' => $validated['postal_code'] ?? null,
            ];

            $saveNewAddress = $request->boolean('save_address');
        }

        $cart->load(['items.product', 'items.product.variants', 'items.variant']);

        $variantResult = $this->cartVariants->normalizeCartItems($cart);

        if (!empty($variantResult['errors'])) {
            return back()->with('error', implode(' | ', $variantResult['errors']));
        }

        $subtotal = 0;
        $orderItemsData = [];

        foreach ($cart->items as $item) {
            $product = $item->product;
            $variant = $item->variant;

            if (!$product) {
                return back()->with('error', 'یکی از محصولات سبد دیگر موجود نیست.');
            }

            if ($product->variants->count() > 0 && !$variant) {
                return back()->with('error', "برای محصول '{$product->name}' باید یک گزینه (رنگ/سایز) انتخاب کنید.");
            }

            $availableStock = $variant ? (int) $variant->stock : (int) $product->stock;
            $label = $variant ? $product->name . ' (' . $variant->name . ')' : $product->name;

            if ($item->quantity < 1 || $availableStock < $item->quantity) {
                return back()->with('error', "موجودی '{$label}' کافی نیست.");
            }

            $unitPrice = (int) $item->unit_price;
            $itemSubtotal = $unitPrice * (int) $item->quantity;
            $subtotal += $itemSubtotal;

            $orderItemsData[] = [
                'product_id' => $product->id,
                'variant_id' => $variant ? $variant->id : null,
                'product_name' => $product->name,
                'variant_name' => $variant ? $variant->name : null,
                'price' => $unitPrice,
                'quantity' => (int) $item->quantity,
                'subtotal' => $itemSubtotal,
            ];
        }

        $shippingCost = 0;
        $discountAmount = 0;
        $coupon = null;

        if (!empty($validated['coupon_code'])) {
            $coupon = Coupon::where('code', $validated['coupon_code'])->first();

            if (!$coupon || !$coupon->isValid()) {
                return back()->with('error', 'کد تخفیف نامعتبر یا منقضی شده است.');
            }

            if ($subtotal < $coupon->min_order_amount) {
                return back()->with('error', 'مبلغ سفارش برای استفاده از این کد تخفیف کافی نیست.');
            }

            $discountAmount = $coupon->calculateDiscount($subtotal);
        }

        $total = $subtotal + $shippingCost - $discountAmount;
        $partnerItems = $this->normalizePartnerItems(session('partner_cart', '[]'));
        $notes = $validated['notes'] ?? null;
        $order = null;

        try {
            DB::transaction(function () use (
                $user,
                $cart,
                $shipping,
                $subtotal,
                $shippingCost,
                $discountAmount,
                $total,
                $orderItemsData,
                $coupon,
                $partnerItems,
                $saveNewAddress,
                $notes,
                &$order
            ) {
                $order = Order::create([
                    'user_id' => $user->id,
                    'order_number' => 'ORD-' . time() . '-' . rand(1000, 9999),
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shippingCost,
                    'discount_amount' => $discountAmount,
                    'total' => $total,
                    'notes' => $notes,
                    'status' => 'pending',
                    'payment_status' => 'pending',
                    'payment_method' => request('payment_method'),
                    'full_name' => $shipping['full_name'],
                    'phone' => $shipping['phone'],
                    'province' => $shipping['province'],
                    'city' => $shipping['city'],
                    'address' => $shipping['address'],
                    'postal_code' => $shipping['postal_code'],
                    'coupon_id' => $coupon ? $coupon->id : null,
                ]);

                if (!empty($partnerItems)) {
                    $order->update(['partner_items' => $partnerItems]);
                }

                foreach ($orderItemsData as $itemData) {
                    $product = Product::lockForUpdate()->findOrFail($itemData['product_id']);

                    if ($itemData['variant_id']) {
                        $variant = ProductVariant::lockForUpdate()->findOrFail($itemData['variant_id']);

                        if ($variant->stock < $itemData['quantity']) {
                            throw new \Exception("موجودی گزینه {$variant->name} کافی نیست.");
                        }

                        $variant->decrement('stock', $itemData['quantity']);
                    }

                    if ($product->stock < $itemData['quantity']) {
                        throw new \Exception("موجودی محصول {$product->name} کافی نیست.");
                    }

                    $product->decrement('stock', $itemData['quantity']);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $itemData['product_id'],
                        'variant_id' => $itemData['variant_id'],
                        'product_name' => $itemData['product_name'],
                        'variant_name' => $itemData['variant_name'],
                        'price' => $itemData['price'],
                        'quantity' => $itemData['quantity'],
                        'subtotal' => $itemData['subtotal'],
                    ]);
                }

                if ($coupon) {
                    $coupon->increment('used_count');
                }

                if ($saveNewAddress) {
                    $isFirstAddress = $user->addresses()->count() === 0;

                    if ($isFirstAddress) {
                        $user->addresses()->update(['is_default' => false]);
                    }

                    $user->addresses()->create([
                        'label' => 'آدرس سفارش ' . $order->order_number,
                        'full_name' => $shipping['full_name'],
                        'phone' => $shipping['phone'],
                        'province' => $shipping['province'],
                        'city' => $shipping['city'],
                        'address' => $shipping['address'],
                        'postal_code' => $shipping['postal_code'],
                        'is_default' => $isFirstAddress,
                    ]);
                }

                $cart->items()->delete();
            });

            session()->forget(['partner_cart', 'partner_cart_display', 'show_partner_cart']);

            return redirect()->route('orders.success', ['order' => $order->id])
                ->with('success', 'سفارش شما با موفقیت ثبت شد.');
        } catch (\Exception $e) {
            return back()->with('error', 'خطا در ثبت سفارش: ' . $e->getMessage());
        }
    }
}