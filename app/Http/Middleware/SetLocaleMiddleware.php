<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocaleMiddleware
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
         $locale =
            $request->header('Accept-Language') ??
            $request->query('lang') ??
            session('locale', config('app.locale'));


        if (!in_array($locale, ['en', 'ar'])) {
            $locale = config('app.fallback_locale', 'en');
        }

        if ($request->hasSession()) {
            session(['locale' => $locale]);
        }

        App::setLocale($locale);


        return $next($request);
    }
}
