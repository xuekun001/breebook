<?php
namespace Haxibiao\Helpers;

use FFMpeg\FFMpeg;
use FFMpeg\FFProbe;
use Haxibiao\Helpers\Console\InstallCommand;
use Haxibiao\Helpers\utils\SensitiveUtils;
use Illuminate\Support\ServiceProvider;

class HelpersServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $src_path = __DIR__;
        foreach (glob($src_path . '/functions/*.php') as $filename) {
            require_once $filename;
        }
        foreach (glob($src_path . '/utils/*/*.php') as $filename) {
            require_once $filename;
        }
        // Register Commands
        $this->commands([
            InstallCommand::class,
        ]);

        $this->app->singleton('SensitiveUtils', function ($app) {
            return SensitiveUtils::getInstance()->setTreeByFile(__DIR__ . '/utils/Sensitive/words.txt')
                ->interference(['&', '*', '#', ' ']);
        });

        //FIXME: 视频处理Utils的单例，暂时放入helpers包,后面重构到media
        $this->app->singleton('ffmpeg', function ($app) {
            return FFMpeg::create([
                'ffmpeg.binaries'  => [
                    '/usr/local/bin/ffmpeg',
                    '/usr/local/ffmpeg/bin/ffmpeg',
                    '/usr/bin/ffmpeg',
                ],
                'ffprobe.binaries' => [
                    '/usr/local/bin/ffprobe',
                    '/usr/local/ffmpeg/bin/ffprobe',
                    '/usr/bin/ffprobe',
                ],
            ]);
        });
        $this->app->singleton('ffprobe', function ($app) {
            return FFProbe::create([
                'ffprobe.binaries' => [
                    '/usr/local/bin/ffprobe',
                    '/usr/local/ffmpeg/bin/ffprobe',
                    '/usr/bin/ffprobe',
                ],
            ]);
        });

    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
    }
}
