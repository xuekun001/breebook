<?php

namespace Haxibiao\Breeze\Console\Ops;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ViteCdn extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vite:cdn';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '上传vite的assets到b2做cdn,注意.env ASSET_URL的配置';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        return $this->upload();
    }

    public function upload()
    {
        $assets = Storage::disk('build')->allFiles('assets');
        $b2     = Storage::disk('b2');
        foreach ($assets as $asset_path) {
            $cdn_path = "build/" . $asset_path;
            $b2->put($cdn_path, Storage::disk('build')->get($asset_path));
            $this->line("$cdn_path 上传成功: " . $b2->url($cdn_path));
        }
        return 0;
    }
}
