<?php
namespace Haxibiao\Media;

use Haxibiao\Media\Http\Middleware\MovieGuard;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class MediaServiceProvider extends ServiceProvider
{
    protected $listen = [
        'Haxibiao\Media\Events\PostPublishSuccess' => [
            'Haxibiao\media\Listeners\PostPublishSuccessHandler',
        ],
    ];

    public function register()
    {
        $this->bindPathsInContainer();

        //帮助函数
        $src_path = __DIR__;
        foreach (glob($src_path . '/Helpers/*.php') as $filename) {
            require_once $filename;
        }

        //加载 assets
        load_breeze_assets(media_path('public'));

        //注册视图
        if (!app()->configurationIsCached()) {
            $view_paths = array_merge(
                config('view.paths'),
                [media_path('resources/views')]
            );
            config(['view.paths' => $view_paths]);
        }

        //注册commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                Console\InstallCommand::class,
                Console\PublishCommand::class,
                Console\ImageReFactoringCommand::class,
                Console\CountVideoViewsCommand::class,
                Console\FixVideoIDCommand::class,
                Console\MovieSync::class,
                Console\CollectSync::class,
                Console\StickSync::class,
                Console\VideoPush::class,
                Console\PostPush::class,
                Console\PostSync::class,
                Console\ArticlePush::class,
                Console\ArticleSync::class,
                Console\ComicSync::class,
                Console\ComicPush::class,
                Console\MovieCommentSync::class,
                Console\VideoSync::class,
                Console\CrawlDouyinVideos::class,
                Console\NeihanMovie::class,
                Console\IndexMovie::class,
                Console\IndexArticle::class,
                Console\Audible\AudibleSync::class,
                Console\Novel\NovelSync::class,
                Console\SyncMovieCollect::class,
            ]);
        }

        $this->mergeConfigFrom(__DIR__ . '/../config/media.php', 'media');
    }

    public function boot(\Illuminate\Routing\Router$router, \Illuminate\Contracts\Http\Kernel$kernel)
    {
        $this->bindObservers();

        //定时任务
        $this->callAfterResolving(Schedule::class, function (Schedule $schedule) {
            // 更新视频的每日播放量
            $enabled = config('media.enable.vod', false);
            if ($enabled) {
                $schedule->command('haxibiao:video:CountVideoViewers')->dailyAt('1:30');
            }
        });

        //路由
        $this->loadRoutesFrom(
            __DIR__ . '/../router.php'
        );

        //配置
        if (!app()->configurationIsCached()) {
            $this->mergeConfigFrom(__DIR__ . '/../config/database.php', 'database.connections');
            $this->mergeConfigFrom(__DIR__ . '/../config/disks.php', 'filesystems.disks');
        }

        //安装时需要
        if ($this->app->runningInConsole()) {

            $this->publishes([
                __DIR__ . '/../config/media.php' => config_path('media.php'),
            ], 'media-config');

            $this->publishes([
                __DIR__ . '/../graphql' => base_path('graphql/media'),
            ], 'media-graphql');

            //注册 migrations paths
            $this->loadMigrationsFrom($this->app->make('media.path.migrations'));
        }
        //中间件
        $this->registerMiddlewares($router, $kernel);

        //默认分页样式 Tailwind
        Paginator::useTailwind();
    }

    public function registerMiddlewares($router, $kernel)
    {
        $router->aliasMiddleware('movie', MovieGuard::class);

    }

    public function bindObservers()
    {
        \Haxibiao\Media\Spider::observe(\Haxibiao\Media\Observers\SpiderObserver::class);
        \Haxibiao\Media\Video::observe(\Haxibiao\Media\Observers\VideoObserver::class);
    }

    /**
     * Bind paths in container.
     *
     * @return void
     */
    protected function bindPathsInContainer()
    {
        foreach ([
            'media.path'            => $root = dirname(__DIR__),
            'media.path.config'     => $root . '/config',
            'media.path.graphql'    => $root . '/graphql',
            'media.path.database'   => $database = $root . '/database',
            'media.path.migrations' => $database . '/migrations',
            'media.path.seeds'      => $database . '/seeds',
        ] as $abstract => $instance) {
            $this->app->instance($abstract, $instance);
        }
    }
}
