<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\SchoolController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\VideoGalleryController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index']);
Route::get('/school/{city}/{id}/{schname?}', [HomeController::class, 'myhome']);
Route::get('/album/{id}/{sch?}', [HomeController::class, 'gallery_show'])->name('front.album.show');
Route::get('/contact/{id}', [HomeController::class, 'contact']);
Route::post('/contact/submit', [ContactController::class, 'store'])->name('contact.submit');
Route::post('/admin-login-process', [AdminController::class, 'loginAction']);
// Admin routes
Route::prefix('admin')->group(function () {
    Route::any('/login',[AdminController::class,'login']);
    Route::any('/logout',[AdminController::class,'logout']);
    Route::any('/dashboard',[AdminController::class,'dashboard'])->name('admin.dashboard');
    Route::get('/enquiries', [EnquiryController::class, 'index'])->name('admin.enquiries.index');

    // ── Courses ──────────────────────────────────────────────────
    Route::get   ('courses',                         [CourseController::class, 'index'])->name('admin.courses.index');
    Route::get   ('courses/create',                  [CourseController::class, 'create'])->name('admin.courses.create');
    Route::post  ('courses',                         [CourseController::class, 'store'])->name('admin.courses.store');
    Route::put   ('courses/{course}',                [CourseController::class, 'update'])->name('admin.courses.update');
    Route::get   ('courses/{id}/edit-data',          [CourseController::class, 'editData'])->name('admin.courses.editData');
    Route::any   ('courses/{id}/toggle',             [CourseController::class, 'toggleStatus'])->name('admin.courses.toggle');

    // ── Schools ───────────────────────────────────────────────────
    // IMPORTANT: 'schools/create' must come BEFORE 'schools/{school}' routes
    // to prevent Laravel matching "create" as a {school} wildcard.
    Route::get   ('schools',                         [SchoolController::class, 'index'])->name('admin.schools.index');
    Route::get   ('schools/create',                  [SchoolController::class, 'create'])->name('admin.schools.create');
    Route::post  ('schools',                         [SchoolController::class, 'store'])->name('admin.schools.store');
    Route::get   ('schools/{school}/edit-data',      [SchoolController::class, 'editData'])->name('admin.schools.editData');
    Route::put   ('schools/{school}',                [SchoolController::class, 'update'])->name('admin.schools.update');
    Route::post  ('schools/{school}/toggle',         [SchoolController::class, 'toggle'])->name('admin.schools.toggle');

    Route::get('/manage-categories', [CategoryController::class, 'index'])->name('admin.category.index');
    Route::post('/category/store', [CategoryController::class, 'store'])->name('admin.category.store');
    Route::any('/category/delete/{id}', [CategoryController::class, 'destroy'])->name('admin.category.delete');
    Route::put('/category/update/{id}', [CategoryController::class, 'update'])->name('admin.category.update');

    Route::get('/subcategory', [CategoryController::class, 'subIndex'])->name('admin.manage');
    Route::post('/subcategory/store', [CategoryController::class, 'storeSubCategory'])->name('admin.subcategory.store');
    Route::put('/subcategory/update/{id}', [CategoryController::class, 'updateSubCategory'])->name('admin.subcategory.update');
    Route::delete('/subcategory/delete/{id}', [CategoryController::class, 'destroySubCategory'])->name('admin.subcategory.delete');
    Route::get('/get-subcategories-filtered', [CategoryController::class, 'getFilteredSubCategories'])->name('subcategory.getFiltered');
    Route::post('/subcategory/delete-resource/{id}/{type}', [CategoryController::class, 'deleteResource'])->name('subcategory.deleteResource');

    Route::get('/menu-builder', [MenuController::class, 'index'])->name('admin.menu.index');
    Route::post('/menu-builder/save', [MenuController::class, 'saveMenu'])->name('admin.menu.save');
    Route::get('/get-school-menu', [MenuController::class, 'getSchoolMenu'])->name('admin.getSchoolMenu');
    Route::get('/get-categories-by-school/{school_id}', [MenuController::class, 'getCategoriesBySchool']);

    // Album Core CRUD Routes
    Route::get('/album', [AlbumController::class, 'index'])->name('admin.album.index');
    Route::post('/album/store', [AlbumController::class, 'store'])->name('admin.album.store');
    Route::put('/album/update/{id}', [AlbumController::class, 'update'])->name('admin.album.update');
    Route::delete('/album/delete/{id}', [AlbumController::class, 'destroy'])->name('admin.album.delete');

    // Bulk Photo Upload & Single Asset Delete Routes
    Route::post('/photos/upload', [AlbumController::class, 'uploadPhotos'])->name('admin.album.photos.upload');
    Route::get('/album/photos', [AlbumController::class, 'getPhotosByAlbum'])->name('admin.album.photos.fetch');
    Route::delete('/photos/delete/{id}', [AlbumController::class, 'deletePhoto'])->name('admin.album.photos.delete');

    Route::get('/banners', [AlbumController::class, 'banner_index'])->name('admin.banner.index');
    Route::post('/banners/store', [AlbumController::class, 'banner_store'])->name('admin.banner.store');
    Route::post('/banners/toggle/{id}', [AlbumController::class, 'banner_toggleStatus'])->name('admin.banner.toggle');
    Route::delete('/banners/delete/{id}', [AlbumController::class, 'banner_destroy'])->name('admin.banner.delete');

    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('admin.announcement.index');
    Route::post('/announcements/store', [AnnouncementController::class, 'store'])->name('admin.announcement.store');
    Route::put('/announcement/update/{id}', [AnnouncementController::class, 'update'])->name('admin.announcement.update');
    Route::delete('/announcement/delete/{id}', [AnnouncementController::class, 'delete'])->name('admin.announcement.delete');

    Route::get('/video-gallery', [VideoGalleryController::class, 'index'])->name('admin.video.index');
    Route::post('/video-gallery/store', [VideoGalleryController::class, 'store'])->name('admin.video.store');
    Route::put('/video-gallery/update/{id}', [VideoGalleryController::class, 'update'])->name('admin.video.update');
    Route::delete('/video-gallery/delete/{id}', [VideoGalleryController::class, 'destroy'])->name('admin.video.delete');
});

// Public routes
Route::get('/courses',        [CourseController::class, 'publicIndex'])->name('courses.index');
Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');

Route::get('/school', [HomeController::class, 'school'])->name('schools.index');

Route::get('/school/{slug}', [HomeController::class, 'schoolShow'])->name('school.show');
Route::get('/coaching', function () {

    return view('coaching');
});

Route::post('/submit-enquiry', [EnquiryController::class, 'store'])->name('enquiry.store');
// Submenu ka content dikhane ke liye dynamic route
Route::get('/submenu/{id}/{sch?}', [HomeController::class, 'showSubmenu'])->name('front.submenu.show');

Route::get('/clear-route-cache', function() {
    \Artisan::call('route:clear');
    \Artisan::call('config:clear');
    \Artisan::call('cache:clear');
    \Artisan::call('view:clear');

    return "🔥 Saara Cache aur Routes Ekdum Clear Ho Gaye Hain, Bhai!";
});
