<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
   public function handle(Request $request, Closure $next): Response
{
    // Check if session has locale
    if (session()->has('locale')) {
        $locale = session('locale');
    } else {
        // Else fallback to Accept-Language header
        $locale = $request->header('Accept-Language', 'en');
    }

    // Allow only 'en' or 'ar'
    if (!in_array($locale, ['en', 'ar'])) {
        $locale = 'en';
    }

    // Set the locale
    app()->setLocale($locale);

    return $next($request);
}

}
