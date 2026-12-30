<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('2026')->name('2026.')->group(function () {
    Route::view('/', 'webaru_2026.home')->name('home');
    Route::view('/about/history', 'webaru_2026.about.history')->name('about.history');
    Route::view('/about/videointro', 'webaru_2026.about.videointro')->name('about.videointro');
    Route::view('/about/symbol', 'webaru_2026.about.symbol')->name('about.symbol');
    Route::view('/about/strategic', 'webaru_2026.about.strategic')->name('about.strategic');
});

Route::view('/2026/about/map', 'webaru_2026.about.map')->name('2026.about.map');
Route::view('/2026/about/structure', 'webaru_2026.about.structure')->name('2026.about.structure');
Route::view('/2026/about/executive', 'webaru_2026.about.executive')->name('2026.about.executive');
