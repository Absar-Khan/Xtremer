<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\admin\JobController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\configController;
use App\Http\Controllers\admin\FinanceController;
use App\Http\Controllers\admin\PackageController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\FeedbackController;
use App\Http\Controllers\admin\auth\logincontroller;
use App\Http\Controllers\admin\pkgresourceController;
use App\Http\Controllers\admin\questionController;

Route::get('admin/login', [LoginController::class,'showLoginForm'])->name('admin.login'); // Adjust the controller method as needed



// Add more routes as needed


// routes/admin.php

Route::group(['middleware' => ['auth'], 'prefix' => 'admin'], function () {
    Route::resource('dashboard', AdminController::class)->names('admin.dashboard');
    Route::resource('users', UserController::class)->names('admin.users');
    Route::resource('jobs', JobController::class)->names('admin.jobs');
    Route::resource('category', CategoryController::class)->names('admin.category');
    Route::resource('package', PackageController::class)->names('admin.package'); // Corrected 'pacakge' to 'package'
    Route::resource('finance', FinanceController::class)->names('admin.finance');
    Route::resource('feedback', FeedbackController::class)->names('admin.feedback');
    Route::resource('config', ConfigController::class)->names('admin.config');
    Route::resource('roles', RoleController::class)->names('admin.roles');
    Route::resource('pacakgeResource', pkgresourceController::class)->names('admin.pkgresource');
    Route::resource('question', questionController::class)->names('admin.question');
    

    // Route::get('/users', 'AdminController@users')->name('admin.users');
});


