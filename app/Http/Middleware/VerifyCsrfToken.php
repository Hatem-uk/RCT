<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
   protected $except = [
    'payment/callback',
    'payment/success',
    'api/houses',
    'send-notifications', // Add your specific route
// or '/houses' depending on your API route prefix
];

}
