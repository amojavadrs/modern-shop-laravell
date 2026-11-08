<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\PartnerService;

class HomeController extends Controller
{
    public function index(PartnerService $partner)
    {
        $featuredProducts = Product::where('is_featured', true)
            ->where('is_active', true)
            ->limit(12)
            ->get();

        $newProducts = Product::where('is_active', true)
            ->latest()
            ->limit(12)
            ->get();

        return view('home', [
            'featuredProducts' => $featuredProducts,
            'newProducts' => $newProducts,
            'partnerSettings' => $partner->settings(),
            'partnerEnabled' => $partner->shouldShowOnHome(),
        ]);
    }
}