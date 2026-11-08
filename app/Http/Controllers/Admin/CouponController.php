<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->paginate(15);
        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|string',
            'expires_at' => 'nullable|string',
            'is_active' => 'boolean',
        ], [
            'code.required' => 'کد تخفیف الزامی است.',
            'code.string' => 'کد تخفیف باید متن باشد.',
            'code.max' => 'کد تخفیف نباید بیشتر از ۵۰ کاراکتر باشد.',
            'code.unique' => 'این کد تخفیف قبلاً ثبت شده است.',

            'discount_type.required' => 'نوع تخفیف الزامی است.',
            'discount_type.in' => 'نوع تخفیف معتبر نیست.',

            'discount_value.required' => 'مقدار تخفیف الزامی است.',
            'discount_value.numeric' => 'مقدار تخفیف باید عدد باشد.',
            'discount_value.min' => 'مقدار تخفیف نباید منفی باشد.',

            'min_order_amount.numeric' => 'حداقل مبلغ سفارش باید عدد باشد.',
            'min_order_amount.min' => 'حداقل مبلغ سفارش نباید منفی باشد.',

            'max_discount.numeric' => 'حداکثر تخفیف باید عدد باشد.',
            'max_discount.min' => 'حداکثر تخفیف نباید منفی باشد.',

            'usage_limit.integer' => 'محدودیت استفاده باید عدد صحیح باشد.',
            'usage_limit.min' => 'محدودیت استفاده باید حداقل ۱ باشد.',
        ], [
            'code' => 'کد تخفیف',
            'discount_type' => 'نوع تخفیف',
            'discount_value' => 'مقدار تخفیف',
            'min_order_amount' => 'حداقل مبلغ سفارش',
            'max_discount' => 'حداکثر تخفیف',
            'usage_limit' => 'محدودیت استفاده',
            'starts_at' => 'تاریخ شروع',
            'expires_at' => 'تاریخ پایان',
            'is_active' => 'وضعیت فعال',
        ]);

        foreach (['starts_at', 'expires_at'] as $field) {
            $value = trim($validated[$field] ?? '');
            if ($value === '') {
                $validated[$field] = null;
                continue;
            }
            try {
                $parts = explode(' ', $value);
                $datePart = $parts[0];
                $timePart = isset($parts[1]) ? $parts[1] : '00:00';

                $carbon = \Morilog\Jalali\Jalalian::fromFormat('Y/m/d H:i', $datePart . ' ' . $timePart)->toCarbon();
                $validated[$field] = $carbon;
            } catch (\Exception $e) {
                return back()->withErrors([$field => 'فرمت تاریخ نامعتبر است. مثال: 1405/08/04 15:03'])->withInput();
            }
        }

        $validated['is_active'] = $request->has('is_active');

        Coupon::create($validated);

        return redirect()->route('admin.coupons.index')->with('success', 'کد تخفیف با موفقیت ایجاد شد.');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code,' . $coupon->id,
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|string',
            'expires_at' => 'nullable|string',
            'is_active' => 'boolean',
        ], [
            'code.required' => 'کد تخفیف الزامی است.',
            'code.string' => 'کد تخفیف باید متن باشد.',
            'code.max' => 'کد تخفیف نباید بیشتر از ۵۰ کاراکتر باشد.',
            'code.unique' => 'این کد تخفیف قبلاً ثبت شده است.',

            'discount_type.required' => 'نوع تخفیف الزامی است.',
            'discount_type.in' => 'نوع تخفیف معتبر نیست.',

            'discount_value.required' => 'مقدار تخفیف الزامی است.',
            'discount_value.numeric' => 'مقدار تخفیف باید عدد باشد.',
            'discount_value.min' => 'مقدار تخفیف نباید منفی باشد.',

            'min_order_amount.numeric' => 'حداقل مبلغ سفارش باید عدد باشد.',
            'min_order_amount.min' => 'حداقل مبلغ سفارش نباید منفی باشد.',

            'max_discount.numeric' => 'حداکثر تخفیف باید عدد باشد.',
            'max_discount.min' => 'حداکثر تخفیف نباید منفی باشد.',

            'usage_limit.integer' => 'محدودیت استفاده باید عدد صحیح باشد.',
            'usage_limit.min' => 'محدودیت استفاده باید حداقل ۱ باشد.',
        ], [
            'code' => 'کد تخفیف',
            'discount_type' => 'نوع تخفیف',
            'discount_value' => 'مقدار تخفیف',
            'min_order_amount' => 'حداقل مبلغ سفارش',
            'max_discount' => 'حداکثر تخفیف',
            'usage_limit' => 'محدودیت استفاده',
            'starts_at' => 'تاریخ شروع',
            'expires_at' => 'تاریخ پایان',
            'is_active' => 'وضعیت فعال',
        ]);

        foreach (['starts_at', 'expires_at'] as $field) {
            $value = trim($validated[$field] ?? '');
            if ($value === '') {
                $validated[$field] = null;
                continue;
            }
            try {
                $parts = explode(' ', $value);
                $datePart = $parts[0];
                $timePart = isset($parts[1]) ? $parts[1] : '00:00';

                $carbon = \Morilog\Jalali\Jalalian::fromFormat('Y/m/d H:i', $datePart . ' ' . $timePart)->toCarbon();
                $validated[$field] = $carbon;
            } catch (\Exception $e) {
                return back()->withErrors([$field => 'فرمت تاریخ نامعتبر است. مثال: 1405/08/04 15:03'])->withInput();
            }
        }

        $validated['is_active'] = $request->has('is_active');

        $coupon->update($validated);

        return redirect()->route('admin.coupons.index')->with('success', 'کد تخفیف با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('admin.coupons.index')->with('success', 'کد تخفیف حذف شد.');
    }
}