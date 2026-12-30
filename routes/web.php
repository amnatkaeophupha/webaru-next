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
