<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * En-têtes de sécurité de toutes les réponses web (cahier des charges, exigences de sécurité).
 *
 * - HSTS seulement en HTTPS hors local (le HTTPS est terminé par Traefik / Coolify).
 * - CSP du site public : ressources du site seulement, plus Google Maps (plan chargé au clic).
 *   Livewire / Alpine exigent 'unsafe-eval' et des scripts en ligne. Le back-office Filament
 *   n'a pas de CSP (il charge ses propres scripts dynamiques) mais garde les autres en-têtes.
 * - Cloudflare Web Analytics (statistiques de visite sans cookie) : script injecté par Cloudflare.
 * - Pas de CSP quand le serveur Vite de développement tourne (scripts servis par un autre port).
 */
class SecurityHeaders
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $headers = $response->headers;

        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');

        if ($request->isSecure() && ! app()->isLocal()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if (! $request->is('admin', 'admin/*') && ! Vite::isRunningHot()) {
            $headers->set('Content-Security-Policy', $this->contentSecurityPolicy($request));
        }

        return $response;
    }

    private function contentSecurityPolicy(Request $request): string
    {
        $directives = [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://static.cloudflareinsights.com",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data: blob:",
            "media-src 'self' blob:",
            "font-src 'self'",
            "connect-src 'self' https://cloudflareinsights.com",
            'frame-src https://maps.google.com https://www.google.com',
            "frame-ancestors 'self'",
            "form-action 'self'",
            "base-uri 'self'",
            "object-src 'none'",
        ];

        if ($request->isSecure()) {
            $directives[] = 'upgrade-insecure-requests';
        }

        return implode('; ', $directives);
    }
}
