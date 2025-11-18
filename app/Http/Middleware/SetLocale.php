<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Get locale from session, or default to 'uz'
        $locale = session('lang', 'uz');

        // Validate locale
        if (!in_array($locale, ['uz', 'ru', 'en'])) {
            $locale = 'uz';
        }

        // Set application locale
        App::setLocale($locale);

        return $next($request);
    }
}
