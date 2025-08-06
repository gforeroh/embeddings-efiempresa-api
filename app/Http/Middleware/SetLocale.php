<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $acceptLanguage = $request->header('Accept-Language', 'es');

        $locale = strtolower(trim(explode(',', $acceptLanguage)[0]));

        if (str_contains($locale, '-')) {
            $locale = explode('-', $locale)[0];
        } elseif (str_contains($locale, '_')) {
            $locale = explode('_', $locale)[0];
        }

        if (in_array($locale, ['es', 'en'])) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
