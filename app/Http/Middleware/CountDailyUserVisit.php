<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Cookie;

class CountDailyUserVisit
{
    public function handle($request, Closure $next)
    {
        $cookieName = 'unique_visit_id';
        $cookieValue = $request->cookie($cookieName);
        $today = Carbon::today()->toDateString();

        if (!$cookieValue) {
            // Generate ID & simpan ke database
            $cookieValue = Str::uuid()->toString();

            Visit::create([
                'visited_today' => $cookieValue,
                'ip_address' => $request->ip(),
                'visit_date' => $today,
            ]);

            $response = $next($request);
            $response->headers->setCookie(
                new Cookie($cookieName, $cookieValue, now()->addYears(1))
            );
            return $response;
        }

        // Jika cookie sudah ada, cek apakah sudah di database
        if (!Visit::where('visited_today', $cookieValue)->where('visit_date', $today)->exists()) {
            Visit::create([
                'visited_today' => $cookieValue,
                'ip_address' => $request->ip(),
                'visit_date' => $today,
            ]);
        }

        return $next($request);
    }
}

