<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\PartnerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function edit()
    {
        abort_unless(Auth::id() === 1, 403);

        $settings = Setting::pluck('value', 'key');

        $partnerService = app(PartnerService::class);

        $partnerSettings = $partnerService->settings();
        $partnerCategories = $partnerService->categoryOptions();
        $partnerProducts = $partnerService->localCatalog();

        return view('admin.settings.edit', compact(
            'settings',
            'partnerSettings',
            'partnerCategories',
            'partnerProducts'
        ));
    }

    public function update(Request $request)
    {
        abort_unless(Auth::id() === 1, 403);

        $siteData = $request->validate([
            'site_phone'   => 'nullable|string|max:100',
            'site_address' => 'nullable|string|max:255',
            'site_hours'   => 'nullable|string|max:100',
            'site_email'   => 'nullable|email|max:100',
            'announcement' => 'nullable|string|max:255',
            'footer_about' => 'nullable|string|max:500',
            'captcha_mode' => 'nullable|in:auto,recaptcha,local,off',
            'recaptcha_site_key' => 'nullable|string|max:255',
            'recaptcha_secret_key' => 'nullable|string|max:255',
        ]);

        foreach ($siteData as $key => $value) {
            Setting::set($key, $value);
        }

        $request->validate([
            'partner_home_title' => 'nullable|string|max:255',
            'partner_home_limit' => 'nullable|integer|min:1|max:50',
            'partner_display_mode' => 'required|in:all,selected_categories,selected_products',
            'partner_sort' => 'required|in:default,price_asc,price_desc,name_asc',
            'partner_cache_minutes' => 'nullable|integer|min:1|max:10080',
            'partner_price_rate' => 'nullable|integer|min:1000|max:1000000',

            'partner_selected_categories' => 'nullable|array',
            'partner_selected_categories.*' => 'nullable|string|max:100',

            'partner_selected_products' => 'nullable|array',
            'partner_selected_products.*' => 'nullable|integer|min:1',

            'partner_hidden_products' => 'nullable|array',
            'partner_hidden_products.*' => 'nullable|integer|min:1',
        ]);

        $partner = [
            'enabled' => $request->boolean('partner_enabled'),
            'show_on_home' => $request->boolean('partner_show_on_home'),
            'show_products_tab' => $request->boolean('partner_show_products_tab'),

            'home_title' => trim((string) $request->input('partner_home_title'))
                ?: 'پیشنهادات ویژه فروشگاه‌های همکار',

            'home_limit' => (int) $request->input('partner_home_limit', 12),

            'display_mode' => (string) $request->input('partner_display_mode', 'all'),
            'sort' => (string) $request->input('partner_sort', 'default'),

            'selected_categories' => collect((array) $request->input('partner_selected_categories', []))
                ->map(static fn ($v) => trim((string) $v))
                ->filter()
                ->unique()
                ->values()
                ->all(),

            'selected_products' => collect((array) $request->input('partner_selected_products', []))
                ->map(static fn ($v) => (int) $v)
                ->filter(static fn ($v) => $v > 0)
                ->unique()
                ->values()
                ->all(),

            'hidden_products' => collect((array) $request->input('partner_hidden_products', []))
                ->map(static fn ($v) => (int) $v)
                ->filter(static fn ($v) => $v > 0)
                ->unique()
                ->values()
                ->all(),

            'cache_minutes' => (int) $request->input('partner_cache_minutes', 60),
            'price_rate' => (int) $request->input('partner_price_rate', 50000),
        ];

        Setting::setJson('partner_settings', $partner);

        app(PartnerService::class)->clearCache();

        return back()->with('success', 'تنظیمات سایت و فروشگاه همکار با موفقیت ذخیره شد.');
    }
}