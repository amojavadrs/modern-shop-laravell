<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Services\CartVariantService;
use App\Services\PartnerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function __construct(
        protected CartVariantService $cartVariants
    ) {}

    private function getOrCreateCart()
    {
        if (Auth::check()) {
            return Auth::user()->cart ?? Auth::user()->cart()->create();
        }

        $sessionId = Session::getId();
        $cart = Cart::where('session_id', $sessionId)->first();

        if (!$cart) {
            $cart = Cart::create(['session_id' => $sessionId]);
        }

        return $cart;
    }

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

    private function putPartnerSession(array $items): void
    {
        if (empty($items)) {
            Session::forget(['partner_cart', 'partner_cart_display', 'show_partner_cart']);
            return;
        }

        Session::put([
            'partner_cart' => json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'partner_cart_display' => $items,
            'show_partner_cart' => true,
        ]);
    }

    private function getTotalCartCount()
    {
        $mainCartCount = 0;

        if (Auth::check()) {
            $cart = Auth::user()->cart;
            if ($cart) {
                $mainCartCount = (int) $cart->items()->sum('quantity');
            }
        } else {
            $sessionId = Session::getId();
            if ($sessionId) {
                $cart = Cart::where('session_id', $sessionId)->first();
                if ($cart) {
                    $mainCartCount = (int) $cart->items()->sum('quantity');
                }
            }
        }

        $partnerItems = $this->normalizePartnerItems(Session::get('partner_cart', '[]'));
        $partnerCartCount = 0;

        foreach ($partnerItems as $item) {
            $partnerCartCount += (int) ($item['quantity'] ?? 1);
        }

        return $mainCartCount + $partnerCartCount;
    }

    public function index()
    {
        $cart = $this->getOrCreateCart();

        $this->cartVariants->normalizeCartItems($cart);

        $cart->load(['items.product.category', 'items.product.variants', 'items.variant']);

        $partnerItems = $this->normalizePartnerItems(Session::get('partner_cart', '[]'));
        $this->putPartnerSession($partnerItems);

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $requestedQty = (int) $request->input('quantity', 1);
        $variantId = $request->input('variant_id') ?: null;

        $variants = $product->variants;
        $variant = null;

        if ($variants->count() > 0) {
            if ($variantId) {
                $variant = $variants->firstWhere('id', (int) $variantId);

                if (!$variant) {
                    $msg = 'گزینه انتخاب‌شده معتبر نیست.';

                    return $request->expectsJson()
                        ? response()->json(['success' => false, 'message' => $msg])
                        : back()->with('error', $msg);
                }
            } else {
                $variant = $this->cartVariants->defaultVariant($product, $requestedQty);

                if (!$variant) {
                    $msg = 'برای این محصول گزینه‌ای با موجودی پیدا نشد.';

                    return $request->expectsJson()
                        ? response()->json(['success' => false, 'message' => $msg])
                        : back()->with('error', $msg);
                }

                $variantId = $variant->id;
            }

            $availableStock = (int) $variant->stock;
            $unitPrice = (int) ($variant->price ?: $product->final_price);
        } else {
            $variant = null;
            $availableStock = (int) $product->stock;
            $unitPrice = (int) $product->final_price;
        }

        if ($requestedQty < 1 || $requestedQty > $availableStock) {
            $msg = 'موجودی کافی نیست (حداکثر ' . $availableStock . ' عدد).';

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $msg])
                : back()->with('error', $msg);
        }

        $cart = $this->getOrCreateCart();

        $cartItem = $cart->items()
            ->where('product_id', $product->id)
            ->where('variant_id', $variantId)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $requestedQty;

            if ($newQuantity > $availableStock) {
                $msg = 'موجودی این گزینه فقط ' . $availableStock . ' عدد است.';

                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $msg])
                    : back()->with('error', $msg);
            }

            $cartItem->update([
                'quantity' => $newQuantity,
                'price' => $unitPrice,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'variant_id' => $variantId,
                'quantity' => $requestedQty,
                'price' => $unitPrice,
            ]);
        }

        $successMessage = 'محصول به سبد اضافه شد';

        if ($variant) {
            $successMessage .= ' — گزینه: ' . $variant->name;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
                'totalCartCount' => $this->getTotalCartCount(),
            ]);
        }

        return back()->with('success', $successMessage);
    }

    public function update(Request $request, $itemId)
    {
        $cart = $this->getOrCreateCart();
        $item = $cart->items()->with(['product.variants', 'variant'])->findOrFail($itemId);

        $ensure = $this->cartVariants->ensureCartItemHasVariant($item);

        if (($ensure['status'] ?? '') === 'error') {
            $message = $ensure['message'] ?? 'مشکلی در سبد خرید وجود دارد.';

            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message]);
            }

            return back()->with('error', $message);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $newQuantity = (int) $request->quantity;
        $maxStock = $item->variant ? (int) $item->variant->stock : (int) $item->product->stock;

        if ($newQuantity > $maxStock) {
            $message = "متأسفانه موجودی این گزینه فقط {$maxStock} عدد است.";

            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message]);
            }

            return back()->with('error', $message);
        }

        $item->update(['quantity' => $newQuantity]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'سبد خرید به‌روزرسانی شد.']);
        }

        return back()->with('success', 'سبد خرید به‌روزرسانی شد.');
    }

    public function remove($itemId)
    {
        $cart = $this->getOrCreateCart();
        $cartItem = $cart->items()->findOrFail($itemId);
        $cartItem->delete();

        return back()->with('success', 'محصول از سبد خرید حذف شد.');
    }

    public function syncPartnerCart(Request $request)
    {
        $items = $this->normalizePartnerItems($request->input('items', []));
        $this->putPartnerSession($items);

        return response()->json([
            'success' => true,
            'totalCartCount' => $this->getTotalCartCount(),
        ]);
    }

    public function updatePartnerQuantity(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $items = $this->normalizePartnerItems(Session::get('partner_cart', '[]'));
        $newQuantity = (int) $request->input('quantity');
        $found = false;

        foreach ($items as &$item) {
            if ((int) $item['id'] === (int) $id) {
                $item['quantity'] = max(1, $newQuantity);
                $found = true;
                break;
            }
        }

        if (!$found) {
            return redirect()->route('cart.index')->with('error', 'محصول همکار در سبد یافت نشد.');
        }

        $this->putPartnerSession($items);

        return redirect()->route('cart.index')->with('success', 'تعداد محصول همکار به‌روزرسانی شد.');
    }

    public function removePartner($id)
    {
        $items = $this->normalizePartnerItems(Session::get('partner_cart', '[]'));

        $items = array_values(array_filter($items, static function ($item) use ($id) {
            return (int) $item['id'] !== (int) $id;
        }));

        $this->putPartnerSession($items);

        return redirect()->route('cart.index')->with('success', 'محصول همکار از سبد حذف شد.');
    }

    public function count()
    {
        return response()->json(['total' => $this->getTotalCartCount()]);
    }
}