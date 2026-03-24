<?php

use Illuminate\Support\Facades\Route;

// 这里的路由页面默认不走web中间件，用page中间件来适配cloudflare的缓存源服务器控制

// 导航

Route::get('/dianshiju', 'MovieController@dianshiju');
Route::get('/dianying', 'MovieController@dianying');
Route::get('/movie/types', 'MovieController@types');

// 类型页面
Route::get('/movie/dongman', 'MovieController@dongman');
Route::get('/movie/dianshiju', 'MovieController@dianshiju');
Route::get('/movie/zongyi', 'MovieController@zongyi');
Route::get('/movie/dianying', 'MovieController@dianying');
Route::get('/movie/lunli', 'MovieController@lunli');
Route::get('/movie/tongxing', 'MovieController@tongxing');

Route::get('/movie/riju', 'MovieController@riju');
Route::get('/movie/meiju', 'MovieController@meiju');
Route::get('/movie/hanju', 'MovieController@hanju');
Route::get('/movie/gangju', 'MovieController@gangju');

Route::get('/movie/qita', 'MovieController@qita');

// 功能页面
Route::get('/movie/task', 'MovieController@task');
Route::get('/movie/search', 'MovieController@search');
Route::get('/movie/category/{id}', 'MovieController@category');
Route::get('/movie/favorites', 'MovieController@favorites');

// 首页 播放页
Route::resource('/movie', 'MovieController');
