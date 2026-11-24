<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmailOtpController;
use App\Http\Controllers\FitnessProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WorkoutScheduleController;
use App\Http\Controllers\ExerciseCatalogController;
use App\Http\Controllers\WorkoutSessionController;
use App\Http\Controllers\WorkoutHistoryController;
use App\Http\Controllers\WorkoutProgressController;
use App\Http\Controllers\NutritionController;
use App\Http\Controllers\FoodLogController;
use App\Http\Controllers\WeightTrackingController;

use App\Http\Controllers\ForumPostController;
use App\Http\Controllers\ForumCommentController;
use App\Http\Controllers\ForumLikeController;
use App\Http\Controllers\ForumCommentReportController;
use App\Http\Controllers\ForumPostReportController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExerciseController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\WorkoutProgramController;
use App\Http\Controllers\Admin\FoodController;
use App\Http\Controllers\Admin\ForumModerationController;

use App\Http\Middleware\EnsureRole;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| LOGIN & REGISTER
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthController::class, 'showLogin'
    ])->name('login');

    Route::post('/login', [
        AuthController::class, 'login'
    ]);

    Route::get('/register', [
        AuthController::class, 'showRegister'
    ])->name('register');

    Route::post('/register', [
        AuthController::class, 'register'
    ]);
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [
        AuthController::class, 'logout'
    ])->name('logout');
});

/*
|--------------------------------------------------------------------------
| OTP VERIFIKASI EMAIL
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    EnsureRole::class . ':user',
])->group(function () {

    Route::get('/email/verify', [
        EmailOtpController::class, 'show'
    ])->name('verification.notice');

    Route::post('/email/verify', [
        EmailOtpController::class, 'verify'
    ])->name('email.otp.verify');

    Route::post('/email/otp/send', [
        EmailOtpController::class, 'send'
    ])->name('email.otp.send');
});

/*
|--------------------------------------------------------------------------
| KHUSUS USER
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'verified',
    EnsureRole::class . ':user',
])->group(function () {

    /*
    | ONBOARDING & PROFIL
    */

    Route::get('/onboarding', [
        FitnessProfileController::class, 'create'
    ])->name('onboarding');

    Route::post('/onboarding', [
        FitnessProfileController::class, 'store'
    ])->name('onboarding.store');

    Route::get('/dashboard', [
        DashboardController::class, 'index'
    ])->name('dashboard');

    Route::get('/profile/edit', [
        FitnessProfileController::class, 'edit'
    ])->name('profile.edit');

    Route::put('/profile', [
        FitnessProfileController::class, 'update'
    ])->name('profile.update');

    /*
    | WORKOUT SCHEDULE
    */

    Route::get('/workout/schedule', [
        WorkoutScheduleController::class, 'index'
    ])->name('workout.schedule');

    Route::put('/workout/schedule', [
        WorkoutScheduleController::class, 'update'
    ])->name('workout.schedule.update');

    /*
    | WORKOUT SESSION
    */

    Route::post('/workout/sessions', [
        WorkoutSessionController::class, 'store'
    ])->name('workout.sessions.store');

    Route::get('/workout/sessions/{session}', [
        WorkoutSessionController::class, 'show'
    ])->name('workout.sessions.show');

    Route::patch('/workout/sessions/{session}/start', [
        WorkoutSessionController::class, 'startSession'
    ])->name('workout.sessions.start');

    Route::patch('/workout/sessions/{session}/pause', [
        WorkoutSessionController::class, 'pauseSession'
    ])->name('workout.sessions.pause');

    Route::patch('/workout/sessions/{session}/resume', [
        WorkoutSessionController::class, 'resumeSession'
    ])->name('workout.sessions.resume');

    Route::patch('/workout/sessions/{session}/finish', [
        WorkoutSessionController::class, 'finishSession'
    ])->name('workout.sessions.finish');

    Route::patch('/workout/sessions/{session}/reorder', [
        WorkoutSessionController::class, 'reorderExercises'
    ])->name('workout.sessions.reorder');

    /*
    | WORKOUT SETS
    */

    Route::post('/workout/sessions/{session}/sets/{set}/start', [
        WorkoutSessionController::class, 'startSet'
    ])->name('workout.sessions.sets.start');

    Route::patch('/workout/sessions/{session}/sets/{set}/finish', [
        WorkoutSessionController::class, 'finishSet'
    ])->name('workout.sessions.sets.finish');

    Route::patch('/workout/sessions/{session}/sets/{set}/result', [
        WorkoutSessionController::class, 'saveSetResult'
    ])->name('workout.sessions.sets.result');

    /*
    | WORKOUT HISTORY
    */

    Route::get('/workout/history', [
        WorkoutHistoryController::class, 'index'
    ])->name('workout.history.index');

    Route::get('/workout/history/{session}', [
        WorkoutHistoryController::class, 'show'
    ])->name('workout.history.show');

    /*
    | WORKOUT PROGRESS
    */

    Route::get('/workout/progress', [
        WorkoutProgressController::class, 'index'
    ])->name('workout.progress.index');

    /*
    | NUTRITION
    */

    Route::get('/nutrition', [
        NutritionController::class, 'index'
    ])->name('nutrition.index');

    /*
    | FOOD TRACKING
    */

    Route::get('/nutrition/food-logs/create', [
        FoodLogController::class, 'create'
    ])->name('nutrition.food-logs.create');

    Route::post('/nutrition/food-logs', [
        FoodLogController::class, 'store'
    ])->name('nutrition.food-logs.store');

    /*
    | FOOD MANUAL
    */

    Route::get('/nutrition/food-logs/manual', [
        FoodLogController::class, 'createManual'
    ])->name('nutrition.food-logs.manual.create');

    Route::post('/nutrition/food-logs/manual', [
        FoodLogController::class, 'storeManual'
    ])->name('nutrition.food-logs.manual.store');

    /*
    | HAPUS FOOD LOG USER
    */

    Route::delete('/nutrition/food-logs/{foodLog}', [
        FoodLogController::class, 'destroy'
    ])->name('nutrition.food-logs.destroy');

    /*
    | TAMBAH DARI RIWAYAT
    */

    Route::get('/nutrition/food-logs/{foodLog}/from-history', [
        FoodLogController::class, 'createFromHistory'
    ])->name('nutrition.food-logs.from-history.create');

    Route::post('/nutrition/food-logs/{foodLog}/from-history', [
        FoodLogController::class, 'storeFromHistory'
    ])->name('nutrition.food-logs.from-history.store');

    /*
    | WEIGHT TRACKING
    */

    Route::get('/weight-tracking', [
        WeightTrackingController::class, 'index'
    ])->name('weight-tracking.index');

    Route::post('/weight-tracking', [
        WeightTrackingController::class, 'store'
    ])->name('weight-tracking.store');

    Route::delete('/weight-tracking/{weightLog}', [
        WeightTrackingController::class, 'destroy'
    ])->name('weight-tracking.destroy');

    /*
    | EXERCISE CATALOG
    */

    Route::get('/exercises', [
        ExerciseCatalogController::class, 'index'
    ])->name('exercises.index');

    /*
    | FORUM USER
    */

    Route::get('/forum', [
        ForumPostController::class, 'index'
    ])->name('forum.index');

    Route::get('/forum/{post}', [
        ForumPostController::class, 'show'
    ])->whereNumber('post')->name('forum.show');

    Route::post('/forum', [
        ForumPostController::class, 'store'
    ])->name('forum.store');

    Route::delete('/forum/{post}', [
        ForumPostController::class, 'destroy'
    ])->whereNumber('post')->name('forum.destroy');

    Route::post('/forum/{post}/comments', [
        ForumCommentController::class, 'store'
    ])->whereNumber('post')->name('forum.comments.store');

    Route::delete('/forum/comments/{comment}', [
        ForumCommentController::class, 'destroy'
    ])->whereNumber('comment')->name('forum.comments.destroy');

    Route::post('/forum/{post}/like', [
        ForumLikeController::class, 'toggle'
    ])->whereNumber('post')->name('forum.likes.toggle');

    Route::post('/forum/comments/{comment}/report', [
        ForumCommentReportController::class, 'store'
    ])->whereNumber('comment')->name('forum.comments.report');

    Route::post('/forum/{post}/report', [
        ForumPostReportController::class, 'store'
    ])->whereNumber('post')->name('forum.posts.report');
});

/*
|--------------------------------------------------------------------------
| ADMIN & SUPER ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    EnsureRole::class . ':admin,super_admin',
])->prefix('admin')->name('admin.')->group(function () {

    /*
    | DASHBOARD ADMIN
    */

    Route::get('/dashboard', [
        AdminDashboardController::class, 'index'
    ])->name('dashboard');

    /*
    | EXERCISE MANAGEMENT
    */

    Route::get('/exercises', [
        ExerciseController::class, 'index'
    ])->name('exercises.index');

    Route::get('/exercises/create', [
        ExerciseController::class, 'create'
    ])->name('exercises.create');

    Route::post('/exercises', [
        ExerciseController::class, 'store'
    ])->name('exercises.store');

    Route::get('/exercises/{exercise}/edit', [
        ExerciseController::class, 'edit'
    ])->name('exercises.edit');

    Route::put('/exercises/{exercise}', [
        ExerciseController::class, 'update'
    ])->name('exercises.update');

    Route::patch('/exercises/{exercise}/archive', [
        ExerciseController::class, 'archive'
    ])->name('exercises.archive');

    Route::patch('/exercises/{exercise}/restore', [
        ExerciseController::class, 'restore'
    ])->name('exercises.restore');

    Route::delete('/exercises/{exercise}', [
        ExerciseController::class, 'destroy'
    ])->whereNumber('exercise')->name('exercises.destroy');

    /*
    | WORKOUT PROGRAM MANAGEMENT
    */

    Route::get('/workout-programs', [
        WorkoutProgramController::class, 'index'
    ])->name('workout-programs.index');

    Route::get('/workout-programs/create', [
        WorkoutProgramController::class, 'create'
    ])->name('workout-programs.create');

    Route::post('/workout-programs', [
        WorkoutProgramController::class, 'store'
    ])->name('workout-programs.store');

    Route::get('/workout-programs/{workoutProgram}/edit', [
        WorkoutProgramController::class, 'edit'
    ])->name('workout-programs.edit');

    Route::put('/workout-programs/{workoutProgram}', [
        WorkoutProgramController::class, 'update'
    ])->name('workout-programs.update');

    Route::patch('/workout-programs/{workoutProgram}/activate', [
        WorkoutProgramController::class, 'activate'
    ])->name('workout-programs.activate');

    Route::patch('/workout-programs/{workoutProgram}/deactivate', [
        WorkoutProgramController::class, 'deactivate'
    ])->name('workout-programs.deactivate');

    /*
    | FOOD MANAGEMENT
    */

    Route::get('/foods', [
        FoodController::class, 'index'
    ])->name('foods.index');

    Route::get('/foods/create', [
        FoodController::class, 'create'
    ])->name('foods.create');

    Route::post('/foods', [
        FoodController::class, 'store'
    ])->name('foods.store');

    Route::get('/foods/{food}/edit', [
        FoodController::class, 'edit'
    ])->name('foods.edit');

    Route::put('/foods/{food}', [
        FoodController::class, 'update'
    ])->name('foods.update');

    Route::patch('/foods/{food}/publish', [
        FoodController::class, 'publish'
    ])->name('foods.publish');

    Route::patch('/foods/{food}/archive', [
        FoodController::class, 'archive'
    ])->name('foods.archive');

    Route::patch('/foods/{food}/restore', [
        FoodController::class, 'restore'
    ])->name('foods.restore');

    /*
    | HAPUS MAKANAN PERMANEN - BARU
    */

    Route::delete('/foods/{food}', [
        FoodController::class, 'destroy'
    ])->whereNumber('food')->name('foods.destroy');

    /*
    | KELOLA SEMUA KOMENTAR DAN BALASAN
    */

    Route::get('/forum/comments', [
        ForumModerationController::class, 'comments'
    ])->name('forum.comments.index');

    Route::patch('/forum/comments/{comment}/hide', [
        ForumModerationController::class, 'hideComment'
    ])->whereNumber('comment')->name('forum.comments.hide');

    Route::patch('/forum/comments/{comment}/restore', [
        ForumModerationController::class, 'restoreComment'
    ])->whereNumber('comment')->name('forum.comments.restore');

    /*
    | LAPORAN KOMENTAR
    */

    Route::get('/forum/reports', [
        ForumModerationController::class, 'index'
    ])->name('forum.reports.index');

    Route::patch('/forum/reports/{report}/hide', [
        ForumModerationController::class, 'hide'
    ])->whereNumber('report')->name('forum.reports.hide');

    Route::patch('/forum/reports/{report}/reject', [
        ForumModerationController::class, 'reject'
    ])->whereNumber('report')->name('forum.reports.reject');

    /*
    | SEMUA POSTINGAN FORUM
    */

    Route::get('/forum/posts', [
        ForumModerationController::class, 'posts'
    ])->name('forum.posts.index');

    Route::patch('/forum/posts/{post}/hide', [
        ForumModerationController::class, 'hidePost'
    ])->whereNumber('post')->name('forum.posts.hide');

    Route::patch('/forum/posts/{post}/restore', [
        ForumModerationController::class, 'restorePost'
    ])->whereNumber('post')->name('forum.posts.restore');

    /*
    | LAPORAN POSTINGAN FORUM
    */

    Route::get('/forum/post-reports', [
        ForumModerationController::class, 'postReports'
    ])->name('forum.post-reports.index');

    Route::patch('/forum/post-reports/{report}/hide', [
        ForumModerationController::class, 'hideReportedPost'
    ])->whereNumber('report')->name('forum.post-reports.hide');

    Route::patch('/forum/post-reports/{report}/reject', [
        ForumModerationController::class, 'rejectPostReport'
    ])->whereNumber('report')->name('forum.post-reports.reject');
});

/*
|--------------------------------------------------------------------------
| KHUSUS SUPER ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    EnsureRole::class . ':super_admin',
])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/manage-admins', [
        AdminManagementController::class, 'index'
    ])->name('manage-admins');

    Route::patch('/manage-admins/{user}/promote', [
        AdminManagementController::class, 'promote'
    ])->name('manage-admins.promote');

    Route::patch('/manage-admins/{user}/demote', [
        AdminManagementController::class, 'demote'
    ])->name('manage-admins.demote');
});
