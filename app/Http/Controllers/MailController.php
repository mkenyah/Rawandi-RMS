<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function sendTestEmail()
    {
        $details = [
            'title' => 'Test Email from Rawandi Dishes',
            'body' => 'This is a test email sent via Gmail SMTP in Laravel.'
        ];

        Mail::send('emails.test', $details, function($message) {
            $message->to('recipient@example.com')
                    ->subject('Laravel Gmail SMTP Test');
        });

        return "Email Sent Successfully!";
    }
}
