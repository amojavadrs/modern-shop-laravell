<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate(
            [
                'rating' => 'required|integer|min:1|max:5',
                'comment' => 'nullable|string|max:1000',
            ],
            [
                'rating.required' => 'امتیاز الزامی است.',
                'rating.integer' => 'امتیاز باید عدد باشد.',
                'rating.min' => 'حداقل امتیاز ۱ ستاره است.',
                'rating.max' => 'حداکثر امتیاز ۵ ستاره است.',

                'comment.string' => 'متن نظر باید متن باشد.',
                'comment.max' => 'متن نظر نباید بیشتر از ۱۰۰۰ کاراکتر باشد.',
            ],
            [
                'rating' => 'امتیاز',
                'comment' => 'متن نظر',
            ]
        );

        $existing = Review::where('product_id', $product->id)
            ->where('user_id', $request->user()->id)
            ->first();

        $wasApproved = $existing && $existing->is_approved;

        Review::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => $request->user()->id],
            [
                'rating' => $request->rating,
                'comment' => $request->comment,
                'is_approved' => false,
            ]
        );

        if (!$existing) {
            $msg = 'نظر شما ثبت شد و پس از تأیید مدیر نمایش داده می‌شود.';
        } elseif ($wasApproved) {
            $msg = 'نظر شما ویرایش شد و برای بازبینی مجدد ارسال شد.';
        } else {
            $msg = 'نظر شما ویرایش شد و همچنان در انتظار تأیید است.';
        }

        return back()->with('success', $msg);
    }
}