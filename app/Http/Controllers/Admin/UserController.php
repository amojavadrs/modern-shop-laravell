<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
{
    $query = User::query();

    // ✅ پشتیبانی از جستجو در نام، ایمیل و موبایل
    if ($search = trim($request->get('search'))) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    // ✅ فیلتر بر اساس نقش (اختیاری)
    if ($role = $request->get('role')) {
        $query->where('role', $role);
    }

    $users = $query->latest()->paginate(15)->withQueryString();

    return view('admin.users.index', compact('users'));
}

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => ['required', 'string', 'regex:/^09[0-9]{9}$/', 'unique:users,phone'],
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:user,admin',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('admin.users.index')->with('success', 'کاربر با موفقیت ایجاد شد.');
    }

    public function edit($id)
{
    $user = User::with('addresses')->findOrFail($id);

    return view('admin.users.edit', compact('user'));
}

   public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => ['required', 'string', 'regex:/^09[0-9]{9}$/', 'unique:users,phone,' . $user->id],
            'role' => 'required|in:user,admin',
            'password' => 'nullable|min:8|confirmed',
        ]);

        // ✅ جلوگیری از تغییر نقش مدیر اصلی سایت (معمولاً id = 1)
        if ($user->id === 1) {
            return back()->with('error', 'تغییر نقش یا اطلاعات مدیر اصلی سایت مجاز نیست.');
        }

        // جلوگیری از تغییر نقش خود کاربر
        if ($user->id === Auth::id() && $validated['role'] !== $user->role) {
            return back()->with('error', 'شما نمی‌توانید نقش کاربری خودتان را تغییر دهید.');
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'کاربر با موفقیت به‌روزرسانی شد.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // ✅ جلوگیری از حذف مدیر اصلی سایت (id = 1)
        if ($user->id === 1) {
            return back()->with('error', 'حذف مدیر اصلی سایت مجاز نیست.');
        }
        
        // جلوگیری از حذف خود کاربر
        if ($user->id === Auth::id()) {
            return back()->with('error', 'شما نمی‌توانید حساب کاربری خودتان را حذف کنید.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'کاربر با موفقیت حذف شد.');
    }
}