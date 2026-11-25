<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     * Mengatur HTTP security headers standar industri untuk melindungi portal desa dari:
     * - Clickjacking (X-Frame-Options)
     * - MIME-type sniffing (X-Content-Type-Options)
     * - Referrer leakage (Referrer-Policy)
     * - XSS injection & Content Security Policy dasar
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Header proteksi Clickjacking
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Mencegah browser menebak MIME type selain yang dideklarasikan
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Mengatur informasi pengirim URL agar privasi rute internal terjaga
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Proteksi XSS pada browser lama
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // Permissions Policy (nonaktifkan sensor berbahaya)
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(self)');

        // Content-Security-Policy (CSP) yang aman dan kompatibel dengan CDN Leaflet, Alpine.js, Tailwind
        $csp = "default-src 'self' https: data: blob: 'unsafe-inline' 'unsafe-eval'; " .
               "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://unpkg.com https://cdn.jsdelivr.net; " .
               "style-src 'self' 'unsafe-inline' https://unpkg.com https://cdn.jsdelivr.net https://fonts.googleapis.com; " .
               "font-src 'self' data: https://fonts.gstatic.com; " .
               "img-src 'self' data: blob: https:; " .
               "connect-src 'self' https:;";

        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }
}
