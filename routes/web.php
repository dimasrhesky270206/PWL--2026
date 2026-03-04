<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;



Route::get('/', function () {
    return view('welcome');
});


Route::get('/hello', function () {
 return 'Hello World';
});

Route::get('/world', function () {
 return 'World';
});


Route::get('/user/{dimas}', function ($name) {
return 'Nama saya '.$name;
});


Route::get('/posts/{post}/comments/{comment}', function
($postId, $commentId) {
 return 'Pos ke-'.$postId." Komentar ke-: ".$commentId;
});


Route::get('/user/{name?}', function ($name=null) {
    return 'Nama saya '.$name;
});

Route::get('/user/{name?}', function ($name='John') {
return 'Nama saya '.$name;
});


Route::get('/hello', [WelcomeController::class,'hello']);


Route::get('/', [PageController::class,'index']);
Route::get('/about', [PageController::class,'about']);
Route::get('/articles/{id}', [PageController::class,'articles']);


Route::resource('photos', PhotoController::class);

Route::resource('photos', PhotoController::class)->only([
 'index', 'show'
]);

Route::resource('photos', PhotoController::class)->except([
 'create', 'store', 'update', 'destroy'
]);

Route::get('/greeting', function () {
return view('blog.hello', ['name' => 'Dimas']);
});

Route::get('/greeting', [WelcomeController::class, 'greeting']);