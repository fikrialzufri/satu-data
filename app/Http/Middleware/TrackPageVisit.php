<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\PageVisit;

class TrackPageVisit
{
    protected $excludePaths = [
        '/api/',
        '/_debugbar',
        '/storage/',
        '/plugins/',
        '/template/',
        '/css/',
        '/js/',
        '/img/',
        '/fonts/',
        '/favicon',
        '/robots.txt',
    ];

    protected $excludePatterns = [
        '/\.(css|js|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot|map)$/i',
    ];

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($this->shouldTrack($request)) {
            $url = $request->fullUrl();
            $ip = $request->ip();
            $userAgent = $request->userAgent();
            
            PageVisit::recordVisit($url, $ip, $userAgent);
        }

        return $response;
    }

    protected function shouldTrack(Request $request): bool
    {
        $path = $request->path();
        $fullUrl = $request->fullUrl();

        foreach ($this->excludePaths as $exclude) {
            if (str_starts_with($path, $exclude) || str_contains($fullUrl, $exclude)) {
                return false;
            }
        }

        foreach ($this->excludePatterns as $pattern) {
            if (preg_match($pattern, $path)) {
                return false;
            }
        }

        return $request->isMethod('GET') && !$request->ajax() && !$request->wantsJson();
    }
}