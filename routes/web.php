<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\TestinomialController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PorfolioController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BulkEmailController;
use App\Http\Controllers\PHPMailerController;
use App\Http\Controllers\TeamController;

Route::get('/clear-cache', [ServiceController::class, 'clearCache']);
$oldRoutes = ['/index.html', '/about-us', '/start'];

foreach ($oldRoutes as $route) {
    Route::get($route, fn() => redirect('/'));
}
Route::any('/package',[FrontController::class,'package'])->name('package');
Route::get('/thankyou', [FrontController::class, 'thankyou'])->name('thankyou');

Route::post('/purchase-package', [FrontController::class, 'purchasePackage'])
    ->name('purchase.package');
Route::any('/buy-package/{id}',[FrontController::class,'buyPackage'])->name('buy.package');
Route::any('/',[FrontController::class,'indexNew']);
Route::any('/new-homepage',[FrontController::class,'indexHome']);
Route::any('/home-new',[FrontController::class,'indexNew']);
Route::get('/new-home',[FrontController::class,'newHome']); // redesign preview — swap into '/' once approved
Route::any('/privacy-policy',[FrontController::class,'privacy_policy']);
Route::get('/portfolio/{id}', [FrontController::class, 'detail'])->name('portfolio.detail');
Route::any('/refund-policy',[FrontController::class,'refund_policy']);
Route::any('/cookies-policy',[FrontController::class,'cookies_policy']);
Route::any('/disclaimer',[FrontController::class,'disclaimer']);
Route::any('/terms',[FrontController::class,'terms']);
Route::any('/home',[FrontController::class,'index']);
Route::any('/contact-us',[FrontController::class,'contact_us']);

Route::any('/admin',[AdminController::class,'login']);
Route::any('/user-login',[FrontController::class,'user_login']);
Route::any('/logout',[AdminController::class,'logout']);
Route::any('/user-logout',[UserController::class,'logout']);

Route::get('/user/quality/logs/filter', [UserController::class, 'filterLogs']);

Route::any('/user/dashboard',[UserController::class,'dashboard'])->name('user.dashboard');

Route::prefix('admin')->middleware(['authcheck'])->group(function () {
    Route::any('/dashboard',[AdminController::class,'dashboard']);  
    Route::any('contact-list', [AdminController::class,'contact_us']);
    Route::any('add-blog',[BlogController::class,'index']);
    Route::any('/update-limit',[AdminController::class,'updateLimit'])->name('update.limit');
    Route::any('/quality-logs',[AdminController::class,'qualityLogs']);
    Route::any('add-blog-categories',[BlogController::class,'add_blog_categories']);
    Route::resource('testinomial-list', TestinomialController::class);
    Route::any('testinomial-list/update/{id}', [TestinomialController::class,'update']);
    Route::any('service-list', [ServiceController::class,'index']);
    Route::any('service-add', [ServiceController::class,'add_service']);
    Route::any('service-edit/{id}', [ServiceController::class,'edit_service']);
    Route::any('portfolio-category-edit/{id}',[PorfolioController::class,'portfolio_category_edit'])->name('portfolio_category.edit');
    Route::any('/portfolio-category/status/{id}', [PorfolioController::class,'portfolio_category_status']);
    Route::any('portfolio-category-list',[PorfolioController::class,'portfolio_category_list'])->name('portfolio_category_list');
    Route::any('/add-service-category',[PorfolioController::class,'add_service_category'])->name('service_category.add');
    Route::any('/update-service-category',[PorfolioController::class,'update_service_category'])->name('service_category.update');
    Route::get('/portfolio-management-list', [PorfolioController::class, 'index'])->name('works.index');
    Route::delete('/works/{id}', [PorfolioController::class, 'destroy'])->name('works.destroy');
    Route::post('/works/status/{id}', [PorfolioController::class, 'toggleStatus'])->name('works.status');
    Route::any('/portfolio-management', [PorfolioController::class,'add_new']);
    Route::any('/works/save', [PorfolioController::class, 'store'])->name('works.store');
    Route::any('/works/{id}/edit', [PorfolioController::class, 'edit'])->name('works.edit');
    Route::any('/works/{id}/update', [PorfolioController::class, 'update'])->name('works.update');
    Route::delete('/works/image/{id}', [PortfolioController::class, 'deleteImage'])->name('works.image.delete');
    Route::any('settings', [ServiceController::class,'setting_index']);
    Route::any('bulk-email', [BulkEmailController::class,'index']);

    Route::post('/send-bulk-email', [PHPMailerController::class, 'sendBulkEmail']);
    Route::any('user-management', [UserController::class,'index']);
    Route::any('team-management', [TeamController::class,'index']);
    Route::get('team-management/list',           [TeamController::class, 'list'])->name('team.list');
    Route::get('team-management/show/{id}',      [TeamController::class, 'show'])->name('team.show');
    Route::post('team-management/save',          [TeamController::class, 'save'])->name('team.save');
    Route::post('team-management/toggle-status', [TeamController::class, 'toggleStatus'])->name('team.toggle');
    Route::post('team-management/delete',        [TeamController::class, 'delete'])->name('team.delete');
});
Route::any('/ckeditor-image-upload',[AdminController::class,'ckeditor_image_upload']);  
Route::any('/{seg}', [FrontController::class,'comming_soon']);