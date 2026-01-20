<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{

    public function handle(Request $request, Closure $next): Response
    {

        if (!Auth::check()) {
        return response()->json(['message' => 'Unauthenticated yet slimane'], 401);
        }
        if(Auth::user()->role == 'admin'){
            return $next($request);
        }
        return response()->json([
                'message'=>"only admins!"
        ]);
    }
}
