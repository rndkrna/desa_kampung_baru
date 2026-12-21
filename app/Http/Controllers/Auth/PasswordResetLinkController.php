<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'secret_key' => ['required', 'string'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'email.exists' => 'Email tidak terdaftar dalam sistem.',
        ]);

        $expectedKey = (string) env('ADMIN_RESET_KEY', 'DesaKampungBaru2026!');

        if (! hash_equals($expectedKey, (string) $request->secret_key)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['secret_key' => 'Secret Key tidak valid.']);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $user->forceFill([
            'password' => Hash::make($request->password),
        ])->save();

        return redirect()->route('login')
            ->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk.');
    }
}
