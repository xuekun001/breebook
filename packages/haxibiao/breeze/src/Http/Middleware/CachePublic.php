<?php
namespace Haxibiao\Breeze\Http\Middleware;

use Closure;

class CachePublic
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
        $response = $next($request);

        //默认列表类开启页面缓存1天
        $seconds = 86402;

        //详情类页开启页面缓存最高30天
        $cache_paths = config('cloudflare.cache_paths');
        foreach ($cache_paths as $path => $rule) {
            $days = data_get($rule, 'days', 30);

            if (str_contains(request()->path(), $path)) {
                $seconds = 86400 * $days;
            }
        }
        return $response->header('Cache-Control', 'public, max-age=' . $seconds);
    }
}
