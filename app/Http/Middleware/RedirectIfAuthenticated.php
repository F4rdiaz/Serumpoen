<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated as Middleware;

class RedirectIfAuthenticated extends Middleware
{
    /**
     * Where to redirect users after authentication.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;
}
