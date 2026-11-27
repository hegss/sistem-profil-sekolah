<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Hanya catat request GET pada halaman publik (bukan admin, login, atau aset)
        if ($request->isMethod('get') && ! $request->is('admin*') && ! $request->ajax()) {
            Visitor::firstOrCreate(
                [
                    'ip_address' => $request->ip(),
                    'visit_date' => now()->toDateString(),
                ],
                [
                    'user_agent' => substr((string) $request->userAgent(), 0, 255),
                ]
            );
        }

        return $next($request);
    }
}
