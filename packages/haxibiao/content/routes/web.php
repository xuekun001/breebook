<?php

declare (strict_types = 1);

use Illuminate\Contracts\Routing\Registrar as RouteRegisterContract;
use Illuminate\Support\Facades\Route;

//搜索
Route::get('/searchQuery', 'SearchController@searchQuery');
Route::get('/search', 'SearchController@search');
Route::get('/search/users', 'SearchController@searchUsers');
Route::get('/search/movies', 'SearchController@searchMovies');
Route::get('/search/videos', 'SearchController@searchVideos');
Route::get('/search/categories', 'SearchController@searchCategories');
Route::get('/search/collections', 'SearchController@searchCollections');

//管理专题
Route::get('/category/list', 'CategoryController@list');
Route::middleware(config('content.category.middleware', []))->resource('/category', 'CategoryController');

// 动态 - 已重做短视频频道
// Route::resource('/post', 'PostController');

//文章
Route::get('/drafts', 'ArticleController@drafts');
Route::middleware(config('content.article.middleware', []))->resource('/article', 'ArticleController');
Route::any('/share/post/{id}', 'ArticleController@shareVideo');

Route::resource('/collection', 'CollectionController');
Route::get('/share/collection/{id}', 'CollectionController@shareCollection');
/**
 * 问答
 */
Route::post('/question/updateBackground', 'IssueController@add')->name('question.updateBackground');
Route::get('/issue/list', 'IssueController@list');
Route::resource('/issue', 'IssueController');
Route::resource('/answer', 'SolutionController');
Route::get('/categories-for-question', 'IssueController@categories');
Route::get('/question-bonused', 'IssueController@bonused');

/**
 * 创作编辑器
 */
Route::view('/write', 'write')->middleware('auth');

/**
 * 站点seo管理
 */
Route::group(['prefix' => 'seo'], function (RouteRegisterContract $route) {
    // 百度收录查询
    Route::get('/baidu', 'SeoController@baiduInclude');
    Route::get('/baidu/include', 'SeoController@baiduInclude');
    //收录反馈查询
    Route::get('/pushResult', 'SeoController@pushResult');
});

//站点地图索引
Route::get('/sitemap', 'SitemapController@index');
Route::get('/sitemap.xml', 'SitemapController@index');
//单个地图
Route::get('/sitemap/{name_en}', 'SitemapController@name_en');

// robots
Route::get('/robots.txt', 'SeoController@robot');

// robots
Route::get('/shenma-site-verification.txt', 'SeoController@verification');
Route::get('/sogousiteverification.txt', 'SeoController@verification');
