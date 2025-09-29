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
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Sitemap\SitemapGenerator;

Route::get('/generate-sitemap', function () {
    SitemapGenerator::create('https://www.genxd.xyz')
        ->writeToFile(public_path('sitemap.xml'));

    return 'Sitemap generated!';
});

Route::get('/api/check-verification', function () {
    return response()->json([
        'verified' => auth()->check() && auth()->user()->hasVerifiedEmail(),
    ]);
})->name('api.check-verification');



Route::get('/login', function () {
    return redirect('/sign-in');
});


Route::get('/email/verify', function () {
    return view('auth.verify-email'); // create this blade below
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {
    $user = User::findOrFail($id);

    // Validate the hash
    if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
        abort(403, 'Invalid verification link.');
    }

    // Mark as verified if not already
    if (!$user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
    }

    // Redirect to your success page instead of /login
    return redirect()->route('verification.success');
})->name('verification.verify');
Route::get('/email/verified-success', function () {
    return view('auth.verification-success'); // create this Blade file
})->name('verification.success');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('status', 'verification-link-sent');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
});

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);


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
Route::post('/cache/files', [FileUploadController::class, 'getFiles'])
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
