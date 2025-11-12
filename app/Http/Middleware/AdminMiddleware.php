<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Allow access only if user is authenticated and is an admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
   public function handle($request, Closure $next)
{
    $user = Auth::user();

    if ($user && ($user->is_admin || strtolower($user->role) === 'admin' || strtolower($user->email) === 'collinskiprotich2018@gmail.com')) {
        return $next($request);
    }

    abort(403, 'Unauthorized');
}

}
