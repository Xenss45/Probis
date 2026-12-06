<?php

use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\LeadRegistrationController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');
Route::get('/daftar', [LeadRegistrationController::class, 'create'])->name('leads.create');
Route::post('/daftar', [LeadRegistrationController::class, 'store'])->name('leads.store');
Route::get('/daftar/terima-kasih', [LeadRegistrationController::class, 'thanks'])->name('leads.thanks');

Route::middleware(['auth', 'role:admin,viewer'])->group(function () {
    Route::get('/rekap', [ReportController::class, 'index'])->name('dashboard');
    Route::get('/rekap/ekspor', [ReportController::class, 'export'])->name('reports.csv');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin/leads')->name('admin.leads.')->group(function () {
    Route::get('/', [LeadController::class, 'index'])->name('index');
    Route::get('/{lead}', [LeadController::class, 'show'])->name('show');
    Route::post('/{lead}/valid', [LeadController::class, 'markValid'])->name('valid');
    Route::post('/{lead}/tidak-valid', [LeadController::class, 'markInvalid'])->name('invalid');
    Route::post('/{lead}/hubungi', [LeadController::class, 'contact'])->name('contact');
    Route::post('/{lead}/arsipkan', [LeadController::class, 'archive'])->name('archive');
});

require __DIR__.'/auth.php';
