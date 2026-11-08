<?php


use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PartnerProductController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SettingController;

/*
|--------------------------------------------------------------------------
| ۱. صفحات عمومی
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/captcha/image/{id}', [\App\Http\Controllers\CaptchaController::class, 'image'])->name('captcha.image');
Route::get('/captcha/refresh', [\App\Http\Controllers\CaptchaController::class, 'refresh'])->name('captcha.refresh');
/*
|--------------------------------------------------------------------------
| ۲. محصولات و دسته‌بندی‌ها
|--------------------------------------------------------------------------
*/

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// ✅ Autocomplete جستجو (باید قبل از /products/{slug} باشد!)
Route::get('/products/search/suggestions', [ProductController::class, 'suggestions'])->name('products.suggestions');

Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/partner-products/{id}', [PartnerProductController::class, 'show'])->name('partner-products.show');

/*
|--------------------------------------------------------------------------
| ۳. احراز هویت
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ۴. سبد خرید
|--------------------------------------------------------------------------
*/

Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
    Route::post('/update/{item}', [CartController::class, 'update'])->name('update');
    Route::post('/remove/{item}', [CartController::class, 'remove'])->name('remove');

    Route::post('/partner/sync', [CartController::class, 'syncPartnerCart'])->name('syncPartner');
    Route::post('/partner/update/{id}', [CartController::class, 'updatePartnerQuantity'])->name('updatePartner');
    Route::delete('/partner/{id}', [CartController::class, 'removePartner'])->name('removePartner');
});

/*
|--------------------------------------------------------------------------
| ۵. بخش کاربر واردشده
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // پروفایل
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // آدرس‌های کاربر
    Route::post('/profile/addresses', [ProfileController::class, 'storeAddress'])->name('profile.addresses.store');
    Route::put('/profile/addresses/{address}', [ProfileController::class, 'updateAddress'])->name('profile.addresses.update');
    Route::delete('/profile/addresses/{address}', [ProfileController::class, 'destroyAddress'])->name('profile.addresses.destroy');
    Route::post('/profile/addresses/{address}/default', [ProfileController::class, 'setDefaultAddress'])->name('profile.addresses.default');

    // علاقه‌مندی‌ها
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // نظرات محصول
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    // تسویه حساب
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // سفارش‌ها
    Route::get('/orders/success/{order}', [OrderController::class, 'success'])->name('orders.success');

    // فاکتور کاربر (قبل از show)
    Route::get('/orders/{order}/invoice', function (\App\Models\Order $order) {
        abort_unless($order->user_id === auth()->id(), 403);
        $order->load(['items.product', 'coupon']);
        return view('orders.invoice', [
            'order' => $order,
            'showCustomerInfo' => false,
        ]);
    })->name('orders.invoice');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // پشتیبانی کاربر
    Route::get('/support/messages', [SupportController::class, 'index'])->name('support.index');
    Route::post('/support/messages', [SupportController::class, 'store'])->name('support.store');
    Route::get('/support/unread', [SupportController::class, 'unreadCount'])->name('support.unread');
});

/*
|--------------------------------------------------------------------------
| ۶. پنل مدیریت
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews/{review}/approve', [AdminReviewController::class, 'approve'])->name('reviews.approve');
        Route::post('/reviews/{review}/reject', [AdminReviewController::class, 'reject'])->name('reviews.reject');
        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::post('/reviews/{review}/reply', [AdminReviewController::class, 'reply'])->name('reviews.reply');

        Route::get('/support', [SupportController::class, 'adminIndex'])->name('support.index');
        Route::get('/support/unread-count', [SupportController::class, 'adminUnreadCount'])->name('support.unreadCount');
        Route::get('/support/{userId}', [SupportController::class, 'adminShow'])->name('support.show');
        Route::post('/support/{userId}/reply', [SupportController::class, 'adminReply'])->name('support.reply');

        Route::get('/contacts', [ContactController::class, 'adminIndex'])->name('contacts.index');
        Route::get('/contacts/{contact}', [ContactController::class, 'adminShow'])->name('contacts.show');
        Route::delete('/contacts/{contact}', [ContactController::class, 'adminDestroy'])->name('contacts.destroy');

        Route::post('/products/{product}/toggle-active', [AdminProductController::class, 'toggleActive'])->name('products.toggleActive');
        Route::post('/products/{product}/toggle-featured', [AdminProductController::class, 'toggleFeatured'])->name('products.toggleFeatured');
        Route::resource('products', AdminProductController::class);
        Route::resource('categories', AdminCategoryController::class);

        // نوتیفیکیشن سفارش‌های جدید (قبل از resource)
        Route::get('/orders/new-count', [AdminOrderController::class, 'newOrdersCount'])->name('orders.newCount');
        Route::post('/orders/mark-seen', [AdminOrderController::class, 'markOrdersSeen'])->name('orders.markSeen');

        Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

        // فاکتور ادمین (قبل از resource)
        Route::get('/orders/{order}/invoice', function (\App\Models\Order $order) {
            $order->load(['items.product', 'user', 'coupon']);
            return view('orders.invoice', [
                'order' => $order,
                'showCustomerInfo' => true,
            ]);
        })->name('orders.invoice');

        Route::get('/orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
        
        Route::resource('orders', AdminOrderController::class);

        Route::put('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.updateRole');
        Route::resource('users', AdminUserController::class);
        Route::resource('coupons', AdminCouponController::class);
    });