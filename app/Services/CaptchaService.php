<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CaptchaService
{
    public function mode(): string
    {
        $mode = trim((string) Setting::get('captcha_mode', 'auto'));
        return in_array($mode, ['auto', 'recaptcha', 'local', 'off'], true) ? $mode : 'auto';
    }

    public function siteKey(): string
    {
        return trim((string) Setting::get('recaptcha_site_key', ''));
    }

    public function secretKey(): string
    {
        return trim((string) Setting::get('recaptcha_secret_key', ''));
    }

    public function isActive(): bool
    {
        return $this->mode() !== 'off';
    }

    public function shouldUseRecaptcha(): bool
    {
        return in_array($this->mode(), ['auto', 'recaptcha'], true) && $this->siteKey() !== '';
    }

    public function shouldUseLocal(): bool
    {
        return in_array($this->mode(), ['auto', 'local'], true);
    }

    public function generateLocalCaptcha(): array
    {
        $code = (string) random_int(1000, 9999);
        $id = Str::random(32);

        Session::put('captcha_' . $id, [
            'code' => $code,
            'expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        return [
            'id' => $id,
            'svg' => $this->renderSvg($code),
        ];
    }

    public function refreshLocalCaptcha(): array
    {
        return $this->generateLocalCaptcha();
    }

    public function getCaptchaSvg(string $id): ?string
    {
        $data = Session::get('captcha_' . $id);
        if (!$data) return null;
        if (($data['expires_at'] ?? 0) < time()) return null;
        return $this->renderSvg($data['code']);
    }

    public function validateLocalCaptcha(string $id, string $code): bool
    {
        $key = 'captcha_' . $id;
        $data = Session::get($key);
        Session::forget($key);

        if (!$data) return false;
        if (($data['expires_at'] ?? 0) < time()) return false;
        return (string) $data['code'] === trim($code);
    }

    public function validateRecaptcha(string $token): bool
    {
        $secret = $this->secretKey();
        if ($secret === '' || $token === '') return false;

        try {
            $response = Http::timeout(5)->asForm()->post(
                'https://www.google.com/recaptcha/api/siteverify',
                ['secret' => $secret, 'response' => $token]
            );
            $body = $response->json();
            if (!($body['success'] ?? false)) return false;
            if (isset($body['score'])) return (float) $body['score'] >= 0.5;
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function validate(Request $request): bool
    {
        if (!$this->isActive()) return true;

        $recaptchaToken = (string) $request->input('g-recaptcha-response', '');

        if ($this->shouldUseRecaptcha() && $recaptchaToken !== '') {
            return $this->validateRecaptcha($recaptchaToken);
        }

        if ($this->shouldUseLocal()) {
            $id = (string) $request->input('captcha_id', '');
            $code = (string) $request->input('captcha_code', '');
            return $this->validateLocalCaptcha($id, $code);
        }

        if ($this->mode() === 'recaptcha') {
            return $this->validateRecaptcha($recaptchaToken);
        }

        return true;
    }

    protected function renderSvg(string $code): string
    {
        $width = 160;
        $height = 50;
        $bg = '#f3f4f6';
        $fgColors = ['#1e40af', '#b91c1c', '#047857', '#7c2d12'];

        $text = '';
        $x = 20;
        foreach (str_split($code) as $ch) {
            $color = $fgColors[array_rand($fgColors)];
            $rot = random_int(-20, 20);
            $y = random_int(25, 40);
            $text .= sprintf(
                '<text x="%d" y="%d" font-family="monospace" font-size="24" font-weight="bold" fill="%s" transform="rotate(%d %d %d)">%s</text>',
                $x, $y, $color, $rot, $x, $y, htmlspecialchars($ch)
            );
            $x += 32;
        }

        $lines = '';
        for ($i = 0; $i < 4; $i++) {
            $x1 = random_int(0, $width); $y1 = random_int(0, $height);
            $x2 = random_int(0, $width); $y2 = random_int(0, $height);
            $color = $fgColors[array_rand($fgColors)];
            $lines .= sprintf(
                '<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="%s" stroke-width="1" opacity="0.5"/>',
                $x1, $y1, $x2, $y2, $color
            );
        }

        $dots = '';
        for ($i = 0; $i < 30; $i++) {
            $cx = random_int(0, $width); $cy = random_int(0, $height);
            $color = $fgColors[array_rand($fgColors)];
            $dots .= sprintf('<circle cx="%d" cy="%d" r="1" fill="%s" opacity="0.4"/>', $cx, $cy, $color);
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $width . ' ' . $height . '" width="' . $width . '" height="' . $height . '">'
            . '<rect width="100%" height="100%" fill="' . $bg . '"/>'
            . $lines . $dots . $text
            . '</svg>';
    }
}