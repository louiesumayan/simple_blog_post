<?php

use App\Http\Controllers\CreatePostController;
use App\Models\Posts;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome',['Posts'=>Posts::latest()->paginate(6)]);
})->name('index.home');

Route::get('/show/blog/post/{id}',function($id){
    return view('show',['Posts'=>Posts::findorfail($id)]);
})->name('index.show');

Route::get('/login',function(){
    return view('login');
})->name('login');

Route::Post('/admin/create_blog', [CreatePostController::class,'store'])->name('admin.create_new_blog');

Route::get('/admin/create_blog',function(){
    return view('partials.admin_create');
})->name('admin.create');

Route::get('/admin/dashboard/{id}',function($id){
    return view('partials.admin_edit', ['Posts'=>Posts::findorfail($id)]);
})->name('admin.edit');

Route::get('/admin/dashboard',function(){
    return view('dashboard',['Posts'=>Posts::latest()->paginate(2)]);
})->name('admin.dashboard');

Route::fallback(
    function(){
            return 'somethings not right';
    }
);