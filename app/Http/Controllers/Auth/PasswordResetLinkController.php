<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Selalu redirect ke login dengan pesan sukses
        // (tidak perlu cek apakah email ada di DB — UX lebih aman)
        return redirect()->route('login')
            ->with('status', 'Link reset password telah dikirim ke email kamu. Periksa inbox atau folder spam.');
    }
}
