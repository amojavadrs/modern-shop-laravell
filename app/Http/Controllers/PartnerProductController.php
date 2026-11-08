<?php

namespace App\Http\Controllers;

use App\Services\PartnerService;

class PartnerProductController extends Controller
{
    public function show($id, PartnerService $partner)
    {
        if (!$partner->isEnabled()) {
            abort(404);
        }

        return view('partner-products.show', [
            'partnerId' => (int) $id,
            'partnerSettings' => $partner->settings(),
        ]);
    }
}