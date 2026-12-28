<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ModelStreamController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\JourneyController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ExportController;
use App\Models\ThreeDModel;
use App\Models\Project;
use App\Models\Article;
use App\Models\ExperienceAlbum;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Portfolio
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio');
Route::get('/portfolio/{slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

// Journey
Route::get('/journey', [JourneyController::class, 'index'])->name('journey');
Route::get('/journey/album/{slug}', [JourneyController::class, 'album'])->name('journey.album');

// Journal
Route::get('/journal', [JournalController::class, 'index'])->name('journal');
Route::get('/journal/{slug}', [JournalController::class, 'show'])->name('journal.show');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store')
    ->middleware('throttle:5,1');

// 3D Model streaming (private)
Route::get('/models/{slug}/stream', [ModelStreamController::class, 'stream'])
    ->name('models.stream')
    ->middleware('throttle:60,1');

// Gallery demo (sementara)
Route::get('/gallery-demo', function () {
    $model = ThreeDModel::where('status', 'published')->first();
    return view('pages.gallery-demo', compact('model'));
})->name('gallery.demo');

// Placeholder untuk fitur yang belum dibangun
Route::view('/gallery', 'pages.placeholder', ['title' => '3D Gallery'])->name('gallery');


Route::post('/admin/force-logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return response()->json(['logged_out' => true]);
})->middleware('auth');
/*
|--------------------------------------------------------------------------
| Sitemap
|--------------------------------------------------------------------------
*/
Route::get('/sitemap.xml', function () {
    $urls = collect([
        ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'weekly'],
        ['loc' => route('portfolio'), 'priority' => '0.9', 'changefreq' => 'weekly'],
        ['loc' => route('journey'), 'priority' => '0.8', 'changefreq' => 'monthly'],
        ['loc' => route('journal'), 'priority' => '0.8', 'changefreq' => 'weekly'],
        ['loc' => route('contact'), 'priority' => '0.6', 'changefreq' => 'yearly'],
    ]);

    foreach (Project::where('status', 'published')->get() as $p) {
        $urls->push([
            'loc' => route('portfolio.show', $p->slug),
            'priority' => '0.7',
            'changefreq' => 'monthly',
        ]);
    }

    foreach (Article::where('status', 'published')->get() as $a) {
        $urls->push([
            'loc' => route('journal.show', $a->slug),
            'priority' => '0.6',
            'changefreq' => 'monthly',
        ]);
    }

    foreach (ExperienceAlbum::where('status', 'published')->get() as $al) {
        $urls->push([
            'loc' => route('journey.album', $al->slug),
            'priority' => '0.5',
            'changefreq' => 'monthly',
        ]);
    }

    return response()->view('sitemap', compact('urls'))
        ->header('Content-Type', 'application/xml');
})->name('sitemap');


// Verifikasi kode email untuk admin
Route::middleware(['auth', 'throttle:20,1'])->controller(\App\Http\Controllers\Admin\EmailCodeController::class)->group(function () {
    Route::get('/admin-verifikasi', 'show')->name('admin.code.show');
    Route::post('/admin-verifikasi', 'verify')->name('admin.code.verify');
    Route::post('/admin-verifikasi/ulang', 'resend')->name('admin.code.resend');
});

Route::middleware(['auth', \App\Http\Middleware\RequireEmailCode::class])->prefix('admin/export')->name('admin.export.')->group(function () {
    Route::get('/transactions', [ExportController::class, 'transactions'])->name('transactions');
    Route::get('/tasks', [ExportController::class, 'tasks'])->name('tasks');
    Route::get('/goals', [ExportController::class, 'goals'])->name('goals');
});

