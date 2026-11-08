<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\User;
use App\Services\CaptchaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function __construct(protected CaptchaService $captcha) {}

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'
            ],
            'password' => ['required'],
        ], [
            'email.required' => 'ایمیل الزامی است.',
            'email.email' => 'فرمت ایمیل معتبر نیست.',
            'email.regex' => 'فرمت ایمیل معتبر نیست. ایمیل باید شامل @ و دامنه کامل باشد (مثال: user@example.com).',
            'password.required' => 'رمز عبور الزامی است.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        if (!$this->captcha->validate($request)) {
            return back()->withErrors(['captcha' => 'کد امنیتی صحیح نیست. لطفاً دوباره تلاش کنید.'])->withInput();
        }

        $credentials = $request->only('email', 'password');
        $guestSessionId = $request->session()->getId();

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $this->mergeGuestCart(Auth::user(), $guestSessionId);
            return redirect()->intended('/')->with('success', 'خوش آمدید!');
        }

        return back()->withErrors([
            'email' => 'ایمیل یا رمز عبور اشتباه است.',
        ])->onlyInput('email');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'max:255',
                'unique:users',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'
            ],
            'phone' => ['required', 'string', 'regex:/^09[0-9]{9}$/', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'نام و نام خانوادگی الزامی است.',
            'email.required' => 'ایمیل الزامی است.',
            'email.email' => 'فرمت ایمیل معتبر نیست.',
            'email.regex' => 'فرمت ایمیل معتبر نیست. ایمیل باید شامل @ و دامنه کامل باشد (مثال: user@example.com).',
            'email.unique' => 'این ایمیل قبلاً ثبت شده است. <a href="' . route('login') . '" class="alert-link fw-bold">می‌خواهید وارد حساب شوید؟</a>',
            'phone.required' => 'شماره موبایل الزامی است.',
            'phone.regex' => 'فرمت شماره موبایل معتبر نیست (مثال: 09123456789).',
            'phone.unique' => 'این شماره موبایل قبلاً ثبت شده است. <a href="' . route('login') . '" class="alert-link fw-bold">می‌خواهید وارد حساب شوید؟</a>',
            'password.required' => 'رمز عبور الزامی است.',
            'password.min' => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور مطابقت ندارد.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        if (!$this->captcha->validate($request)) {
            return back()->withErrors(['captcha' => 'کد امنیتی صحیح نیست. لطفاً دوباره تلاش کنید.'])->withInput();
        }

        $data = $validator->validated();
        $guestSessionId = $request->session()->getId();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $this->mergeGuestCart($user, $guestSessionId);

        return redirect('/')->with('success', 'ثبت‌نام با موفقیت انجام شد! خوش آمدید.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    private function mergeGuestCart($user, $guestSessionId)
    {
        $guestCart = Cart::where('session_id', $guestSessionId)->first();
        if (!$guestCart || $guestCart->items()->count() === 0) return;

        $userCart = $user->cart ?? $user->cart()->create();

        foreach ($guestCart->items as $guestItem) {
            $product = $guestItem->product;
            if (!$product) { $guestItem->delete(); continue; }

            $existing = $userCart->items()->where('product_id', $guestItem->product_id)->first();

            if ($existing) {
                $newQty = min($existing->quantity + $guestItem->quantity, $product->stock);
                $existing->update(['quantity' => $newQty, 'price' => $product->final_price]);
            } else {
                $userCart->items()->create([
                    'product_id' => $guestItem->product_id,
                    'quantity' => min($guestItem->quantity, $product->stock),
                    'price' => $product->final_price,
                ]);
            }
        }

        $guestCart->items()->delete();
        $guestCart->delete();
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'
            ],
        ], [
            'email.required' => 'ایمیل الزامی است.',
            'email.regex' => 'فرمت ایمیل معتبر نیست. ایمیل باید شامل @ و دامنه کامل باشد (مثال: user@example.com).',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $status = Password::sendResetLink($request->only('email'));
        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPasswordForm(string $token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'
            ],
            'password' => 'required|min:8|confirmed',
        ], [
            'email.required' => 'ایمیل الزامی است.',
            'email.regex' => 'فرمت ایمیل معتبر نیست. ایمیل باید شامل @ و دامنه کامل باشد (مثال: user@example.com).',
            'password.required' => 'رمز عبور الزامی است.',
            'password.min' => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور مطابقت ندارد.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => Hash::make($password)])->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}