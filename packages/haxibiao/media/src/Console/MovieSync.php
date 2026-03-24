<?php

namespace Haxibiao\Media\Console;

use Haxibiao\Media\Movie;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Throwable;

/**
 * 同步内涵云长视频数据
 * 文档地址： http: //neihanzy.com/movie/
 */
class MovieSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'movie:sync
        {--force= : 是否强制全部重新同步}
        {--page= : 开始页数}
        {--first= : 每页数量}
        {--db : 数据库模式}
        {--is_neihan= : 是否允许内涵片导入}
        {--source= : 指定资源,如:gmv,新浪资源}
        {--region= : 按地区}
        {--type= : 按分类}
        {--year= : 按年份}
        {--directors= : 按导演}
        {--actors= : 按演员}
        {--id= : 导的开始id}
        {--name= : 指定电影名称}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '同步最新内涵资源的电影';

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
        $this->api();
        return 0;
    }

    public function api()
    {
        $success = 0;
        $fail    = 0;
        $total   = 0;
        $page    = $this->option('page') ?? 1;
        $first   = $this->option('first') ?? 100;

        $returnCount = 0;
        $nunu_count  = 0;
        $kkw_count   = 0;
        $args        = $this->options();
        $args        = array_filter($args);
        do {
            data_set($args, 'page', $page);
            $requestArgs = http_build_query($args);
            $url         = get_neihancloud_api() . "/api/resource/list/" . '?' . $requestArgs;
            $this->info("获取 api: " . $url);
            $result      = json_decode(file_get_contents($url), true);
            $movies      = data_get($result, 'data.movies', []);
            $returnCount = count($movies);

            if ($result['status'] == 200) {
                $total     = data_get($result, 'data.total');
                $pageCount = data_get($result, 'data.pageCount');
                foreach ($movies as $movie) {
                    $total++;
                    $this->syncMovie($movie, $success, $fail, $nunu_count, $kkw_count);
                }
                $page++;
                $this->info("进度页数: $page / $pageCount");
            }
            $this->line("返回条数: $returnCount 页行数:$first 总页数:$pageCount 当前页:$page");
            $end = $returnCount < $first || $pageCount < $page;
        } while (!$end);
        $this->info('共检索出' . $total . '部电影,成功导入：' . $success . '部,失败：' . $fail . '部');
        $this->info("将所有影片计入到搜索库中....");

        if (config('scout.driver') == 'meilisearch') {
            if ($this->confirm('是否需要给本库影片编入scout配置的搜索服务索引内?')) {
                $this->info("请参考 php artisan index:movie 手动更新索引...");
            }
        }
    }

    public function syncMovie($movie, &$success, &$fail, &$nunu_count, &$kkw_count)
    {
        try {
            $movie = @json_decode(json_encode($movie), true);
            $model = Movie::firstOrNew([
                'name' => $movie['name'],
                'year' => $movie['year'],
            ]);

            //修复国家
            $country          = $movie['country'] ?? $movie['region'] ?? null;
            $movie['country'] = $country;
            //修复region
            $region = '其他';
            if ($country) {
                if (str_contains($country, '美国')) {
                    $region = '美剧';
                }
                if (str_contains($country, '韩国')) {
                    $region = '韩剧';
                }
                if (str_contains($country, '日本')) {
                    $region = '日剧';
                }
                if (str_contains($country, '香港') || str_contains($country, '台湾')) {
                    $region = '港剧';
                }
                if (str_contains($country, '中国') || str_contains($country, '大陆') || str_contains($country, '国产')) {
                    $region = '国产';
                }
            }
            $movie['region']   = $region;
            $movie['producer'] = str_limit($movie['producer'] ?? $movie['directors'], 97, '...');
            $movie['actors']   = str_limit($movie['actors'], 97, '...');
            //剔除简介html代码
            $movie['introduction'] = strip_tags($movie['introduction'] ?? '');
            //同步type
            $movie['type']   = $movie['type_name'] ?? $movie['types'];
            $default_sereies = @json_decode($movie['data'], true) ?? [];
            $movie['data']   = $default_sereies;
            //修复count_series
            $movie['count_series'] = count($default_sereies);
            $movie['status']       = 1;

            if (empty($movie['source_key'])) {
                $movie['source_key'] = $model->source_key;
            }
            self::fillMovieModel($movie, $model);
            $success++;
            $addOrUpdate = $model->wasRecentlyCreated ? '新增' : '更新';
            $this->line('成功' . $success . '部, ' . $addOrUpdate . ':'
                . data_get($movie, 'region') . '-' . data_get($movie, 'name')
                . " - (" . $model->count_series . ")集 id:" . $model->id
                . ' - 资源id:' . data_get($movie, 'id')
                . ' - ' . data_get($movie, 'source'));
        } catch (Throwable $th) {
            // dd($th);
            $fail++;
            $this->error('失败' . $fail . '部, 电影名:' . data_get($movie, 'name'));
        }
    }

    public static function fillMovieModel(array $movie, Movie $model)
    {
        if ($movie['custom_type'] == '电影') {
            $movie['finished'] = 1;
        }
        $model->forceFill(array_only($movie, [
            'name',
            'source',
            'source_key',
            'movie_key',
            'introduction',
            'cover',
            'producer',
            'year',
            'region',
            'actors',
            'rank',
            'country',
            'subname',
            'score',
            'tags',
            'hits',
            'lang',
            'type',
            'data',
            'finished',
            'has_playurl',
            'custom_type',
            'play_lines',
            'source_names',
        ]));

        if (str_contains($movie['type'], '同性')) {
            $model->is_neihan = null;
        }

        if (str_contains($movie['type'], '伦理')) {
            $model->is_neihan = true;
        }

        //空着封面字段查询更快
        if (blank($model->cover)) {
            $model->cover = null;
        }

        $model->saveQuietly();
        return $model;
    }
}
