<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckChildSubscription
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
        if (Auth::guard('child')->check()) {
            $child = Auth::guard('child')->user();
            
            // Check if subscription is paid and valid
            $isPaid = $child->payment_status === 'paid';
            $isValid = $child->access_expiry && $child->access_expiry->isFuture();
            
            if (!$isPaid || !$isValid) {
                return redirect()->route('child.subscription.required');
            }
        }

        return $next($request);
    }
}
