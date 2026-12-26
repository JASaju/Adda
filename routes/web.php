<?php
use App\Http\Controllers\{AuthController as A, SocialController as S, AccountController as C, ExtraController as E};
use App\Http\Controllers\{CommentController as M, FriendController as F, NotificationController as N, ProfileController as P, HeaderController as H, MediaCheckController as MC};
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SiteTitleController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/robots.txt', [\App\Http\Controllers\SeoController::class, 'robots']);
Route::get('/sitemap.xml', [\App\Http\Controllers\SeoController::class, 'sitemap']);

Route::middleware('guest')->group(function () {
    Route::view('/login','auth')->name('login');
    Route::view('/forgot','forgot');
    Route::post('/forgot',[C::class,'forgot'])->middleware('throttle:3,1');
    Route::get('/reset/{token}',fn (string $token) => view('reset', compact('token')))->name('password.reset');
    Route::post('/reset',[C::class,'reset'])->middleware('throttle:5,1');
    Route::view('/challenge','challenge');
    Route::post('/challenge',[C::class,'challenge'])->middleware('throttle:5,1');
    Route::post('/login',[A::class,'login'])->middleware('throttle:5,1');
    Route::post('/register',[A::class,'register'])->middleware('throttle:5,1');
});
// Attachments have their own limit, so a page full of photos does not use up the general one.
Route::get('/posts/{post}/image',[S::class,'image'])->middleware(['auth','throttle:300,1,files']);
Route::get('/headers/{header}/image',[H::class,'image'])->middleware(['auth','throttle:600,1,headers']);
Route::get('/u/{user}/avatar',[P::class,'avatar'])->middleware(['auth','throttle:600,1,avatars']);

Route::middleware(['auth','throttle:120,1,app'])->group(function () {
    Route::get('/feed',[S::class,'feed'])->name('feed');
    Route::get('/security',[C::class,'security']);
    Route::post('/security',[C::class,'enable'])->middleware('throttle:5,1,security');
    Route::delete('/security',[C::class,'disable'])->middleware('throttle:5,1,security');
    Route::get('/p/{post}',[E::class,'show']);
    Route::get('/reels',[E::class,'reels']);
    Route::get('/market',[E::class,'market']);
    Route::match(['get','post'],'/spaces',[E::class,'spaces']);
    Route::get('/spaces/{id}',[E::class,'space']);
    Route::post('/spaces/{id}/join',[E::class,'join']);
    Route::get('/notes',[N::class,'index']);
    Route::post('/notes/read-all',[N::class,'readAll']);
    Route::post('/notes/{note}/open',[N::class,'open']);
    Route::patch('/notes/{note}',[N::class,'toggle']);
    Route::delete('/notes/{note}',[N::class,'destroy']);
    Route::delete('/notes',[N::class,'clear']);
    Route::get('/live',[E::class,'live']);
    Route::post('/logout',[A::class,'logout']);
    Route::get('/u/{user}',[S::class,'profile']);
    Route::get('/profile/edit',[P::class,'edit']);
    Route::put('/profile',[P::class,'update'])->middleware('throttle:10,1,profile');
    Route::post('/posts',[S::class,'store'])->middleware('throttle:10,1,publish');
    Route::get('/posts/{post}/edit',[S::class,'edit']);
    Route::put('/posts/{post}',[S::class,'update'])->middleware('throttle:20,1,edit');
    Route::post('/posts/{post}/like',[S::class,'like']);
    Route::post('/posts/{post}/comments',[S::class,'comment']);
    Route::delete('/posts/{post}',[S::class,'destroy']);
    Route::put('/comments/{comment}',[M::class,'update']);
    Route::delete('/comments/{comment}',[M::class,'destroy']);
    Route::get('/headers',[H::class,'index']);
    Route::get('/spaces/{space}/headers',[H::class,'index'])->whereNumber('space');
    Route::post('/headers',[H::class,'store'])->middleware('throttle:20,1,header-edit');
    Route::put('/headers/{header}',[H::class,'update'])->middleware('throttle:20,1,header-edit');
    Route::post('/headers/{header}/move',[H::class,'move']);
    Route::delete('/headers/{header}',[H::class,'destroy']);
    Route::put('/spaces/{id}',[E::class,'rename'])->whereNumber('id');
    Route::delete('/spaces/{id}',[E::class,'destroy'])->whereNumber('id');
    Route::get('/friends',[F::class,'index']);
    Route::post('/friends/{user}',[F::class,'store']);
    Route::delete('/friends/{user}',[F::class,'destroy']);
    Route::match(['get','post'],'/chat/{user}',[S::class,'chat']);
});

Route::middleware(['auth', 'can:manage-site-titles'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/media', MC::class)->name('media');
    Route::get('/site-titles', [SiteTitleController::class, 'index'])->name('site-titles.index');
    Route::post('/site-titles', [SiteTitleController::class, 'update'])->name('site-titles.update');
});
