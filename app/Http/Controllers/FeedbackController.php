<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string|min:10|max:2000',
        ], [
            'name.required'    => 'Введіть ваше ім\'я',
            'email.required'   => 'Введіть email',
            'email.email'      => 'Невірний формат email',
            'message.required' => 'Введіть повідомлення',
            'message.min'      => 'Повідомлення занадто коротке',
        ]);

        $message = Message::create($validated);

        // Send email to admin (uncomment if SMTP is configured)
        // Mail::to(config('mail.admin_email', 'admin@flowers-ukraine.com'))
        //     ->send(new \App\Mail\NewMessage($message));

        return back()->with('success', 'Ваше повідомлення надіслано! Ми зв\'яжемось з вами найближчим часом.');
    }
}
