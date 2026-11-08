<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $filter = (string) $request->get('filter', 'all');
        $sort = (string) $request->get('sort', 'newest');

        $query = Product::with('category');

        switch ($filter) {
            case 'active':
                $query->where('is_active', true);
                break;
            case 'inactive':
                $query->where('is_active', false);
                break;
            case 'featured':
                $query->where('is_featured', true);
                break;
            case 'not_featured':
                $query->where('is_featured', false);
                break;
            case 'low_stock':
                $query->where('stock', '<', 10);
                break;
        }

        switch ($sort) {
            case 'featured_first':
                $query->orderByDesc('is_featured')->orderByDesc('created_at');
                break;
            case 'active_first':
                $query->orderByDesc('is_active')->orderByDesc('created_at');
                break;
            case 'price_asc':
                $query->orderByRaw('COALESCE(discount_price, price) ASC');
                break;
            case 'price_desc':
                $query->orderByRaw('COALESCE(discount_price, price) DESC');
                break;
            case 'stock_asc':
                $query->orderBy('stock')->orderByDesc('created_at');
                break;
            case 'name_asc':
                $query->orderBy('name');
                break;
            case 'newest':
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'inactive' => Product::where('is_active', false)->count(),
            'featured' => Product::where('is_featured', true)->count(),
            'not_featured' => Product::where('is_featured', false)->count(),
            'low_stock' => Product::where('stock', '<', 10)->count(),
        ];

        return view('admin.products.index', compact('products', 'filter', 'sort', 'counts'));
    }

    public function toggleActive(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);

        return back()->with('success', $product->is_active
            ? 'محصول «' . $product->name . '» فعال شد.'
            : 'محصول «' . $product->name . '» غیرفعال شد.');
    }

    public function toggleFeatured(Product $product)
    {
        $product->update(['is_featured' => !$product->is_featured]);

        return back()->with('success', $product->is_featured
            ? 'محصول «' . $product->name . '» به بخش ویژه اضافه شد.'
            : 'محصول «' . $product->name . '» از بخش ویژه حذف شد.');
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:6144',
            'main_image_index' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'variants' => 'nullable|array',
            'variants.*.name' => 'required_with:variants|string|max:255',
            'variants.*.color' => 'nullable|string|max:50',
            'variants.*.size' => 'nullable|string|max:50',
            'variants.*.price' => 'nullable|numeric|min:0',
            'variants.*.stock' => 'required_with:variants|integer|min:0',
            'variants.*.sku' => 'nullable|string|max:100',
        ], [
            'name.required' => 'نام محصول الزامی است.',
            'name.max' => 'نام محصول نباید بیشتر از ۲۵۵ کاراکتر باشد.',
            'category_id.required' => 'دسته‌بندی الزامی است.',
            'category_id.exists' => 'دسته‌بندی انتخاب‌شده معتبر نیست.',
            'price.required' => 'قیمت الزامی است.',
            'price.numeric' => 'قیمت باید عدد باشد.',
            'price.min' => 'قیمت نباید منفی باشد.',
            'discount_price.numeric' => 'قیمت تخفیف باید عدد باشد.',
            'discount_price.min' => 'قیمت تخفیف نباید منفی باشد.',
            'discount_price.lt' => 'قیمت تخفیف باید کمتر از قیمت اصلی باشد.',
            'stock.required' => 'موجودی الزامی است.',
            'stock.integer' => 'موجودی باید عدد صحیح باشد.',
            'stock.min' => 'موجودی نباید منفی باشد.',
            'images.required' => 'حداقل یک تصویر الزامی است.',
            'images.*.image' => 'فایل انتخابی باید تصویر باشد.',
            'images.*.mimes' => 'فرمت تصویر باید jpg، jpeg، png، gif یا webp باشد.',
            'images.*.max' => 'حجم تصویر نباید بیشتر از ۶ مگابایت باشد.',
            'main_image_index.required' => 'تصویر اصلی مشخص نشده است.',
            'variants.*.name.required_with' => 'نام گزینه الزامی است.',
            'variants.*.name.max' => 'نام گزینه نباید بیشتر از ۲۵۵ کاراکتر باشد.',
            'variants.*.color.max' => 'رنگ نباید بیشتر از ۵۰ کاراکتر باشد.',
            'variants.*.size.max' => 'سایز نباید بیشتر از ۵۰ کاراکتر باشد.',
            'variants.*.price.min' => 'قیمت گزینه نباید منفی باشد.',
            'variants.*.stock.required_with' => 'موجودی گزینه الزامی است.',
            'variants.*.stock.integer' => 'موجودی گزینه باید عدد صحیح باشد.',
            'variants.*.stock.min' => 'موجودی گزینه نباید منفی باشد.',
            'variants.*.sku.max' => 'کد محصول نباید بیشتر از ۱۰۰ کاراکتر باشد.',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $totalStock = $validated['stock'];
            if ($request->has('variants')) {
                $totalStock = 0;
                foreach ($request->variants as $v) {
                    $totalStock += (int)($v['stock'] ?? 0);
                }
            }

            $product = Product::create([
                'name' => $validated['name'],
                'category_id' => $validated['category_id'],
                'description' => $validated['description'],
                'price' => $validated['price'],
                'discount_price' => $validated['discount_price'],
                'stock' => $totalStock,
                'slug' => Str::slug($validated['name']),
                'is_active' => $request->has('is_active'),
                'is_featured' => $request->has('is_featured'),
            ]);

            $mainIndex = $request->input('main_image_index', 0);
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                    'is_main' => ($index == $mainIndex),
                    'sort_order' => $index,
                ]);
            }

            if ($request->has('variants')) {
                foreach ($request->variants as $variantData) {
                    if (!empty($variantData['name'])) {
                        ProductVariant::create([
                            'product_id' => $product->id,
                            'name' => $variantData['name'],
                            'attributes' => [
                                'color' => $variantData['color'] ?? null,
                                'size' => $variantData['size'] ?? null,
                            ],
                            'price' => $variantData['price'] ?: null,
                            'stock' => $variantData['stock'] ?? 0,
                            'sku' => $variantData['sku'] ?? null,
                            'is_active' => true,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'محصول و واریانت‌ها با موفقیت ایجاد شدند.');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:6144',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'variants' => 'nullable|array',
            'variants.*.id' => 'nullable|integer|exists:product_variants,id',
            'variants.*.name' => 'required_with:variants|string|max:255',
            'variants.*.color' => 'nullable|string|max:50',
            'variants.*.size' => 'nullable|string|max:50',
            'variants.*.price' => 'nullable|numeric|min:0',
            'variants.*.stock' => 'required_with:variants|integer|min:0',
            'variants.*.sku' => 'nullable|string|max:100',
        ], [
            'name.required' => 'نام محصول الزامی است.',
            'name.max' => 'نام محصول نباید بیشتر از ۲۵۵ کاراکتر باشد.',
            'category_id.required' => 'دسته‌بندی الزامی است.',
            'category_id.exists' => 'دسته‌بندی انتخاب‌شده معتبر نیست.',
            'price.required' => 'قیمت الزامی است.',
            'price.numeric' => 'قیمت باید عدد باشد.',
            'price.min' => 'قیمت نباید منفی باشد.',
            'discount_price.numeric' => 'قیمت تخفیف باید عدد باشد.',
            'discount_price.min' => 'قیمت تخفیف نباید منفی باشد.',
            'discount_price.lt' => 'قیمت تخفیف باید کمتر از قیمت اصلی باشد.',
            'stock.required' => 'موجودی الزامی است.',
            'stock.integer' => 'موجودی باید عدد صحیح باشد.',
            'stock.min' => 'موجودی نباید منفی باشد.',
            'images.*.image' => 'فایل انتخابی باید تصویر باشد.',
            'images.*.mimes' => 'فرمت تصویر باید jpg، jpeg، png، gif یا webp باشد.',
            'images.*.max' => 'حجم تصویر نباید بیشتر از ۶ مگابایت باشد.',
            'variants.*.name.required_with' => 'نام گزینه الزامی است.',
            'variants.*.name.max' => 'نام گزینه نباید بیشتر از ۲۵۵ کاراکتر باشد.',
            'variants.*.color.max' => 'رنگ نباید بیشتر از ۵۰ کاراکتر باشد.',
            'variants.*.size.max' => 'سایز نباید بیشتر از ۵۰ کاراکتر باشد.',
            'variants.*.price.min' => 'قیمت گزینه نباید منفی باشد.',
            'variants.*.stock.required_with' => 'موجودی گزینه الزامی است.',
            'variants.*.stock.integer' => 'موجودی گزینه باید عدد صحیح باشد.',
            'variants.*.stock.min' => 'موجودی گزینه نباید منفی باشد.',
            'variants.*.sku.max' => 'کد محصول نباید بیشتر از ۱۰۰ کاراکتر باشد.',
        ]);

        DB::transaction(function () use ($request, $validated, $product) {
            if ($request->has('delete_images')) {
                $imagesToDelete = ProductImage::whereIn('id', $request->input('delete_images'))->get();
                foreach ($imagesToDelete as $img) {
                    Storage::disk('public')->delete($img->image);
                    $img->delete();
                }
            }

            if ($request->hasFile('images')) {
                $currentCount = $product->images()->count();
                $mainIndex = $request->input('new_main_image_index', 0);
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $path,
                        'is_main' => ($index == $mainIndex),
                        'sort_order' => $currentCount + $index,
                    ]);
                }
            }

            if ($request->has('set_main_image_id')) {
                $product->images()->update(['is_main' => false]);
                ProductImage::where('id', $request->input('set_main_image_id'))->update(['is_main' => true]);
            }

            $totalStock = $validated['stock'];
            if ($request->has('variants')) {
                $totalStock = 0;
                foreach ($request->variants as $v) {
                    $totalStock += (int)($v['stock'] ?? 0);
                }
            }

            $product->update([
                'name' => $validated['name'],
                'category_id' => $validated['category_id'],
                'description' => $validated['description'],
                'price' => $validated['price'],
                'discount_price' => $validated['discount_price'],
                'stock' => $totalStock,
                'slug' => Str::slug($validated['name']),
                'is_active' => $request->has('is_active'),
                'is_featured' => $request->has('is_featured'),
            ]);

            $submittedVariantIds = [];
            if ($request->has('variants')) {
                foreach ($request->variants as $variantData) {
                    if (!empty($variantData['name'])) {
                        if (!empty($variantData['id'])) {
                            $variant = ProductVariant::findOrFail($variantData['id']);
                            $variant->update([
                                'name' => $variantData['name'],
                                'attributes' => ['color' => $variantData['color'] ?? null, 'size' => $variantData['size'] ?? null],
                                'price' => $variantData['price'] ?: null,
                                'stock' => $variantData['stock'] ?? 0,
                                'sku' => $variantData['sku'] ?? null,
                            ]);
                            $submittedVariantIds[] = $variant->id;
                        } else {
                            $newVariant = ProductVariant::create([
                                'product_id' => $product->id,
                                'name' => $variantData['name'],
                                'attributes' => ['color' => $variantData['color'] ?? null, 'size' => $variantData['size'] ?? null],
                                'price' => $variantData['price'] ?: null,
                                'stock' => $variantData['stock'] ?? 0,
                                'sku' => $variantData['sku'] ?? null,
                                'is_active' => true,
                            ]);
                            $submittedVariantIds[] = $newVariant->id;
                        }
                    }
                }
            }

            ProductVariant::where('product_id', $product->id)
                ->whereNotIn('id', $submittedVariantIds)
                ->delete();
        });

        return redirect()->route('admin.products.index')->with('success', 'محصول و واریانت‌ها با موفقیت به‌روزرسانی شدند.');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->image);
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'محصول با موفقیت حذف شد.');
    }
}