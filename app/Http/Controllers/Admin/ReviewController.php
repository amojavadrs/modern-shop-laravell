<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['product', 'user', 'adminReplier'])->latest();

        if ($request->get('filter') === 'pending') {
            $query->where('is_approved', false);
        } elseif ($request->get('filter') === 'approved') {
            $query->where('is_approved', true);
        } elseif ($request->get('filter') === 'replied') {
            $query->whereNotNull('admin_reply');
        }

        $reviews = $query->paginate(20)->withQueryString();
        $pendingCount = Review::where('is_approved', false)->count();

        return view('admin.reviews.index', compact('reviews', 'pendingCount'));
    }

    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);

        return back()->with('success', 'نظر تأیید و در سایت نمایش داده شد.');
    }

    public function reject(Review $review)
    {
        $review->update(['is_approved' => false]);

        return back()->with('success', 'نظر رد شد.');
    }

    public function reply(Request $request, Review $review)
    {
        $data = $request->validate([
            'admin_reply' => 'nullable|string|max:2000',
        ]);

        $text = trim((string) ($data['admin_reply'] ?? ''));

        $review->update([
            'admin_reply' => $text === '' ? null : $text,
            'admin_reply_at' => $text === '' ? null : now(),
            'admin_reply_user_id' => $text === '' ? null : $request->user()->id,
        ]);

        return back()->with('success', $text === '' ? 'پاسخ فروشگاه حذف شد.' : 'پاسخ فروشگاه ثبت شد.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'نظر حذف شد.');
    }
}