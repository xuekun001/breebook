<?php

namespace Haxibiao\Sns;

use Haxibiao\Sns\Console\InstallCommand;
use Haxibiao\Sns\Console\PublishCommand;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class SnsServiceProvider extends ServiceProvider
{

    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->bindPathsInContainer();

        //注册helpers
        $src_path = __DIR__;
        foreach (glob($src_path . '/Helpers/*.php') as $filename) {
            require_once $filename;
        }

        //注册视图
        if (!app()->configurationIsCached()) {
            $view_paths = array_merge(
                config('view.paths'),
                [sns_path('resources/views')]
            );
            config(['view.paths' => $view_paths]);
        }

        $this->registerMorphMap();

        $this->mergeConfigFrom(
            __DIR__ . '/../config/sns.php',
            'sns'
        );
        $this->mergeConfigFrom(
            __DIR__ . '/../config/redis.php',
            'database.redis'
        );
        $this->commands([
            InstallCommand::class,
            PublishCommand::class,
        ]);
    }

    /**
     * Bootstrap services.
     *
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function boot()
    {
        $this->bindObservers();

        //加载路由
        $this->loadRoutesFrom(
            $this->app->make('sns.path') . '/router.php'
        );

        //安装时需要
        if ($this->app->runningInConsole()) {

            //加载数据库迁移
            $this->loadMigrationsFrom($this->app->make('sns.path.migrations'));

            //发布 资源
            $this->publishes([
                __DIR__ . '/../config/sns.php' => config_path('sns.php'),
                __DIR__ . '/../graphql'        => base_path('graphql/sns'),
            ], 'sns-graphql');
        }
    }

    public function bindObservers()
    {
        //全部迁移到boot下，继承后的observe绑定类型兼容
    }

    protected function bindPathsInContainer()
    {
        foreach ([
            'sns.path'            => $root = dirname(__DIR__),
            'sns.path.config'     => $root . '/config',
            'sns.path.database'   => $database = $root . '/database',
            'sns.path.migrations' => $database . '/migrations',
            'sns.path.graphql'    => $root . '/graphql',
        ] as $abstract => $instance) {
            $this->app->instance($abstract, $instance);
        }
    }

    protected function registerMorphMap()
    {
        $this->morphMap([
            'feedbacks'   => \App\Feedback::class,
            'follows'     => \App\Follow::class,
            'likes'       => \App\Like::class,
            'comments'    => \App\Comment::class,
            'users'       => \App\User::class,
            'collections' => \App\Collection::class,
            'chats'       => \App\Chat::class,
        ]);
    }

    protected function morphMap(array $map = null, bool $merge = true): array
    {
        return Relation::morphMap($map, $merge);
    }
}
