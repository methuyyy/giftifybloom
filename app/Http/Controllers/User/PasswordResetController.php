<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function showLinkRequestForm(): View
    {
        return view('user.forgot-password');
    }

    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', $this->statusMessage($status))
            : back()->withErrors(['email' => $this->statusMessage($status)])->onlyInput('email');
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('user.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', $this->statusMessage($status))
            : back()->withErrors(['email' => $this->statusMessage($status)])->onlyInput('email');
    }

    /** Pesan ramah untuk tiap status dari password broker. */
    private function statusMessage(string $status): string
    {
        return match ($status) {
            Password::RESET_LINK_SENT => 'Link reset password sudah dikirim ke email Anda.',
            Password::PASSWORD_RESET => 'Password berhasil diubah. Silakan login dengan password baru.',
            Password::INVALID_USER => 'Email tersebut tidak terdaftar pada sistem kami.',
            Password::INVALID_TOKEN => 'Token reset password tidak valid atau sudah kedaluwarsa.',
            Password::RESET_THROTTLED => 'Mohon tunggu sebentar sebelum meminta link reset lagi.',
            default => 'Terjadi kesalahan. Silakan coba lagi.',
        };
    }
}
