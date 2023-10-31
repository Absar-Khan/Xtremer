<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\admin\JobController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\configController;
use App\Http\Controllers\admin\FinanceController;
use App\Http\Controllers\admin\PackageController;
use App\Http\Controllers\admin\paymentController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\FeedbackController;
use App\Http\Controllers\admin\questionController;
use App\Http\Controllers\admin\auth\logincontroller;
use App\Http\Controllers\admin\pkgresourceController;
use App\Http\Controllers\admin\UserFeedbackController;
use App\Http\Controllers\admin\FeedbackQuestionController;
use App\Models\Finance;
use App\Models\UserFeedback;

Route::get('admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login'); // Adjust the controller method as needed



// Add more routes as needed


// routes/admin.php

Route::group(['middleware' => ['auth'], 'prefix' => 'admin'], function () {
    Route::get('finance/record', [FinanceController::class, 'record'])->name('finance.record');
    Route::get('finance/profitandloss', [FinanceController::class, 'profitAndLoss'])->name('finance.profit.loss');
    Route::get('finance/balancesheet', [FinanceController::class, 'balanceSheet'])->name('finance.balancesheet');
    Route::get('finance/transactions', [FinanceController::class, 'transactions'])->name('finance.alltransactions');
    Route::get('finance/supplierlist', [FinanceController::class, 'supplierList'])->name('finance.supplierlist');
    Route::get('taxsetting', [FinanceController::class, 'taxList'])->name('tax.list');
    Route::get('tax/create', [FinanceController::class, 'taxCreate'])->name('tax.create');
    Route::get('tax/edit/{id}', [FinanceController::class, 'taxEdit'])->name('tax.edit');
    Route::get('tax/delete/{id}', [FinanceController::class, 'taxdelete'])->name('tax.delete');
    Route::get('nitaxsetting', [FinanceController::class, 'niTaxList'])->name('nitax.list');
    Route::get('nitax/create', [FinanceController::class, 'niTaxCreate'])->name('nitax.create');
    Route::get('nitax/edit/{id}', [FinanceController::class, 'niTaxEdit'])->name('nitax.edit');
    Route::get('nitax/delete/{id}', [FinanceController::class, 'nitaxdelete'])->name('nitax.delete');



    Route::resource('dashboard', AdminController::class)->names('admin.dashboard');
    Route::resource('users', UserController::class)->names('admin.users');
    Route::resource('jobs', JobController::class)->names('admin.jobs');
    Route::resource('category', CategoryController::class)->names('admin.category');
    Route::resource('package', PackageController::class)->names('admin.package'); // Corrected 'pacakge' to 'package'
    Route::resource('finance', FinanceController::class)->names('admin.finance');
    Route::resource('feedback', FeedbackController::class)->names('admin.feedback');
    Route::resource('feedbackQuestion', FeedbackQuestionController::class)->names('admin.feedbackquestion');
    Route::resource('userfeedback', UserFeedbackController::class)->names('admin.userfeedback');
    Route::resource('config', ConfigController::class)->names('admin.config');
    Route::resource('roles', RoleController::class)->names('admin.roles');
    Route::resource('pacakgeResource', pkgresourceController::class)->names('admin.pkgresource');
    Route::resource('question', questionController::class)->names('admin.question');

    Route::post('/category/create', [CategoryController::class, 'categoryCreate'])->name('category.create');
    Route::post('/category/update/{id}', [CategoryController::class, 'categoryUpdate'])->name('categories.update');
    Route::post('/admin/pkgresource/destroy/{id}', [pkgresourceController::class, 'packageDestroy'])->name('admin.pkgresource.destroy');

    Route::get('/viewQuestionindex', [questionController::class, 'index'])->name('viewQuestionindex');
    Route::get('/viewQuestioncreate', [questionController::class, 'create'])->name('viewQuestioncreate');
    Route::get('/payment.History', [paymentController::class, 'index'])->name('payment.History');
    Route::DELETE('/payment.Delete/{id}', [paymentController::class, 'paymentDelete'])->name('payment.Delete');

    Route::get('/feedback.Edit/{id}', [FeedbackController::class, 'FeedbackEdit'])->name('feedback.Edit');
    Route::post('/Feedback.update/{id}', [FeedbackController::class, 'FeedbackUpdate'])->name('Feedback.update');

    Route::DELETE('/feedback/del/{id}', [FeedbackController::class, 'feedbackDel'])->name('feedback.del');

    Route::get('/listSupplier', [FinanceController::class, 'listSupplier'])->name('listSupplier');

    Route::get('disputeFeedback',[UserFeedbackController::class, 'disputeFeedback'])->name('disputefeedback.list');
    Route::get('disputeFeedback/edit/{id}',[UserFeedbackController::class, 'disputeFeedbackEdit'])->name('disputefeedback.edit');

    // Route::get('/users', 'AdminController@users')->name('admin.users');
});