<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ExamSessionController;
use App\Http\Controllers\User\ProctoringController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to login or dashboard
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Admin routes
    Route::middleware(\App\Http\Middleware\AdminMiddleware::class)
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

            // User Management
            Route::resource('users', UserController::class);

            // Exam Management
            Route::resource('exams', ExamController::class);

            // Question Management (nested under exams)
            Route::resource('exams.questions', QuestionController::class)->shallow();

            // Results
            Route::get('/results', [ResultController::class, 'index'])->name('results.index');
            Route::get('/results/{session}', [ResultController::class, 'show'])->name('results.show');
        });

    // User routes
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    });

    // Exam routes (for participants)
    Route::prefix('exam')->name('exam.')->group(function () {
        Route::get('/{exam}/preflight', [ExamSessionController::class, 'preflight'])->name('preflight');
        Route::post('/{exam}/start', [ExamSessionController::class, 'start'])->name('start');
        Route::get('/session/{session}', [ExamSessionController::class, 'take'])->name('take');
        Route::post('/session/{session}/answer', [ExamSessionController::class, 'saveAnswer'])->name('answer');
        Route::post('/session/{session}/submit', [ExamSessionController::class, 'submit'])->name('submit');
        Route::post('/session/{session}/disqualify', [ExamSessionController::class, 'disqualify'])->name('disqualify');
        Route::get('/session/{session}/result', [ExamSessionController::class, 'result'])->name('result');

        // Proctoring
        Route::post('/session/{session}/proctoring', [ProctoringController::class, 'logIncident'])->name('proctoring');
    });
});
