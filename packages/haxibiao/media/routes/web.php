<?php

use Illuminate\Support\Facades\Route;

// 图片
Route::resource('/image', 'ImageController');

// 视频
Route::get('/video/list', 'VideoController@list');
Route::get('/video/{id}', 'VideoController@show');
Route::get('/video/{id}/process', 'VideoController@processVideo');
Route::resource('/video', 'VideoController');

// 长视频
Route::any('/movie/login', 'MovieController@login');
Route::get('/movie/list/{pattern}', 'MovieController@list');
