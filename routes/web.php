<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminInsightsController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/robots.txt', function () {
    $lines = [
        'User-agent: *',
        'Allow: /',
        'Disallow: /altara-control-tower',
        'Disallow: /profile',
        'Disallow: /notifications',
        '',
        'Sitemap: '.url('/sitemap.xml'),
    ];

    return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('robots');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/feed', [FeedController::class, 'index'])->name('feed');

Route::get('/explore', [ExploreController::class, 'index'])->name('explore');

Route::get('/about', [AboutController::class, 'index'])->name('about');

// Photos (public browse + detail)
Route::get('/photos/create', [PhotoController::class, 'create'])->middleware('auth')->name('photos.create');
Route::post('/photos', [PhotoController::class, 'store'])->middleware(['auth', 'throttle:5,60'])->name('photos.store');
Route::get('/photos/{photo}', [PhotoController::class, 'show'])->name('photos.show');

// Interactions (auth)
Route::get('/photos/{photo}/comments', [PhotoController::class, 'comments'])->name('photos.comments.index');
Route::post('/photos/{photo}/like', [PhotoController::class, 'like'])->middleware('auth')->name('photos.like');
Route::post('/photos/{photo}/comments', [PhotoController::class, 'comment'])->middleware(['auth', 'throttle:10,1'])->name('photos.comments.store');
Route::post('/photos/{photo}/save', [PhotoController::class, 'save'])->middleware('auth')->name('photos.save');
Route::post('/photos/{photo}/report', [PhotoController::class, 'report'])->middleware('auth')->name('photos.report');

// Admin — Control Tower
Route::prefix('altara-control-tower')->middleware(['auth', 'is_admin'])->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/insights', [AdminInsightsController::class, 'index'])->name('insights');
    Route::post('/insights/reset', [AdminInsightsController::class, 'reset'])->name('insights.reset');
    Route::patch('/photos/{photo}/hide', [AdminController::class, 'hide'])->name('photos.hide');
    Route::patch('/photos/{photo}/unhide', [AdminController::class, 'unhide'])->name('photos.unhide');
    Route::delete('/photos/{photo}', [AdminController::class, 'destroy'])->name('photos.destroy');
    Route::get('/comments', [AdminController::class, 'comments'])->name('comments');
    Route::delete('/comments/{comment}', [AdminController::class, 'destroyComment'])->name('comments.destroy');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}/toggle-admin', [AdminController::class, 'toggleAdmin'])->name('users.toggle-admin');
});

// Public profile + follow
Route::get('/u/{username}', [PublicProfileController::class, 'show'])->name('profile.show');
Route::post('/u/{username}/follow', [FollowController::class, 'toggle'])->middleware(['auth', 'throttle:30,1'])->name('follow.toggle');

// Profile (own settings)
Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::get('/notifications/{id}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
