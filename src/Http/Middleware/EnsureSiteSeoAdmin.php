<?php

namespace Srg\SiteSeo\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSiteSeoAdmin
{
    /**
     * Restricts access to users whose email is in the configured siteseo.admin_emails list.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $allowedEmails = config('siteseo.admin_emails', []);

        if ($user && in_array($user->email, $allowedEmails, true)) {
            return $next($request);
        }

        abort(403);
    }
}
