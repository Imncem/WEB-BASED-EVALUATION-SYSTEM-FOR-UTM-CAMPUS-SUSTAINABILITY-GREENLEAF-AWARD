<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', fn () => redirect()->route('login'))->name('home');
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::get('/', fn () => redirect()->route('dashboard'))
    ->middleware('auth');

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/results-summary', [DashboardController::class, 'resultsSummary'])->name('results.summary');
    Route::get('/reports/generate', [DashboardController::class, 'generateReportForm'])->name('reports.generate');
    Route::get('/reports/download', [DashboardController::class, 'downloadGeneratedReport'])->name('reports.download');

    Route::prefix('admin')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/', [AdminController::class, 'index'])->name('admin.home');
            Route::post('/submissions/{submission}/assign-evaluator', [AdminController::class, 'assignEvaluator'])
                ->name('admin.submissions.assign');
            Route::post('/submissions/{submission}/reassign-evaluator', [AdminController::class, 'reassignEvaluator'])
                ->name('admin.submissions.reassign');
            Route::post('/submissions/{submission}/cancel-assignment', [AdminController::class, 'cancelAssignment'])
                ->name('admin.submissions.cancel');
        });

    Route::get('/evaluate', fn () => redirect()->route('evaluator.index'))
        ->middleware('role:evaluator,admin')
        ->name('evaluate.home');

    Route::get('/submit', [SubmissionController::class, 'create'])
        ->middleware('role:ptj')
        ->name('ptj.home');

    Route::get('/submissions/create', [SubmissionController::class, 'create'])
        ->middleware('role:ptj,admin')
        ->name('submissions.create');

    Route::post('/submissions', [SubmissionController::class, 'store'])
        ->middleware('role:ptj,admin')
        ->name('submissions.store');

    Route::resource('submissions', SubmissionController::class)->except(['create', 'store']);

    Route::get('/submissions/{submission}/preview', [SubmissionController::class, 'preview'])
        ->name('submissions.preview');
    Route::get('/submissions/{submission}/download', [SubmissionController::class, 'downloadReport'])
        ->name('submissions.download');
    Route::prefix('evaluator')
        ->middleware('role:evaluator,admin')
        ->group(function () {
            Route::get('/', [EvaluationController::class, 'index'])->name('evaluator.index');
            Route::get('/submissions/{submission}/evaluate', [EvaluationController::class, 'redirectToFirstSection'])->name('evaluator.evaluations.entry');
            Route::get('/submissions/{submission}/evaluate/{sectionSlug}', [EvaluationController::class, 'showSection'])->name('evaluator.evaluations.show');
            Route::post('/submissions/{submission}/evaluate/{sectionSlug}/draft', [EvaluationController::class, 'saveDraftSection'])->name('evaluator.evaluations.saveDraft');
            Route::post('/submissions/{submission}/evaluate/{sectionSlug}/submit', [EvaluationController::class, 'submitFinal'])->name('evaluator.evaluations.submit');
        });

    Route::get('/submissions/{submission}/evaluate', [EvaluationController::class, 'create'])
        ->middleware('role:admin,evaluator')
        ->name('evaluations.create');
});
