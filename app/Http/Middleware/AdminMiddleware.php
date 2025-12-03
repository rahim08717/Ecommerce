<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Auth facade add kora hoyeche

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. Check user login kina
        if(Auth::check())
        {
            // 2. Check user admin kina (1 = Admin)
            if(Auth::user()->role_as == '1')
            {
                return $next($request);
            }
            else
            {
                // User login kintu Admin na hole
                return redirect('/home')->with('status','Access Denied! As you are not Admin');
            }
        }
        else
        {
            // Login na thakle
            return redirect('/login')->with('status','Please Login First');
        }
    }
}
