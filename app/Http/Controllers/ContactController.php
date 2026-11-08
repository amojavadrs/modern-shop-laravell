<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'email'   => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'],
            'phone'   => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ], [
            'name.required' => 'نام و نام خانوادگی الزامی است.',
            'name.max' => 'نام نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'email.required' => 'ایمیل الزامی است.',
            'email.regex' => 'فرمت ایمیل معتبر نیست. ایمیل باید شامل @ و دامنه کامل باشد (مثال: user@example.com).',
            'email.max' => 'ایمیل نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'phone.max' => 'شماره تماس نباید بیشتر از ۲۰ کاراکتر باشد.',

            'subject.required' => 'موضوع پیام الزامی است.',
            'subject.max' => 'موضوع نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'message.required' => 'متن پیام الزامی است.',
            'message.max' => 'متن پیام نباید بیشتر از ۲۰۰۰ کاراکتر باشد.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        ContactMessage::create($validator->validated());

        return back()->with('success', 'پیام شما با موفقیت ارسال شد. در اسرع وقت پاسخگو خواهیم بود.');
    }

    public function adminIndex()
    {
        $messages = ContactMessage::latest()->paginate(20);
        return view('admin.contacts.index', compact('messages'));
    }

    public function adminShow(ContactMessage $contact)
    {
        if (!$contact->is_read) {
            $contact->update(['is_read' => true]);
        }
        return view('admin.contacts.show', compact('contact'));
    }

    public function adminDestroy(ContactMessage $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'پیام حذف شد.');
    }
}