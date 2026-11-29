<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SendEmailController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'from' => ['required', 'email', 'max:255'],
            'to' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'cc' => ['sometimes', 'boolean'],
        ]);

        Mail::raw($data['message'], function ($mail) use ($data) {
            $mail->to($data['to'])
                ->replyTo($data['from'])
                ->subject($data['subject']);

            if (!empty($data['cc'])) {
                $mail->cc($data['from']);
            }
        });

        return back();
    }
}
