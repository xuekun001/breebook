<?php

use Haxibiao\Media\MovieHistory;
use Illuminate\Support\Str;

/**
 * media的mix
 */
function media_mix($path)
{
    //启用jsdelivr的cdn加速
    if (is_enable_jsdelivr()) {
        //用压缩版本的
        $asset_path = ends_with('.min.js', $path) ? $path : str_replace('.js', '.min.js', $path);
        $asset_path = ends_with('.min.css', $path) ? $path : str_replace('.css', '.min.css', $path);
        return "https://cdn.jsdelivr.net/gh/haxibiao/haxibiao-media@latest/public/" . $asset_path;
    }
    return breeze_mix($path);
}

function is_enable_mediachain()
{
    return config('media.enable.mediachain', false);
}

function get_neihancloud_api()
{
    return config('media.api.neihancloud', 'https://neihanzy.com');
}

function hash_vod_url($path)
{
    $path = ltrim($path, '/');
    return "http://hashvod-1251052432.file.myqcloud.com/" . $path;
}

/**
 * 格式化电影路由
 * https://pm.haxifang.com/browse/HXB-134
 */
function movie_url($url, $index, $value)
{
    $basename   = basename($url);
    $parameters = explode('-', $basename);
    $new        = data_set($parameters, $index, $value);
    $new        = implode('-', $new);
    return Str::replaceFirst($basename, $new, $url);
}

if (!function_exists('media_path')) {
    function media_path($path)
    {
        return app()->make('media.path') . "/" . $path;
    }
}

//用户播放过的影片记录 movie.header 用
function userPlayedMovies($take = 10)
{
    if ($user_id = getUserId()) {
        return MovieHistory::userPlayedMovies($user_id, $take);
    }
    return [];
}

/**
 * 简单重构内涵电影导航分类
 */
function movie_types($top = false)
{
    if ($top) {
        return [
            '/movie/dianshiju' => '电视剧',
            '/movie/dianying'  => '电影',
            '/movie/dongman'   => '动漫',
            '/movie/zongyi'    => '综艺',
            '/movie/lunli'     => '伦理',
            '/movie/task'      => '任务',
        ];
    } else {
        return [
            '/movie'           => '影厅',
            '/movie/dianshiju' => '电视剧',
            '/movie/dianying'  => '电影',

            '/movie/dongman'   => '动漫',
            '/movie/zongyi'    => '综艺',
            '/movie/lunli'     => '伦理',

            '/movie/meiju'     => '美剧',
            '/movie/hanju'     => '韩剧',
            '/movie/gangju'    => '港剧',
            '/movie/riju'      => '日剧',

            '/movie/qita'      => '其他',
        ];
    }
}

function movie_regions()
{
    return [
        '国产', '美剧', '港剧', '韩剧', '日剧', '泰剧', '印剧',
    ];
}

function movie_years()
{
    return [
        2022, 2021, 2020, 2019, 2018, 2017, 2016,
    ];
}

/**
 * 支持参数 order year region 筛选
 */
function movie_query_filtered($qb)
{
    $order = request('order');
    switch ($order) {
        case 'hot':
            $qb = $qb->latest('rank');
            break;
        case 'score':
            $qb = $qb->latest('score');
            break;
        default:
            $qb = $qb->latest('id');
    }
    if ($year = request('year')) {
        $qb = $qb->where('year', $year);
    }
    if ($region = request('region')) {
        $qb = $qb->where('region', $region);
    }

    return $qb;
}
