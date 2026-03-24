<?php

namespace Haxibiao\Breeze;

use Haxibiao\Breeze\Console\InstallCommand;
use Haxibiao\Breeze\Console\PublishCommand;
use Haxibiao\Breeze\Helpers\RequestContextManager;
use Haxibiao\Breeze\Services\MetaService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class BreezeServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [];

    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //注册helpers
        $src_path = __DIR__;
        foreach (glob($src_path . '/Helper/*.php') as $filename) {
            require_once $filename;
        }

        $this->bindPathsInContainer();

        //注册视图
        if (!app()->configurationIsCached()) {
            $view_paths = array_merge(
                config('view.paths'),
                [breeze_path('resources/views')]
            );
            config(['view.paths' => $view_paths]);

            //注册pwa的views
            $this->loadViewsFrom([breeze_path('resources/views/pwa')], 'pwa');
        }

        //加载配置
        if (!app()->configurationIsCached()) {
            $this->mergeConfigFrom(breeze_path('config/disks.php'), 'filesystems.disks');
            $this->mergeConfigFrom(breeze_path('config/breeze.php'), 'breeze');
            $this->mergeConfigFrom(breeze_path('config/cloudflare.php'), 'cloudflare');

            //默认pwa配置
            $this->mergeConfigFrom(breeze_path('config/pwa.php'), 'pwa');

            //覆盖pwa配置
            if (file_exists(config_path('pwa.php'))) {
                $this->mergeConfigFrom(config_path('pwa.php'), 'pwa');
            }
        }

        // Register Commands
        $this->registerCommands();

        //注册blade directives
        $this->registerBladeDirectives();

        //注册单例
        $this->registerSingleton();

        //Vite默认异步加载JS的修复
        $this->registerViteService();
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot(\Illuminate\Routing\Router$router, \Illuminate\Contracts\Http\Kernel$kernel)
    {

        //加载 breeze 自带的 assets
        load_breeze_assets();

        //加载路由
        if (config('breeze.enable.routes', true)) {
            $this->loadRoutesFrom(__DIR__ . '/../router.php');
        }

        //加载中间件
        $this->registerMiddlewares($router, $kernel);

        $this->bindObservers();
        $this->bindListeners();

        //env配置是否强制https
        if (is_prod()) {
            URL::forceScheme('https');
        }

        //修复分页样式
        Paginator::useBootstrap();

        //安装时需要
        if ($this->app->runningInConsole()) {

            // 安装数据库
            if (config('breeze.enable.migration')) {
                $this->loadMigrationsFrom(app('breeze.path.migrations'));
            }

            // 发布时可以自定义的配置
            $this->publishes([
                __DIR__ . '/../config/breeze.php' => config_path('breeze.php'),
                __DIR__ . '/../config/matomo.php' => config_path('matomo.php'),
                __DIR__ . '/../config/pwa.php'    => config_path('pwa.php'),
            ], 'breeze-config');

            // 发布前端资源(支持自定义修改时)

            //发布时可以用的graphql文件
            $this->publishes([
                __DIR__ . '/../graphql' => base_path('graphql'),
            ], 'breeze-graphql');
        }
    }

    public function registerCommands()
    {
        $this->commands([
            InstallCommand::class,
            PublishCommand::class,

            Console\Views\ImageLogo::class,
            Console\Views\DeployManifest::class,

            Console\Ops\OpcacheReset::class,
            Console\Ops\ViteCdn::class,
            Console\Ops\JsdelivrPurge::class,
            Console\Ops\CloudflareCdn::class,
            Console\Ops\CloudflareZone::class,

            Console\Ops\EnvRefresh::class,
            Console\Ops\SetEnv::class,
            Console\Ops\UpdateEnv::class,

            Console\Dimension\ArchiveAll::class,
            Console\Dimension\ArchiveRetention::class,
            Console\Dimension\ArchiveUser::class,
            Console\Dimension\ArchiveWithdraw::class,

            Console\Matomo\MatomoProxy::class,
            Console\Matomo\MatomoClient::class,
            Console\Matomo\MatomoGoalModuleCommand::class,
        ]);
    }

    public function registerMiddlewares($router, $kernel)
    {
        //中间件: 全局cors
        if (config('breeze.enable.cors')) {
            $kernel->prependMiddleware(\Haxibiao\Breeze\Http\Middleware\EnableCors::class);
        }

        //中间件: breeze用户身份检查
        $router->aliasMiddleware('admin', \Haxibiao\Breeze\Http\Middleware\AuthAdmin::class);
        $router->aliasMiddleware('editor', \Haxibiao\Breeze\Http\Middleware\AuthEditor::class);

        //laravel
        $router->aliasMiddleware('verified', \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class);
        $router->aliasMiddleware('signed', \Illuminate\Routing\Middleware\ValidateSignature::class);

        //中间件: 页面cdn缓存用
        $router->aliasMiddleware('cache.public', \Haxibiao\Breeze\Http\Middleware\CachePublic::class);
        $router->aliasMiddleware('cache.private', \Haxibiao\Breeze\Http\Middleware\CachePrivate::class);
        $router->pushMiddlewareToGroup('page', \Haxibiao\Breeze\Http\Middleware\CachePublic::class);
    }

    public function registerSingleton()
    {
        //请求下文管理
        $this->app->singleton('requestContext', function ($app) {
            return new RequestContextManager();
        });

        //备案配置
        $this->app->singleton('app.config.beian', function ($app) {
            return \App\AppConfig::where([
                'group' => 'record',
                'name'  => 'web',
            ])->first();
        });

        //aso配置
        $this->app->singleton('asos', function ($app) {
            return \App\Aso::all();
        });

        //seo配置
        $this->app->singleton('seos', function ($app) {
            return \App\Seo::all();
        });

        //违禁词
        $this->app->singleton('bad_words', function ($app) {
            $words = \Haxibiao\Breeze\BadWord::all()->pluck('word')->toArray();
            $words = array_unique($words);
            //添加违禁词给SensitiveFacade的tree
            foreach ($words as $word) {
                \Haxibiao\Helpers\Facades\SensitiveFacade::addWord($word);
            }
            return $words;
        });
    }

    public function registerViteService()
    {
        $this->app->booting(function () {
            $this->app->bind(
                \Illuminate\Foundation\Vite::class,
                \Haxibiao\Breeze\Services\ViteService::class
            );
        });
    }

    public function registerBladeDirectives()
    {
        Blade::directive('timeago', function ($expression) {
            return "<?php echo diffForHumansCN($expression); ?>";
        });
        //将秒数转换成 分:秒
        Blade::directive('sectominute', function ($expression) {
            return "<?php echo gmdate('i:s', $expression); ?>";
        });

        Blade::directive('pwa', function () {
            if (env('PWA_CDN')) {
                return (new MetaService)->render();
            } else {
                // web touch icons
                return "<?php echo web_touch_icons(); ?>";
            }
        });

        Blade::if('admin', function () {
            return currentUser() && currentUser()->checkAdmin();
        });

        Blade::if('editor', function () {
            return currentUser() && currentUser()->checkEditor();
        });

        Blade::if('weixin', function () {
            return request('weixin');
        });
    }

    public function bindObservers()
    {
        \Haxibiao\Breeze\BadWord::observe(\Haxibiao\Breeze\Observers\BadWordObserver::class);
        \Haxibiao\Task\Contribute::observe(\Haxibiao\Breeze\Observers\ContributeObserver::class);
    }

    public function bindListeners()
    {
        \Illuminate\Support\Facades\Event::listen(
            'Haxibiao\Breeze\Events\NewLike',
            'Haxibiao\Breeze\Listeners\SendNewLikeNotification'
        );
        \Illuminate\Support\Facades\Event::listen(
            'Haxibiao\Breeze\Events\NewFollow',
            'Haxibiao\Breeze\Listeners\SendNewFollowNotification'
        );
        \Illuminate\Support\Facades\Event::listen(
            'Haxibiao\Breeze\Events\NewReport',
            'Haxibiao\Breeze\Listeners\SendNewReportNotification'
        );
        \Illuminate\Support\Facades\Event::listen(
            'Haxibiao\Breeze\Events\NewComment',
            'Haxibiao\Breeze\Listeners\SendNewCommentNotification'
        );
        \Illuminate\Support\Facades\Event::listen(
            'Haxibiao\Breeze\Events\NewComment',
            'Haxibiao\Breeze\Listeners\UpdateCommentMorphData'
        );

        // 新私信消息broadcast即可，暂时无需发通知或邮件SMS等
        // \Illuminate\Support\Facades\Event::listen(
        //     'Haxibiao\Breeze\Events\NewMessage',
        //     'Haxibiao\Breeze\Listeners\SendNewMessageNotification'
        // );
    }

    protected function bindPathsInContainer()
    {
        foreach ([
            'breeze.path'            => $root = dirname(__DIR__),
            'breeze.path.config'     => $root . '/config',
            'breeze.path.database'   => $database = $root . '/database',
            'breeze.path.migrations' => $database . '/migrations',
            'breeze.path.seeders'    => $database . '/seeders',
            'breeze.path.graphql'    => $root . '/graphql',
        ] as $abstract => $instance) {
            $this->app->instance($abstract, $instance);
        }
    }
}
