<?php

use App\Models\Post;
use App\Models\Contact;

use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    $posts = Post::latest()->get();

    return view('home', compact('posts'));
});

/*
|--------------------------------------------------------------------------
| ABOUT
|--------------------------------------------------------------------------
*/

Route::get('/about', function () {

    return view('about');
});

/*
|--------------------------------------------------------------------------
| CONTACT
|--------------------------------------------------------------------------
*/

Route::get('/contact', function () {

    return view('contact');
});

Route::post('/contact-send', [PostController::class, 'contact']);

/*
|--------------------------------------------------------------------------
| CATEGORY
|--------------------------------------------------------------------------
*/

Route::get('/category', function () {

    $cat = request('cat');

    $posts = Post::where('category', $cat)->get();

    return view('category', compact('posts', 'cat'));
});

/*
|--------------------------------------------------------------------------
| POST DETAILS
|--------------------------------------------------------------------------
*/

Route::get('/post/{id}', function ($id) {

    $post = Post::findOrFail($id);

    return view('post', compact('post'));
});

/*
|--------------------------------------------------------------------------
| CREATE POST
|--------------------------------------------------------------------------
*/

Route::get('/create-post', function () {

    return view('create-post');
});

Route::post('/store-post', [PostController::class, 'store']);

/*
|--------------------------------------------------------------------------
| DELETE POST
|--------------------------------------------------------------------------
*/

Route::get('/delete-post/{id}', [PostController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| EDIT POST
|--------------------------------------------------------------------------
*/

Route::get('/edit-post/{id}', [PostController::class, 'edit']);

Route::post('/update-post/{id}', [PostController::class, 'update']);

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/admin', function () {

        $posts = Post::all();

        return view('admin', compact('posts'));
    });

});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    return view('dashboard');

})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';