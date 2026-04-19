
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || !Auth::user()->isPatient()) {
            return redirect()->route('login')
                   ->with('error', 'Access denied.');
        }
        return $next($request);
    }
}