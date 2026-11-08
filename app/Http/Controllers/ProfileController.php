<?php

namespace App\Http\Controllers;

use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('addresses');
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => [
                'required',
                'string',
                'regex:/^09[0-9]{9}$/',
                'unique:users,phone,' . $user->id,
            ],
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:6144',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ], [
            'name.required' => 'نام و نام خانوادگی الزامی است.',
            'name.string' => 'نام باید متن باشد.',
            'name.max' => 'نام نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'phone.required' => 'شماره موبایل الزامی است.',
            'phone.string' => 'شماره موبایل باید متن باشد.',
            'phone.regex' => 'فرمت شماره موبایل معتبر نیست (مثال: 09123456789).',
            'phone.unique' => 'این شماره موبایل قبلاً ثبت شده است.',

            'avatar.image' => 'فایل انتخابی باید تصویر باشد.',
            'avatar.mimes' => 'فرمت تصویر باید jpg، jpeg، png، gif یا webp باشد.',
            'avatar.max' => 'حجم تصویر نباید بیشتر از ۶ مگابایت باشد.',
            'avatar.uploaded' => 'آپلود تصویر ناموفق بود. احتمالاً حجم فایل بیشتر از حد مجاز سرور است (حداکثر ۶ مگابایت).',

            'current_password.required_with' => 'برای تغییر رمز عبور، رمز فعلی الزامی است.',

            'new_password.min' => 'رمز عبور جدید باید حداقل ۸ کاراکتر باشد.',
            'new_password.confirmed' => 'تکرار رمز عبور جدید مطابقت ندارد.',
        ], [
            'name' => 'نام و نام خانوادگی',
            'phone' => 'شماره موبایل',
            'avatar' => 'تصویر پروفایل',
            'current_password' => 'رمز عبور فعلی',
            'new_password' => 'رمز عبور جدید',
            'new_password_confirmation' => 'تکرار رمز عبور جدید',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        if (!empty($validated['new_password'])) {
            if (empty($validated['current_password'])) {
                return back()
                    ->withErrors(['current_password' => 'برای تغییر رمز عبور، رمز فعلی الزامی است.'])
                    ->withInput();
            }

            if (!Hash::check($validated['current_password'], $user->password)) {
                return back()
                    ->withErrors(['current_password' => 'رمز عبور فعلی اشتباه است.'])
                    ->withInput();
            }
        }

        $user->name = $validated['name'];
        $user->phone = $validated['phone'];

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        if (!empty($validated['new_password'])) {
            $user->password = Hash::make($validated['new_password']);
        }

        $user->save();

        return back()->with('success', 'اطلاعات پروفایل با موفقیت به‌روزرسانی شد.');
    }

    private function addressRules(): array
    {
        return [
            'label' => 'nullable|string|max:100',
            'full_name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'regex:/^09[0-9]{9}$/'],
            'province' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:1000',
            'postal_code' => 'nullable|string|max:20',
            'is_default' => 'nullable|boolean',
        ];
    }

    private function addressMessages(): array
    {
        return [
            'label.string' => 'برچسب باید متن باشد.',
            'label.max' => 'برچسب نباید بیشتر از ۱۰۰ کاراکتر باشد.',

            'full_name.required' => 'نام و نام خانوادگی گیرنده الزامی است.',
            'full_name.string' => 'نام گیرنده باید متن باشد.',
            'full_name.max' => 'نام گیرنده نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'phone.required' => 'شماره موبایل گیرنده الزامی است.',
            'phone.string' => 'شماره موبایل باید متن باشد.',
            'phone.regex' => 'فرمت شماره موبایل معتبر نیست (مثال: 09123456789).',

            'province.required' => 'استان الزامی است.',
            'province.string' => 'استان باید متن باشد.',
            'province.max' => 'استان نباید بیشتر از ۱۰۰ کاراکتر باشد.',

            'city.required' => 'شهر الزامی است.',
            'city.string' => 'شهر باید متن باشد.',
            'city.max' => 'شهر نباید بیشتر از ۱۰۰ کاراکتر باشد.',

            'address.required' => 'آدرس دقیق الزامی است.',
            'address.string' => 'آدرس باید متن باشد.',
            'address.max' => 'آدرس نباید بیشتر از ۱۰۰۰ کاراکتر باشد.',

            'postal_code.string' => 'کد پستی باید متن باشد.',
            'postal_code.max' => 'کد پستی نباید بیشتر از ۲۰ کاراکتر باشد.',

            'is_default.boolean' => 'مقدار پیش‌فرض نامعتبر است.',
        ];
    }

    private function addressAttributes(): array
    {
        return [
            'label' => 'برچسب',
            'full_name' => 'نام و نام خانوادگی',
            'phone' => 'شماره موبایل',
            'province' => 'استان',
            'city' => 'شهر',
            'address' => 'آدرس دقیق',
            'postal_code' => 'کد پستی',
            'is_default' => 'آدرس پیش‌فرض',
        ];
    }

    public function storeAddress(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate(
            $this->addressRules(),
            $this->addressMessages(),
            $this->addressAttributes()
        );

        $isFirstAddress = $user->addresses()->count() === 0;
        $makeDefault = $request->boolean('is_default') || $isFirstAddress;

        if ($makeDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $data['user_id'] = $user->id;
        $data['is_default'] = $makeDefault;

        $user->addresses()->create($data);

        return back()->with('success', 'آدرس با موفقیت اضافه شد.');
    }

    public function updateAddress(Request $request, UserAddress $address)
    {
        abort_unless($address->user_id === Auth::id(), 403);

        $data = $request->validate(
            $this->addressRules(),
            $this->addressMessages(),
            $this->addressAttributes()
        );

        if ($request->boolean('is_default')) {
            Auth::user()->addresses()->update(['is_default' => false]);
            $data['is_default'] = true;
        } else {
            $data['is_default'] = false;
        }

        $address->update($data);

        return back()->with('success', 'آدرس با موفقیت به‌روزرسانی شد.');
    }

    public function destroyAddress(UserAddress $address)
    {
        abort_unless($address->user_id === Auth::id(), 403);

        $wasDefault = $address->is_default;
        $userId = $address->user_id;

        $address->delete();

        if ($wasDefault) {
            $next = UserAddress::where('user_id', $userId)->first();
            if ($next) $next->update(['is_default' => true]);
        }

        return back()->with('success', 'آدرس حذف شد.');
    }

    public function setDefaultAddress(UserAddress $address)
    {
        abort_unless($address->user_id === Auth::id(), 403);

        $address->user->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', 'آدرس پیش‌فرض تنظیم شد.');
    }
}