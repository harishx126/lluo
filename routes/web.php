<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\ProfileController;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\Thread;


Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/icons', function () {
    return view('icons');
})->name('icons');
Route::get('/sign-in', function () {
    return view('auth.login');
})->name('sign-in');
use App\Http\Controllers\ThreadController;

Route::get('/forum', function () {
    return view('layouts.forum.forum');
})->name('forum');
Route::get('/threads/{thread}/replies/{parentId}', [ThreadController::class, 'loadReplies'])
     ->name('threads.loadReplies');
     
Route::get('/forum/codebase', function () {
    return view('layouts.forum.codebase');
})->name('forum.codebase');
Route::get('/forum', [ThreadController::class, 'index'])->name('forum');

Route::get('/profile/{username_tag}', [ProfileController::class, 'show'])->name('profile.show');

Route::post('/forum', [ThreadController::class, 'store'])->name('forum.store');
Route::delete('/threads/{thread}', [ThreadController::class, 'destroythread'])
    ->name('threads.destroy');
Route::delete('/posts/{post}', [ThreadController::class, 'destroypost'])
    ->name('posts.destroy');    


Route::post('/login', [LoginController::class, 'authenticate'])->name('login');

Route::get('/sign-up', function () {
    return view('auth.sign-up');
})->name('sign-up');

Route::post('/register', [RegisterController::class, 'store'])->name('register');


Route::get('/set-theme/{theme}', function ($theme) {
    if (in_array($theme, ['dark', 'light'])) {
        session(['theme' => $theme]);
    }
    return back(); // go back to previous page
})->name('set-theme');

use App\Http\Controllers\PostVoteController;

Route::post('/posts/{post}/vote', [PostVoteController::class, 'vote'])->middleware('auth');

Route::get('/thread/{thread}/{slug?}',[ThreadController::class, 'showReply'])->name('forum.reply');
Route::post('/threads/{id}/reply', [ThreadController::class, 'storeReply']);
Route::get('/load-replies/{post}', [ThreadController::class, 'loadReplies'])->name('replies.load');
Route::get('/cache/files/{threadId}/{userId}/{file_type}', [FileUploadController::class, 'getFiles'])
    ->middleware('auth');
Route::delete('/cache/files/{file_type}/{threadId}/{userId}/{index?}', 
    [FileUploadController::class, 'deleteFile']
)->middleware('auth');

Route::post('/upload', [FileUploadController::class, 'store'])->name('file.upload');


     


Route::get('/sitemap.xml', function () {
    $sitemap = Sitemap::create();

    // Add the main forum page
    $sitemap->add(Url::create('/forum')->setLastModificationDate(now()));

    // Add categories (optional)
    // foreach(App\Models\Category::all() as $category) {
    //     $sitemap->add(Url::create("/forum/category/{$category->id}")
    //        ->setLastModificationDate($category->updated_at));
    // }

    // Add all threads dynamically
    foreach (Thread::all() as $thread) {
        $sitemap->add(
            Url::create("/thread/{$thread->id}/{$thread->slug}")
                ->setLastModificationDate($thread->updated_at)
        );
    }

    return $sitemap->toResponse(request());
});




Route::get('/csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
});


Route::post('/logout', function (Request $request) {
    Auth::logout();

    // Optional: invalidate the session & regenerate token
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/sign-in');
})->name('logout');