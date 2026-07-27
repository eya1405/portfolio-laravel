<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {

            Mail::raw(
                "Name: " . $validated['name'] . "\n\n" .
                "Email: " . $validated['email'] . "\n\n" .
                "Subject: " . $validated['subject'] . "\n\n" .
                "Message:\n" . $validated['message'],

                function ($mail) use ($validated) {

                    $mail->to('najaheya2002@gmail.com')
                         ->subject($validated['subject'])
                         ->replyTo(
                             $validated['email'],
                             $validated['name']
                         );
                }
            );

            return back()->with(
                'success',
                'Your message has been sent successfully!'
            );

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Email could not be sent: ' . $e->getMessage()
            );
        }
    }
}