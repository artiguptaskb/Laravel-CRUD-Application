<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/articles', [ArticleController::class, 'show'])->name('article');
Route::get('/articles/add', [ArticleController::class, 'addarticle'])->name('article.add');
Route::post('/articles/add', [ArticleController::class, 'savearticle'])->name('article.save');
Route::get('/articles/edit/{id}', [ArticleController::class, 'editarticle'])->name('article.edit');
Route::post('/articles/edit/{id}', [ArticleController::class, 'updatearticle'])->name('article.update');
Route::get('/articles/delete/{id}', [ArticleController::class, 'deletearticle'])->name('article.delete');
