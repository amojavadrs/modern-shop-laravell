<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;

class CartVariantService
{
    public function defaultVariant(Product $product, int $quantity = 1): ?ProductVariant
    {
        $variants = $product->variants ?? collect();

        if ($variants->isEmpty()) {
            return null;
        }

        $available = $variants->filter(function ($variant) {
            return (int) ($variant->stock ?? 0) > 0;
        });

        if ($quantity > 0) {
            $enough = $available->filter(function ($variant) use ($quantity) {
                return (int) ($variant->stock ?? 0) >= $quantity;
            });

            if ($enough->isNotEmpty()) {
                $available = $enough;
            }
        }

        if ($available->isEmpty()) {
            return null;
        }

        return $available->sort(function ($a, $b) use ($product) {
            $priceA = (int) ($a->price ?: $product->final_price);
            $priceB = (int) ($b->price ?: $product->final_price);

            if ($priceA === $priceB) {
                return (int) $a->id <=> (int) $b->id;
            }

            return $priceA <=> $priceB;
        })->first();
    }

    public function ensureCartItemHasVariant($cartItem, bool $save = true): array
    {
        $product = $cartItem->product ?? null;

        if (!$product) {
            return [
                'status' => 'error',
                'message' => 'یکی از محصولات سبد دیگر موجود نیست.',
                'fixed' => false,
            ];
        }

        $variants = $product->variants ?? collect();

        if ($variants->isEmpty()) {
            return [
                'status' => 'ok',
                'message' => '',
                'fixed' => false,
            ];
        }

        if ($cartItem->variant_id) {
            $currentVariant = $variants->firstWhere('id', (int) $cartItem->variant_id);

            if ($currentVariant) {
                $cartItem->setRelation('variant', $currentVariant);

                return [
                    'status' => 'ok',
                    'message' => '',
                    'fixed' => false,
                ];
            }
        }

        $variant = $this->defaultVariant($product, (int) ($cartItem->quantity ?? 1));

        if (!$variant) {
            return [
                'status' => 'error',
                'message' => "برای محصول «{$product->name}» گزینه‌ای با موجودی پیدا نشد.",
                'fixed' => false,
            ];
        }

        $cartItem->variant_id = $variant->id;
        $cartItem->price = (int) ($variant->price ?: $product->final_price);
        $cartItem->setRelation('variant', $variant);

        if ($save) {
            $cartItem->save();
        }

        return [
            'status' => 'fixed',
            'message' => "برای «{$product->name}» گزینه «{$variant->name}» به‌صورت خودکار انتخاب شد.",
            'fixed' => true,
            'variant' => $variant,
        ];
    }

    public function normalizeCartItems($cart): array
    {
        $errors = [];
        $messages = [];
        $fixedCount = 0;

        $cart->loadMissing(['items.product.variants', 'items.variant']);

        foreach ($cart->items as $item) {
            $result = $this->ensureCartItemHasVariant($item);

            if (($result['status'] ?? '') === 'error') {
                $errors[] = $result['message'];
            } elseif (($result['status'] ?? '') === 'fixed') {
                $fixedCount++;
                $messages[] = $result['message'];
            }
        }

        return [
            'errors' => $errors,
            'messages' => $messages,
            'fixed' => $fixedCount,
        ];
    }
}