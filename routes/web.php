<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\MiscController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MiscController::class, 'default'])->name('default.view');

Route::group([
    'prefix' => 'users',
    'controller' => UserController::class
    ], function(){
    Route::get('/', [UserController::class, 'users'])->name('user.savedList');
    Route::post('/', [UserController::class, 'userAdd'])->name('user.save');
});

Route::group([
    'prefix' => 'blogs',
    'controller' => BlogController::class
    ], function(){
    Route::get('/', 'blogList')->name('blog.list');
    Route::get('/create', 'createBlogView')->name('blog.write');
    Route::post('/create', 'createBlog')->name('blog.publish');
    Route::get('/{id}', 'blogView')->name('blog.view');
    Route::post('/{id}', 'blogComment')->name('blog.comment');
    Route::get('/{id}/edit', 'editBlogView')->name('blog.edit');
    Route::post('/{id}/edit', 'editBlog')->name('blog.save');
});

Route::group([
    'prefix' => 'trash',
    'controller' => TrashController::class
    ], function(){
    Route::get('/', 'trashBin')->name('trash.view');

});

Route::fallback([MiscController::class, 'fallbackHandle'])->name('fallback.page');