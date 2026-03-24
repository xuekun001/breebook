<?php

namespace Haxibiao\Breeze\Console\Views;

use Illuminate\Console\Command;
use Intervention\Image\Facades\Image;

class ImageLogo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'image:logo {--appname= : 域名或APP_NAME} {--pwa : PWA用icons和splashs} {--icon= : APP图标源文件} {--splash= : 启动图源文件}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '生成web、app所需的各尺寸icons splash';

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
     * @return mixed
     */
    public function handle()
    {
        $this->info('生成基础网站icons...');
        $appname = $this->option('appname') ?? env('APP_NAME');
        if (blank($appname)) {
            $this->error('必须设置env里的APP_NAME为英文别名 ...');
        }

        $this->makeLogo($appname);

        if ($this->option('pwa')) {
            $this->info('生成PWA所需icon & splash...');
            $this->makePwaIcons($appname);
            $this->makePwaSplashs($appname);
        }
        return 0;
    }

    public function makePwaSplashs($appname)
    {
        //自动搜索
        if (file_exists(public_path("images/splash/default.png"))) {
            $splash_path = public_path("images/splash/default.png");
        }
        if (file_exists(public_path("images/splash/$appname.png"))) {
            $splash_path = public_path("images/splash/$appname.png");
        }
        //输入的path最优先
        if ($this->option('splash')) {
            $splash_path = public_path($this->option('splash'));
        }
        if (!isset($splash_path)) {
            $this->warn("请用参数--splash提供路径或者splash图放入:images/splash/$appname.png");
            return;
        }

        $this->comment('开始pwa所需splashs的生成');

        $image = Image::make($splash_path);

        // $w     = 640;
        // $h     = 1136;
        // $image->resize($w, $h);
        // $image->save(public_path('images/icons/' . $appname . '/splash-' . $w . 'x' . $h . '.png'));

        // $w = 750;
        // $h = 1334;
        // $image->resize($w, $h);
        // $image->save(public_path('images/icons/' . $appname . '/splash-' . $w . 'x' . $h . '.png'));

        $w = 828;
        $h = 1792;
        $image->resize($w, $h);
        $image->save(public_path('images/icons/' . $appname . '/splash-' . $w . 'x' . $h . '.png'));

        // $w = 1125;
        // $h = 2436;
        // $image->resize($w, $h);
        // $image->save(public_path('images/icons/' . $appname . '/splash-' . $w . 'x' . $h . '.png'));

        // $w = 1242;
        // $h = 2208;
        // $image->resize($w, $h);
        // $image->save(public_path('images/icons/' . $appname . '/splash-' . $w . 'x' . $h . '.png'));

        // $w = 1242;
        // $h = 2688;
        // $image->resize($w, $h);
        // $image->save(public_path('images/icons/' . $appname . '/splash-' . $w . 'x' . $h . '.png'));

        // $w = 1536;
        // $h = 2048;
        // $image->resize($w, $h);
        // $image->save(public_path('images/icons/' . $appname . '/splash-' . $w . 'x' . $h . '.png'));

        // $w = 1668;
        // $h = 2224;
        // $image->resize($w, $h);
        // $image->save(public_path('images/icons/' . $appname . '/splash-' . $w . 'x' . $h . '.png'));

        // $w = 1668;
        // $h = 2388;
        // $image->resize($w, $h);
        // $image->save(public_path('images/icons/' . $appname . '/splash-' . $w . 'x' . $h . '.png'));

        $w = 2048;
        $h = 2732;
        $image->resize($w, $h);
        $image->save(public_path('images/icons/' . $appname . '/splash-' . $w . 'x' . $h . '.png'));

        $this->info('完成所有pwa所需splashs的生成');
    }

    public function makePwaIcons($appname)
    {
        if (!file_exists(public_path('images/icons/' . $appname))) {
            mkdir(public_path('images/icons/' . $appname), 0777, true);
        }

        $this->comment('开始pwa所需icons的生成');

        $icon_path = $this->getIconPath($appname);
        $image     = Image::make($icon_path);

        // $size = 72;
        // $image->resize($size, $size);
        // $image->save(public_path('images/icons/' . $appname . '/icon-' . $size . 'x' . $size . '.png'));

        // $size = 96;
        // $image->resize($size, $size);
        // $image->save(public_path('images/icons/' . $appname . '/icon-' . $size . 'x' . $size . '.png'));

        // $size = 128;
        // $image->resize($size, $size);
        // $image->save(public_path('images/icons/' . $appname . '/icon-' . $size . 'x' . $size . '.png'));

        // $size = 144;
        // $image->resize($size, $size);
        // $image->save(public_path('images/icons/' . $appname . '/icon-' . $size . 'x' . $size . '.png'));

        // $size = 152;
        // $image->resize($size, $size);
        // $image->save(public_path('images/icons/' . $appname . '/icon-' . $size . 'x' . $size . '.png'));

        $size = 192;
        $image->resize($size, $size);
        $image->save(public_path('images/icons/' . $appname . '/icon-' . $size . 'x' . $size . '.png'));

        // $size = 384;
        // $image->resize($size, $size);
        // $image->save(public_path('images/icons/' . $appname . '/icon-' . $size . 'x' . $size . '.png'));

        $size = 512;
        $image->resize($size, $size);
        $image->save(public_path('images/icons/' . $appname . '/icon-' . $size . 'x' . $size . '.png'));

        $this->info('完成所有pwa所需icons的生成');
    }

    public function makeLogo($appname)
    {
        if (!is_dir(public_path('images/logo'))) {
            mkdir(public_path('images/logo'), 0777, true);
        }

        $icon_path = $this->getIconPath($appname);
        $image     = Image::make($icon_path);

        //FIXME: 模板中用text_logo的全部需要换banner/get_app_name().png

        $image->resize(160, 160);
        $logoPath = public_path('images/logo/' . $appname . '.touch.png');
        $image->save($logoPath);
        $this->comment(" - " . $logoPath);

        $image->resize(120, 120);
        $logoPath = public_path('images/logo/' . $appname . '.web.png');
        $image->save($logoPath);
        $this->comment(" - " . $logoPath);

        $image->resize(60, 60);
        $logoPath = public_path('images/logo/' . $appname . '.small.png');
        $image->save($logoPath);
        $this->comment(" - " . $logoPath);
    }

    public function getIconPath($appname)
    {
        //默认logo
        $icon_path = null;

        //自动搜索logo
        if (file_exists(public_path('logo/default.png'))) {
            $icon_path = public_path('logo/default.png');
        }
        if (file_exists(public_path('logo/' . $appname . '.png'))) {
            $icon_path = public_path('logo/' . $appname . '.png');
        }

        //手动指定的路径覆盖
        if ($icon = $this->option('icon')) {
            $icon_path = public_path($icon);
        }
        if (!isset($icon_path)) {
            $this->warn("请用参数--icon提供logo文件路径, 或者logo.png放入:public/images/logo/[appname].png");
        }
        return $icon_path;
    }
}
