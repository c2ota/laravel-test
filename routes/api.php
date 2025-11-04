<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StepMailController;
use App\Http\Controllers\Api\ExistStepMailController;
use App\Http\Controllers\Api\EzineController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

//oute::middleware('auth:sanctum')->get('/user', function (Request $request) {
//    return $request->user();
//});

Route::post('/regist', [StepMailController::class, 'registMail'])->name('api.stepmail.regist');
Route::post('/exregist', [ExistStepMailController::class, 'registMail'])->name('api.stepmail.exregist');

Route::post('/uploadimg', [EzineController::class, 'uploadImg'])->name('api.ezine.uploadimg');
Route::post('/testsend', [EzineController::class, 'testsend'])->name('api.ezine.testsend');
