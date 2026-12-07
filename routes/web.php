<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\AppController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\SurveySCController;
use App\Http\Controllers\Survey2controller;
//----------------------------
use App\Http\Controllers\SurveyITController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\AdminAppController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/report', [DashboardController::class, 'index'])->name('report');

Route::get('/login', [GoogleAuthController::class, 'showLogin'])->name('login');
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);
Route::post('/logout', [GoogleAuthController::class, 'logout'])->name('logout');

Route::middleware('admin')->group(function () {
    Route::get('/admin', [AdminAppController::class, 'index'])->name('admin.apps.index');
    Route::get('/admin/comments', [AdminAppController::class, 'comments'])->name('admin.comments');
    Route::get('/admin/comments/export', [AdminAppController::class, 'exportComments'])->name('admin.comments.export');
    Route::get('/admin/admins', [AdminAppController::class, 'admins'])->name('admin.admins.index');
    Route::get('/admin/apps/create', [AdminAppController::class, 'create'])->name('admin.apps.create');
    Route::post('/admin/apps', [AdminAppController::class, 'store'])->name('admin.apps.store');
    Route::patch('/admin/apps/{application}/status', [AdminAppController::class, 'toggle'])->name('admin.apps.toggle');
    Route::get('/admin/apps/{application}', [AdminAppController::class, 'show'])->name('admin.apps.show');
    Route::get('/admin/apps/{application}/edit', [AdminAppController::class, 'edit'])->name('admin.apps.edit');
    Route::put('/admin/apps/{application}', [AdminAppController::class, 'update'])->name('admin.apps.update');
    Route::delete('/admin/apps/{application}', [AdminAppController::class, 'destroy'])->name('admin.apps.destroy');
    Route::post('/admin/admins', [AdminAppController::class, 'storeAdmin'])->name('admin.admins.store');
    Route::delete('/admin/admins/{admin}', [AdminAppController::class, 'destroyAdmin'])->name('admin.admins.destroy');
});


//-----------------------------------------
Route::resource('surveyits',SurveyITcontroller::class);
// ก่อนใช้งานระบบ
Route::get('/surveyits/{years}/{id_apps}/{username}', [SurveyITcontroller::class, 'show'])->name('serveyits.show2');
//Route::get('/surveyits/{years}/{id_apps}/{username}', [SurveyITcontroller::class, 'show'])->name('serveyits.show_mu');

// หลังใช้งานระบบ
Route::get('/surveyitsb/{years}/{id_apps}/{username}', [SurveyITcontroller::class, 'store'])->name('serveyits.create');

if (app()->environment('production')) {
    URL::forceScheme('https');
}
