<?php

namespace Haxibiao\Breeze\Http\Middleware;


use Closure;
use Illuminate\Support\Facades\Cookie;

class CachePrivate
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        Cookie::queue('uid', getUserId(), 30);

        $response->headers->set('ETag', md5($response->content()));
        $response->headers->set('Cache-Control', 'private');
        return $response;
    }
}
