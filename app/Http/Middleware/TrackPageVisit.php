<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TrackPageVisit
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $routeName = $request->route()?->getName();
        $trackedRoutes = ['home', 'gallery', 'about'];

        if (
            $request->isMethod('GET')
            && $response->isSuccessful()
            && in_array($routeName, $trackedRoutes, true)
        ) {
            $visitorHash = hash_hmac(
                'sha256',
                ($request->ip() ?? '').'|'.($request->userAgent() ?? ''),
                (string) config('app.key')
            );

            try {
                PageVisit::query()->insertOrIgnore([
                    'route_name' => $routeName,
                    'path' => '/'.ltrim($request->path(), '/'),
                    'visitor_hash' => $visitorHash,
                    'visited_date' => now('Asia/Makassar')->toDateString(),
                ]);
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return $response;
    }
}
