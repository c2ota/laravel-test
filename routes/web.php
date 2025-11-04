<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StepMailUnsubscribeController;
use App\Http\Controllers\Admin\AdminStepMailSummaryController;
use App\Http\Controllers\Admin\AdminStepMailExistSummaryController;
use App\Http\Controllers\Admin\AdminStepMailTemplateController;
use App\Http\Controllers\Admin\AdminStepMailExistTemplateController;
use App\Http\Controllers\Admin\AdminMailContentController;
use App\Http\Controllers\Admin\AdminEzineTemplateController;
use App\Http\Controllers\EzineController;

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

//Route::get('/', function () {
//    return view('welcome');
//});


Route::get('/us/{id}', [StepMailUnsubscribeController::class, 'edit'])->name('unsubscribe.edit');
Route::delete('/us/{id}', [StepMailUnsubscribeController::class, 'delete'])->name('unsubscribe.delete');
Route::get('/us/error', [StepMailUnsubscribeController::class, 'error'])->name('unsubscribe.error');
Route::get('/t/{id}/{t}', [StepMailUnsubscribeController::class, 'track'])->name('unsubscribe.track');

Route::get('/e/{id}/{t}', [EzineController::class, 'track'])->name('ezine.track');
Route::get('/ec/{id}/{m}/{l}', [EzineController::class, 'click'])->name('ezine.click');


Route::get('/', function () { return view('welcome'); });

Route::group(['prefix' => '/admin/', 'middleware' => ['basicauth','iprestrict']], function(){
//Route::prefix('admin')->namespace('Admin')->group(['middleware' => ['basicauth','iprestrict']], function(){
	Route::get('/summary', [AdminStepMailSummaryController::class, 'index'])->name('admin.summary.index');
	Route::post('/summary', [AdminStepMailSummaryController::class, 'search'])->name('admin.summary.search');

	Route::get('/summaryexist', [AdminStepMailExistSummaryController::class, 'index'])->name('admin.summaryexist.index');
	Route::post('/summaryexist', [AdminStepMailExistSummaryController::class, 'search'])->name('admin.summaryexist.search');

	Route::get('/summarycacheclear', [AdminStepMailSummaryController::class, 'clearCache'])->name('admin.summary.clearCache');

/*
	Route::get('/template/', function (AdminStepMailTemplateService $service) {
	    die(get_class($service));
	});
*/

	Route::get('/template/create', [AdminStepMailTemplateController::class, 'create'])->name('admin.template.create');
	Route::post('/template/store', [AdminStepMailTemplateController::class, 'store'])->name('admin.template.store');

	Route::get('/templateexist/create', [AdminStepMailExistTemplateController::class, 'create'])->name('admin.templateexist.create');
	Route::post('/templateexist/store', [AdminStepMailExistTemplateController::class, 'store'])->name('admin.templateexist.store');

	Route::get('/mailcontent', [AdminMailContentController::class, 'index'])->name('admin.mailcontent.index');
	Route::get('/mailcontent/create', [AdminMailContentController::class, 'create'])->name('admin.mailcontent.create');
	Route::post('/mailcontent/store', [AdminMailContentController::class, 'store'])->name('admin.mailcontent.store');

	Route::get('/ezine/index', [AdminEzineTemplateController::class, 'index'])->name('admin.ezine.index');
	Route::get('/ezine/create', [AdminEzineTemplateController::class, 'create'])->name('admin.ezine.create');
	Route::post('/ezine/store', [AdminEzineTemplateController::class, 'store'])->name('admin.ezine.store');
	Route::get('/ezine/edit/{id}', [AdminEzineTemplateController::class, 'edit'])->name('admin.ezine.edit');
	Route::post('/ezine/update', [AdminEzineTemplateController::class, 'update'])->name('admin.ezine.update');


});
