<?php

namespace App\Support;

class ColorMapper
{
    /**
     * نگاشت نام رنگ فارسی/انگلیسی به کد hex.
     */
    protected static array $map = [
        'مشکی' => '#111111',
        'سیاه' => '#111111',
        'بلک' => '#111111',
        'black' => '#111111',

        'سفید' => '#ffffff',
        'وایت' => '#ffffff',
        'white' => '#ffffff',

        'قرمز' => '#dc3545',
        'سرخ' => '#dc3545',
        'red' => '#dc3545',

        'قرمز لاکی' => '#b02a37',
        'زرشکی' => '#800020',
        'maroon' => '#800020',
        'crimson' => '#dc143c',

        'آبی' => '#0d6efd',
        'بلو' => '#0d6efd',
        'blue' => '#0d6efd',

        'آبی آسمانی' => '#0ea5e9',
        'sky blue' => '#0ea5e9',
        'skyblue' => '#0ea5e9',

        'سرمه‌ای' => '#082567',
        'navy' => '#082567',

        'سبز' => '#198754',
        'گرین' => '#198754',
        'green' => '#198754',

        'یشمی' => '#14b8a6',
        'teal' => '#14b8a6',

        'فیروزه‌ای' => '#06b6d4',
        'turquoise' => '#06b6d4',

        'لیمویی' => '#84cc16',
        'lime' => '#84cc16',

        'زرد' => '#ffc107',
        'یلو' => '#ffc107',
        'yellow' => '#ffc107',

        'نارنجی' => '#fd7e14',
        'اورنج' => '#fd7e14',
        'orange' => '#fd7e14',

        'کهربایی' => '#ffbf00',
        'amber' => '#ffbf00',

        'بنفش' => '#6f42c1',
        'ارغوانی' => '#6f42c1',
        'purple' => '#6f42c1',
        'violet' => '#8b5cf6',

        'بنفش یاسی' => '#a78bfa',
        'lavender' => '#a78bfa',

        'صورتی' => '#ec4899',
        'پینک' => '#ec4899',
        'pink' => '#ec4899',

        'خاکستری' => '#6c757d',
        'طوسی' => '#6c757d',
        'گری' => '#6c757d',
        'gray' => '#6c757d',
        'grey' => '#6c757d',

        'نقره‌ای' => '#c0c0c0',
        'سیلور' => '#c0c0c0',
        'silver' => '#c0c0c0',

        'طلایی' => '#d4af37',
        'گلد' => '#d4af37',
        'gold' => '#d4af37',
        'golden' => '#d4af37',

        'قهوه‌ای' => '#6f4e37',
        'نسکافه‌ای' => '#6f4e37',
        'brown' => '#6f4e37',

        'بژ' => '#d6bba5',
        'کرم' => '#f5deb3',
        'cream' => '#f5deb3',
        'beige' => '#d6bba5',
        'ivory' => '#fffff0',

        'خاکی' => '#bdb76b',
        'khaki' => '#bdb76b',

        'نعنایی' => '#98ff98',
        'mint' => '#98ff98',

        'آلبالویی' => '#8b0000',
        'cherry' => '#8b0000',
    ];

    public static function toHex(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        // اگر خود مقدار hex بود
        if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $value)) {
            return $value;
        }

        // اگر داخل متن hex بود، مثلا: قرمز (#dc3545)
        if (preg_match('/(#[0-9a-f]{3}|[0-9a-f]{6})\b/i', $value, $matches)) {
            return $matches[1];
        }

        $normalized = self::normalize($value);

        if ($normalized === '') {
            return null;
        }

        $candidates = [];

        foreach (self::$map as $name => $hex) {
            $normalizedName = self::normalize($name);

            if ($normalizedName === '') {
                continue;
            }

            if ($normalized === $normalizedName) {
                return $hex;
            }

            if (str_contains($normalized, $normalizedName)) {
                $candidates[$normalizedName] = $hex;
            }
        }

        if ($candidates !== []) {
            // بلندترین تطابق را انتخاب کن تا «آبی آسمانی» با «آبی» اشتباه نشود
            uksort($candidates, static fn ($a, $b) => strlen($b) <=> strlen($a));
            return reset($candidates);
        }

        return null;
    }

    protected static function normalize(string $value): string
    {
        $value = trim($value);

        $value = str_replace(
            ['ي', 'ك', '‌', '‍', 'ـ'],
            ['ی', 'ک', '', '', ''],
            $value
        );

        $value = mb_strtolower($value, 'UTF-8');
        $value = preg_replace('/[^\p{L}\p{N}]+/u', '', $value) ?? '';

        return $value;
    }
}