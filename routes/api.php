<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonController;

Route::middleware(['ensure.user'])->group(function () {
    // recommendations / people list
    Route::get('/people', [PersonController::class, 'index']);
    Route::post('/people', [PersonController::class, 'store']); // admin or for seeder usage
    Route::get('/people/{person}', [PersonController::class, 'show']);

    // like/dislike
    Route::post('/people/{person}/like', [PersonController::class, 'like']);
    Route::post('/people/{person}/dislike', [PersonController::class, 'dislike']);

    // list of people the current user liked
    Route::get('/me/liked', [PersonController::class, 'myLiked']);
});
