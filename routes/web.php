<?php

use App\Content\Navigation;
use App\Http\Controllers\Guest\Helpdesk\HelpdeskController;
use App\Http\Controllers\Guest\Main\MainController;
use App\Http\Controllers\Guest\Portal\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');

Route::post('/kemitraan', [HelpdeskController::class, 'store'])->name('kemitraan.store');
Route::get('/helpdesk/status', [HelpdeskController::class, 'status'])->name('helpdesk.status');
Route::post('/helpdesk/status', [HelpdeskController::class, 'kirimOtp'])->name('helpdesk.status.kirim');
Route::get('/helpdesk/status/verifikasi', [HelpdeskController::class, 'verifikasi'])->name('helpdesk.status.verifikasi');
Route::post('/helpdesk/status/verifikasi', [HelpdeskController::class, 'cekOtp'])->name('helpdesk.status.cek');
Route::post('/helpdesk/status/kirim-ulang', [HelpdeskController::class, 'kirimUlang'])->name('helpdesk.status.ulang');
Route::get('/helpdesk/status/laporan', [HelpdeskController::class, 'laporan'])->name('helpdesk.status.laporan');

// Public pages are defined by the partnership navigation.
foreach (Navigation::sections() as $section) {
    Route::get('/'.$section['key'], [PortalController::class, 'section'])
        ->defaults('section', $section['key'])
        ->name($section['key'].'.index');

    foreach ($section['children'] as $child) {
        if (Navigation::isExternal($child)) {
            continue;
        }

        Route::get('/'.$section['key'].'/'.$child['slug'], [PortalController::class, 'page'])
            ->defaults('section', $section['key'])
            ->defaults('slug', $child['slug'])
            ->name($section['key'].'.'.$child['slug']);
    }
}

Route::get('/mitra/{slug}', [PortalController::class, 'mitraDetail'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('mitra.detail');

Route::get('/project/{slug}', [PortalController::class, 'projectDetail'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('project.detail');

Route::get('/informasi/berita/{artikel}', [PortalController::class, 'article'])
    ->where('artikel', '[a-z0-9\-]+')
    ->name('informasi.berita.show');

// Retired sections are kept as permanent redirects so old bookmarks keep working.
Route::get('/profil/{any?}', fn (?string $any = null) => redirect()->route($any === 'kontak' ? 'alur.pengajuan' : 'home')->setStatusCode(301))
    ->where('any', '.*');
Route::get('/pilar/{any?}', fn () => redirect()->route('alur.index')->setStatusCode(301))->where('any', '.*');
Route::get('/layanan/{any?}', fn () => redirect()->route('home')->setStatusCode(301))->where('any', '.*');
Route::get('/dokumen/{any?}', fn () => redirect()->route('home')->setStatusCode(301))->where('any', '.*');
Route::get('/proyek/{any?}', fn (?string $any = null) => redirect()->route(str_starts_with((string) $any, 'mitra') ? 'mitra.index' : 'project.index')->setStatusCode(301))
    ->where('any', '.*');
