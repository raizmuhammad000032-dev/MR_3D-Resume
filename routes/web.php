<?php

use Illuminate\Support\Facades\Route;



use App\Http\Controllers\FronTController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WorkController;
use App\Http\Controllers\EducationController;
use Symfony\Component\HttpFoundation\ServerBag;
use Symfony\Component\HttpKernel\Profiler\Profile;

/*
---------------------------------------------------------- 
---------------------Education Route--------------------------
----------------------------------------------------------
*/
Route::get('education/list', [EducationController::class, 'list']);
Route::get('education/create', [EducationController::class, 'create']);
Route::post('education/insert',[EducationController::class, 'insert']);
Route::get('education/status/{id}', [EducationController::class, 'status']);

Route::get('education/edite/{id}', [EducationController::class, 'edite']);
Route::post('education/update/{id}', [EducationController::class, 'update']);
Route::get('education/delete/{id}', [EducationController::class, 'delete']);


/*
---------------------------------------------------------- 
---------------------Work Route--------------------------
----------------------------------------------------------
*/
Route::get('work_experience/list',[WorkController::class, 'list']);
Route::get('work_experience/create',[WorkController::class, 'create']);
// Route::post('work_experience/insert',[WorkController::class, 'insert']);
Route::post('work_experience/insert',[WorkController::class, 'insert']);
Route::get('work_experience/status/{id}', [WorkController::class, 'status']);
Route::get('work_experience/delete/{id}', [WorkController::class, 'delete']);
Route::get('work_experience/edite/{id}', [WorkController::class, 'edite']);
Route::post('work_experience/update/{id}', [WorkController::class, 'update']);
/*
---------------------------------------------------------- 
---------------------Profile Route--------------------------
----------------------------------------------------------
*/
Route::get('profile/list', [ProfileController::class, 'list']);
Route::get('profile/create', [ProfileController::class, 'create']);
Route::get('profile/delete/{id}', [ProfileController::class, 'delete']);
Route::get('profile/edite/{id}', [ProfileController::class, 'edite']);
Route::post('profile/insert', [ProfileController::class, 'insert']);
Route::post('profile/update/{id}', [ProfileController::class, 'update']);
Route::get('profile/status/{id}', [ProfileController::class, 'status']);
/*
---------------------------------------------------------- 
---------------------Admin Route--------------------------
----------------------------------------------------------
*/
Route::get('admin/index', [AdminController::class, 'index']);
Route::get('message/list', [AdminController::class, 'list']);
Route::get('login', [AdminController::class, 'login']);
Route::post('login', [AdminController::class, 'user_login']);
Route::get('logout', [AdminController::class, 'logout']);
Route::get('signin', [AdminController::class, 'signin']);


/*
---------------------------------------------------------- 
---------------------Front Route--------------------------
----------------------------------------------------------
*/

    Route::get('frontend/index', [FronTController::class, 'index']);
    Route::post('insert', [FronTController::class, 'insert']);

