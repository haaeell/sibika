<?php

use App\Http\Controllers\EligibleStudentController;
use App\Http\Controllers\GraduationStudentController;
use App\Http\Controllers\StudentArticleController;
use App\Http\Controllers\StudentBiodataController;
use App\Http\Controllers\StudentCounselingController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentPasswordController;
use App\Http\Controllers\StudentScoreController;
// use App\Http\Controllers\StudentViolationController;
use App\Http\Middleware\EnsureScoreInputOpen;
use Illuminate\Support\Facades\Route;

Route::prefix('siswa')
    ->name('siswa.')
    ->middleware(['auth', 'role:siswa', 'password.changed'])
    ->group(function (): void {
        Route::get('/dashboard', StudentDashboardController::class)->name('dashboard');
        Route::get('/eligible', [EligibleStudentController::class, 'index'])->name('eligible.index');
        Route::get('/kelulusan', [GraduationStudentController::class, 'index'])->name('graduation.index');
        Route::get('/kelulusan/surat', [GraduationStudentController::class, 'certificate'])->name('graduation.certificate');
        Route::post('/eligible/respond', [EligibleStudentController::class, 'respond'])->name('eligible.respond');
        Route::get('/artikel', [StudentArticleController::class, 'index'])->name('articles.index');
        Route::get('/artikel/{article:slug}', [StudentArticleController::class, 'show'])->name('articles.show');
        Route::put('/password', [StudentPasswordController::class, 'update'])->name('password.update');
        Route::get('/biodata', [StudentBiodataController::class, 'index'])->name('biodata.index');
        Route::get('/konseling', StudentCounselingController::class)->name('counseling.index');
        // Akses pelanggaran siswa sementara dinonaktifkan; aktifkan bersama menunya di layouts/app.blade.php.
        // Route::get('/pelanggaran', StudentViolationController::class)->name('violations.index');
        // Route::get('/pelanggaran/{violation}/surat-peringatan', [StudentViolationController::class, 'download'])->name('violations.warning-letter');
        Route::put('/biodata', [StudentBiodataController::class, 'update'])->name('biodata.update');
        Route::post('/biodata/photo', [StudentBiodataController::class, 'uploadPhoto'])->name('biodata.photo.store');
        Route::get('/biodata/photo', [StudentBiodataController::class, 'photo'])->name('biodata.photo.show');
        Route::post('/biodata/documents', [StudentBiodataController::class, 'uploadDocument'])->name('biodata.documents.store');
        Route::post('/biodata/personal-documents', [StudentBiodataController::class, 'uploadPersonalDocument'])->name('biodata.personal-documents.store');
        Route::post('/biodata/certificates/temp', [StudentBiodataController::class, 'uploadTempCertificate'])->name('biodata.certificates.temp.store');
        Route::get('/biodata/documents/{document}/download', [StudentBiodataController::class, 'downloadDocument'])->name('biodata.documents.download');
        Route::delete('/biodata/documents/{document}', [StudentBiodataController::class, 'destroyDocument'])->name('biodata.documents.destroy');
        Route::get('/nilai', [StudentScoreController::class, 'index'])->name('scores.index');
        Route::post('/nilai/save', [StudentScoreController::class, 'save'])->middleware(EnsureScoreInputOpen::class)->name('scores.save');
        Route::post('/nilai/request-edit', [StudentScoreController::class, 'requestEdit'])->middleware(EnsureScoreInputOpen::class)->name('scores.request-edit');
    });
