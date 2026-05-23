<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Laravel will handle throttling + token generation
        $status = Password::sendResetLinkEmail($request->only('email'));

        return back()->with([
            'status' => $status === Password::RESET_LINK_SENT
                ? 'Reset link berhasil dikirim ke email Anda.'
                : 'Tidak dapat mengirim reset link untuk email tersebut.',
        ]);
    }
}

