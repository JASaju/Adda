<?php
namespace App\Http\Middleware;
use Closure;

class SecurityHeaders
{
    public function handle($request, Closure $next)
    {
        $r = $next($request);
        $h = [
            'Content-Security-Policy' => "default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https://*.tile.openstreetmap.org; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'",
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
        ];
        if ($request->isSecure()) $h['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
        foreach ($h as $k => $v) $r->headers->set($k, $v);
        return $r;
    }
}
