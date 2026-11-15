<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        Vite::useCspNonce();

        $response = $next($request);

        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=()',
            'Cross-Origin-Opener-Policy' => 'same-origin',
        ];

        // The public site gets a strict content security policy. The dashboard
        // relies on Livewire/Alpine inline behaviour, so it keeps the headers above only.
        if (! $request->is('admin', 'admin/*', 'livewire*')) {
            $nonce = Vite::cspNonce();
            $vite = '';

            // Allow the Vite dev server on whatever origin it wrote to public/hot.
            if (app()->isLocal() && is_file($hot = Vite::hotFile())) {
                $origin = rtrim(trim(file_get_contents($hot)), '/');
                $vite = " {$origin} ".preg_replace('#^http#', 'ws', $origin);
            }

            $headers['Content-Security-Policy'] = implode('; ', [
                "default-src 'self'",
                "script-src 'self' 'nonce-{$nonce}'{$vite}",
                "style-src 'self' 'unsafe-inline'{$vite}",
                "font-src 'self'",
                "img-src 'self' data: blob:",
                "connect-src 'self'{$vite}",
                "frame-src https://www.google.com",
                "frame-ancestors 'self'",
                "form-action 'self' https://wa.me",
                "base-uri 'self'",
                "object-src 'none'",
            ]);
        }

        if ($request->isSecure()) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
        }

        foreach ($headers as $name => $value) {
            $response->headers->set($name, $value);
        }

        return $response;
    }
}
