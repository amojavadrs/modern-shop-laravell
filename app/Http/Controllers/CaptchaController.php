<?php

namespace App\Http\Controllers;

use App\Services\CaptchaService;
use Illuminate\Http\Request;

class CaptchaController extends Controller
{
    public function __construct(protected CaptchaService $captcha) {}

    public function image(Request $request, string $id)
    {
        $svg = $this->captcha->getCaptchaSvg($id);
        if (!$svg) {
            $new = $this->captcha->generateLocalCaptcha();
            return response($new['svg'], 200, [
                'Content-Type' => 'image/svg+xml',
                'Cache-Control' => 'no-store',
            ]);
        }

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'no-store',
        ]);
    }

    public function refresh(Request $request)
    {
        $captcha = $this->captcha->refreshLocalCaptcha();
        return response()->json([
            'id' => $captcha['id'],
            'svg' => $captcha['svg'],
        ]);
    }
}