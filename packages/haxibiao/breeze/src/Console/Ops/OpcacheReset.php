<?php

namespace Haxibiao\Breeze\Console\Ops;

use Illuminate\Console\Command;

class OpcacheReset extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'opcache:reset {--host=*}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '清理服务端opcache';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $app_domain = env('APP_DOMAIN') ?? parse_url(env('APP_URL'), PHP_URL_HOST);
        $servers    = $this->option('host');
        if (empty($servers)) {
            $servers = [$app_domain];
        }
        $this->clearOpcache($servers);
    }

    protected function clearOpcache($servers)
    {
        $this->info('开始清理opcache');
        $this->info('----------------------------------');
        $opcacheUrl = '';
        foreach ($servers as $server) {
            $this->info($server . ' 清理中');
            $opcacheUrl = "http://" . $server . '/opcache-reset?t=' . time();
            $this->comment($opcacheUrl);
            $r = @file_get_contents($opcacheUrl);
            dump($r);
        }
        $this->info('----------------------------------');
        $this->info('清理完成');
    }
}
