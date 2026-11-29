<?php

use App\Http\Controllers\Web\AlbumWebController;
use App\Http\Controllers\Web\ArtistWebController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/albums');

Route::name('web.')->group(function () {
    Route::resource('artists', ArtistWebController::class)->except(['create', 'show']);
    Route::resource('albums', AlbumWebController::class)->except(['create', 'show']);
});