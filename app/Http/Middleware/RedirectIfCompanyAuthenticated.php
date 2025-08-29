<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Brian2694\Toastr\Facades\Toastr;


class RedirectIfCompanyAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
public function handle($request, Closure $next)
{
    // If already logged in as company
    if (Auth::guard('company')->check()) {
        $user = Auth::guard('company')->user();

        // If status is pending or denied, log out and redirect to login
        if ($user->company_request_status === 'pending') {
            Auth::guard('company')->logout();
            Toastr::warning('Your account is pending approval by admin.');
            return redirect()->route('company.auth.login');
        }

        if ($user->company_request_status === 'denied') {
            Auth::guard('company')->logout();
            Toastr::error('Your account request was denied by admin.');
            return redirect()->route('company.auth.login');
        }

        // If trying to access login/otp/register and already approved, redirect to dashboard
        if ($request->routeIs('company.auth.verify-otp', 'company.auth.register', 'company.auth.login')) {
            return redirect()->route('company.dashboard');
        }
    }

    return $next($request);
}



}