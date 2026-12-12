<?php

namespace App\Http\Middleware;

use Closure;
use App\CountryVisit;
use Illuminate\Support\Facades\Session;

class VisitsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!session('visited')) {
            $ipAddresses = $request->ip();
            $country = geoip($ipAddresses)->country;
            $visit = CountryVisit::firstOrCreate([
                'country' => $country
            ]);
            $visit->incrementVisits();
            session(['visited' => 'visited']);
            Session::save();
        }
        return $next($request);
    }

}
