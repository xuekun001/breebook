<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

Route::get('/', 'CartoonController@index');

// 漫画分类
Route::get('/cartoon', 'CartoonController@all');
// 排行榜
Route::get('/cartoon/rank', 'CartoonController@rank');
// 搜索
Route::get('/cartoon/search', 'CartoonController@search');
// 漫画详情目录
Route::get('/cartoon/{id}', 'CartoonController@show');
// 漫画章节阅读
Route::get('/cartoon/{id}/chapter/{chapter}', 'CartoonController@chapter');

// 小说分类
Route::get('/book', 'BookController@index');
// 更多
Route::get('/book/more', 'BookController@more');
// 搜索
Route::get('/book/search', 'BookController@search');
// 漫画详情目录
Route::get('/book/{id}', 'BookController@show');
// 漫画章节阅读
Route::get('/book/{id}/chapter/{chapter}', 'BookController@chapter');
