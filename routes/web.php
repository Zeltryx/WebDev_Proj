<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\MiscController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class, 'index'])->name('default.view');

Route::prefix('users')->controller(UserController::class)->group(function () {
    Route::get('/', 'index')->name('users.index');
    Route::get('/create', 'create')->name('users.create');
    Route::post('/', 'store')->name('users.store');
    Route::get('/{id}/edit', 'edit')->name('users.edit');
    Route::put('/{id}', 'update')->name('users.update');
    Route::delete('/{id}', 'destroy')->name('users.destroy');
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
    Route::put('/{id}/edit', 'editBlog')->name('blog.save');
    Route::delete('/{id}', 'softDeleteBlog')->name('blog.softDelete');
    Route::delete('/{id}/comment', 'deleteComment')->name('comment.delete');
});

Route::group([
    'prefix' => 'trash',
    'controller' => TrashController::class
    ], function () {
    Route::get('/', 'trashBin')->name('trash.view');
    Route::post('/users/{id}/restore', 'restoreUser')->name('trash.users.restore');
    Route::delete('/users/{id}/force-delete', 'forceDeleteUser')->name('trash.users.forceDelete');
    Route::post('/blogs/{id}/restore', 'restoreBlog')->name('trash.blogs.restore');
    Route::delete('/blogs/{id}/force-delete', 'forceDeleteBlog')->name('trash.blogs.forceDelete');
});

Route::fallback([MiscController::class, 'fallbackHandle'])->name('fallback.page');