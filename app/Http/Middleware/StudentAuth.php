<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class StudentAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Session::has('student_id')) {
            // Save intended URL
            Session::put('url.intended', $request->url());
            
            return redirect()->route('student.login')
                ->with('error', 'Silakan login terlebih dahulu untuk melanjutkan');
        }

        return $next($request);
    }
}
