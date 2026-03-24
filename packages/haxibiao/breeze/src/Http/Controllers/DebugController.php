<?php

namespace Haxibiao\Breeze\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Artisan;

class DebugController extends Controller
{

    public function phpinfo()
    {
        echo phpinfo();
    }

    public function clearcf()
    {
        $rs = Artisan::call('cloudflare:cdn --purge', ['--host' => get_domain()]);
        if ($rs == "0") {
            return "cloudflare cdn purge success";
        }
    }

    public function opcache_reset()
    {
        $rs = opcache_reset();
        if ($rs == "1") {
            return "opcache reset success";
        }
    }

    public function debug()
    {
        $env_file = base_path('.env');
        $env      = file_get_contents($env_file);
        if (str_contains($env, 'APP_DEBUG=true')) {
            $env = str_replace('APP_DEBUG=true', 'APP_DEBUG=false', $env);
            file_put_contents($env_file, $env);
            return '<h1 style="color:green"> Now debug disabled ! </h1>';
        } else {
            $env = str_replace('APP_DEBUG=false', 'APP_DEBUG=true', $env);
            file_put_contents($env_file, $env);
            return '<h1 style="color:red"> Now debug enabled ! </h1>';
        }
    }

    public function logShow()
    {
        $day = date("Y-m-d");
        //支持之前天数的日志文件
        if ($d = request('d')) {
            $day = now()->subDays($d)->toDateString('Y-m-d');
        }
        $today_log = base_path() . '/storage/logs/laravel-' . $day . '.log';

        if (file_exists($today_log)) {
            $error_log_html = str_replace("\n", "<br/>", file_get_contents($today_log));
            $error_log_html = str_replace("production.ERROR", "<span style='color:red'>production.ERROR</span>", $error_log_html);
            $error_log_html = str_replace("prod.ERROR", "<span style='color:red'>prod.ERROR</span>", $error_log_html);
            $error_log_html = str_replace("ErrorException", "<span style='color:red'>ErrorException</span>", $error_log_html);
            return $error_log_html;
        } else {
            return '<h1 style="color:green"> Congratulations! Everything is fine! </h1>';
        }
    }

    public function logClear()
    {
        $day = date("Y-m-d");
        //支持之前天数的日志文件
        if ($d = request('d')) {
            $day = now()->subDays($d)->toDateString('Y-m-d');
        }
        $today_log = base_path() . '/storage/logs/laravel-' . $day . '.log';

        if (file_exists($today_log)) {
            unlink($today_log);
            return 'clear logs of today done!';
        } else {
            return '<h1 style="color:green"> No log file! </h1>';
        }
    }
}
