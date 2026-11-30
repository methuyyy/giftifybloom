<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\ViewErrorBag;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mengubah respons redirect menjadi JSON ketika request mengharapkan JSON.
 *
 * Dengan ini, seluruh controller lama yang mengembalikan
 * redirect()->with('success', ...) / back()->with('error', ...)
 * dapat dipakai oleh form AJAX tanpa perlu diubah satu per satu.
 */
class ConvertRedirectToJson
{
    /** Key flash yang dikenali beserta tipe notifikasinya. */
    private const FLASH_KEYS = ['success', 'error', 'warning', 'info', 'status'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->expectsJson() || ! $response instanceof RedirectResponse) {
            return $response;
        }

        // Validasi gagal yang di-flash manual via back()->withErrors([...]).
        $errors = $request->session()->get('errors');
        if ($errors instanceof ViewErrorBag && $errors->any()) {
            $request->session()->forget('errors');

            return response()->json([
                'message' => $errors->first(),
                'errors' => $errors->getMessages(),
            ], 422);
        }

        $type = null;
        $message = null;

        foreach (self::FLASH_KEYS as $key) {
            $value = $request->session()->pull($key);
            if ($value !== null) {
                $type = $key;
                $message = $value;
                break;
            }
        }

        return response()->json([
            'success' => ! in_array($type, ['error', 'warning'], true),
            'type' => $type ?? 'success',
            'message' => $message,
            'redirect' => $response->getTargetUrl(),
        ]);
    }
}
