<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MeetController;
use Illuminate\Support\Facades\Artisan;
// Route::get('/', function () {
//     return view('video-meet');
// });

Route::get('/clear-cache', function () {
   Artisan::call('cache:clear');
   Artisan::call('route:clear');

   return "Cache cleared successfully";
});

Route::any('/',[MeetController::class,'index']);
Route::any('/admin/login',[MeetController::class,'login']);
Route::any('/admin',[MeetController::class,'login']);
Route::any('/logout',[MeetController::class,'logout']);
Route::any('/register',[MeetController::class,'register']);
Route::any('/create/{mid}',[MeetController::class,'create_meeting']);
Route::any('/join/{id}',[MeetController::class,'join_meeting']);
Route::any('callout',[MeetController::class,'call_out']);

Route::middleware(['authcheck'])->group(function () {
 Route::any('/meeting-list',[MeetController::class,'meeting_list']);  
 Route::any('/batch-meeting-create',[MeetController::class,'batch_meeting_create']);  
    
});

