<?php

namespace App\Http\Controllers;

use App\Models\SupportMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    private function purgeOldMessages()
    {
        SupportMessage::where('created_at', '<', now()->subHours(48))->delete();
    }

    public function index()
    {
        $this->purgeOldMessages();

        $messages = SupportMessage::where('user_id', Auth::id())
            ->where('created_at', '>=', now()->subHours(48))
            ->orderBy('created_at')
            ->get()
            ->map(fn($m) => [
                'id' => $m->id,
                'sender_type' => $m->sender_type,
                'message' => $m->message,
                'time' => $m->created_at->diffForHumans(),
            ]);

        SupportMessage::where('user_id', Auth::id())
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['messages' => $messages]);
    }

    public function store(Request $request)
    {
        $request->validate(
            ['message' => 'required|string|max:1000'],
            [
                'message.required' => 'متن پیام الزامی است.',
                'message.string' => 'پیام باید متن باشد.',
                'message.max' => 'پیام نباید بیشتر از ۱۰۰۰ کاراکتر باشد.',
            ]
        );

        SupportMessage::create([
            'user_id' => Auth::id(),
            'sender_type' => 'user',
            'message' => $request->message,
            'is_read' => false,
        ]);

        return response()->json(['success' => true]);
    }

    public function unreadCount()
    {
        $count = SupportMessage::where('user_id', Auth::id())
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->count();

        return response()->json(['unread' => $count]);
    }

    public function adminIndex()
    {
        $this->purgeOldMessages();

        $conversations = SupportMessage::with('user')
            ->where('created_at', '>=', now()->subHours(48))
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('user_id')
            ->map(function ($group) {
                $last = $group->first();
                if (!$last->user) return null;
                return [
                    'user' => $last->user,
                    'last_message' => $last,
                    'unread' => $group->where('sender_type', 'user')->where('is_read', false)->count(),
                ];
            })
            ->filter()
            ->values();

        if (request()->header('Accept') === 'application/json') {
            return response()->json([
                'conversations' => $conversations->map(fn($c) => [
                    'user' => [
                        'id' => $c['user']->id,
                        'name' => $c['user']->name,
                        'email' => $c['user']->email,
                        'phone' => $c['user']->phone,
                    ],
                    'last_message' => $c['last_message']->message,
                    'last_time' => $c['last_message']->created_at->diffForHumans(),
                    'unread' => $c['unread'],
                ])->values()
            ]);
        }

        return view('admin.support.index', compact('conversations'));
    }

    public function adminShow($userId)
    {
        $this->purgeOldMessages();

        $user = User::findOrFail($userId);
        $messages = SupportMessage::where('user_id', $userId)
            ->where('created_at', '>=', now()->subHours(48))
            ->orderBy('created_at')
            ->get();

        SupportMessage::where('user_id', $userId)
            ->where('sender_type', 'user')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if (request()->expectsJson() || request()->header('Accept') === 'application/json') {
            return response()->json([
                'messages' => $messages->map(fn($m) => [
                    'sender_type' => $m->sender_type,
                    'message' => $m->message,
                    'time' => $m->created_at->diffForHumans(),
                ])
            ]);
        }

        return view('admin.support.show', compact('user', 'messages'));
    }

    public function adminReply(Request $request, $userId)
    {
        $request->validate(
            ['message' => 'required|string|max:1000'],
            [
                'message.required' => 'متن پاسخ الزامی است.',
                'message.string' => 'پاسخ باید متن باشد.',
                'message.max' => 'پاسخ نباید بیشتر از ۱۰۰۰ کاراکتر باشد.',
            ]
        );

        SupportMessage::create([
            'user_id' => $userId,
            'sender_type' => 'admin',
            'message' => $request->message,
            'is_read' => false,
        ]);

        if ($request->expectsJson() || $request->header('Accept') === 'application/json') {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.support.show', $userId)->with('success', 'پاسخ شما ارسال شد.');
    }

    public function adminUnreadCount()
    {
        $this->purgeOldMessages();
        $count = SupportMessage::where('sender_type', 'user')->where('is_read', false)->count();
        return response()->json(['unread' => $count]);
    }
}