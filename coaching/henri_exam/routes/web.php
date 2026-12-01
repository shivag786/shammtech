<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PDFReadController;
use App\Http\Controllers\WordController;
use App\Http\Controllers\MeetController;

Route::get('/', function () {
     return redirect('https://henryclasses.com/');
});
Route::get('/read',[PDFReadController::class,'read']);

Route::get('/upload-question',[WordController::class,'upload_view']);
Route::get('/upload-question-list',[WordController::class,'upload_ques_list']);

Route::get('/dpt-upload-question',[WordController::class,'dpt_upload_view']);
Route::any('/dpt-upload-question-list',[WordController::class,'dpt_upload_ques_list']);

Route::any('/dpp-create-question',[WordController::class,'ck5pp']);
Route::any('/dpp-edit-question/{id}',[WordController::class,'ck5pp_edit_ques']);

// routes/web.php
Route::post('/upload-word', [WordController::class,'uploadWord'])->name('upload.word');
Route::post('/upload-word-dtp', [WordController::class,'dpt_uploadWord'])->name('upload.worddtp');

Route::get('/scholarship/ajax_getsubject_chapter',[WordController::class,'ajax_getsubject_chapter']);

Route::any('/create-meeting',[MeetController::class,'index']);
Route::any('/register',[MeetController::class,'register']);
Route::any('/create/{mid}',[MeetController::class,'create_meeting']);
Route::any('/join/{id}',[MeetController::class,'join_meeting']);
Route::any('/callout',[MeetController::class,'call_out']);