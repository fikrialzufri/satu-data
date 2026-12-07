<?php

use App\Http\Controllers\ElementController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JenisDataController;
use App\Http\Controllers\JenisUnitController;
use App\Http\Controllers\LegendaController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\SubElementController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\KategoriInfografikController;
use App\Http\Controllers\InfografikController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\DataDasarController;
use App\Http\Controllers\DatabaseBackupController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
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

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/infografik', [InfografikController::class, 'index'])->name('infografik.index');
Route::get('/infografiks', [InfografikController::class, 'index'])->name('infografik.gallery');
Route::get('/pencarian', [SearchController::class, 'index'])->name('search');
Route::get('/data-dasar/jenis-data', [DataDasarController::class, 'jenisDataIndex'])->name('data-dasar.jenis-data.index');
Route::get('/data-dasar/unit', [DataDasarController::class, 'unitIndex'])->name('data-dasar.unit.index');
Route::get('/data-dasar/jenis-data/{jenis_data}', [DataDasarController::class, 'jenisData'])->name('data-dasar.jenis-data');
Route::get('/data-dasar/group/{group}', [DataDasarController::class, 'group'])->name('data-dasar.group');
Route::get('/data-dasar/unit/{unit}', [DataDasarController::class, 'unit'])->name('data-dasar.unit');
if (app()->environment('production')) {
    URL::forceScheme('https');
}
Auth::routes();

Route::group(['middleware' => 'auth'], function () {


    Route::get('/database/backup', [DatabaseBackupController::class, 'download'])
        ->middleware('role:superadmin')
        ->name('database.backup');

    //ACL -- Access Control List
    Route::resource('user', UserController::class);
    Route::resource('role', RoleController::class);
    Route::resource('task', TaskController::class);

    // Master Data
    Route::resource('satuan', SatuanController::class);

    // Operator
    Route::resource('operator', OperatorController::class);

    // Element

    Route::get('/elementimport', [ElementController::class, 'import'])->name('element.import');
    Route::post('/elementimport', [ElementController::class, 'importpost'])->name('element.import.post');
    Route::get('/elementdownload', [ElementController::class, 'download'])->name('element.download');
    // update nilai
    Route::post('/elementnilai', [SubElementController::class, 'nilai'])->name('elemen.update.nilai');

    Route::post(
            '/sendelmentckan/{id}',
            [ElementController::class, 'sendckan']
        )->name('element.ckan');

    Route::post(
            '/sendelementunitckan/{unit_id}',
            [SubElementController::class, 'sendByUnit']
        )->middleware('permission:create-element')->name('element.ckan.unit');
    Route::post(
            '/sendelementunitckan/init/{unit_id}',
            [SubElementController::class, 'sendByUnitInit']
        )->middleware('permission:create-element')->name('element.ckan.unit.init');
    Route::post(
            '/sendelementunitckan/element/{unit_id}',
            [SubElementController::class, 'sendByUnitElement']
        )->middleware('permission:create-element')->name('element.ckan.unit.element');

        Route::post(
                '/sendunitckan/{unit_id}',
                [SubElementController::class, 'sendCkanByUnit']
            )->middleware('permission:create-element')->name('unit.ckan.sync');

            // import Element
            Route::get('/sub_elementimport', [SubElementController::class, 'import'])->name('sub-element.import');
    Route::post('/sub_elementimport', [SubElementController::class, 'importpost'])->name('sub-element.import.post');

    Route::get('/sub_elementdownload', [SubElementController::class, 'download'])->name('sub-element.download');

    // kirim sub element ke ckan
    Route::post(
            '/sendsubelmentckan/{id}',
            [SubElementController::class, 'sendckan']
        )->name('sub-element.ckan');
    Route::post(
            '/sendsubelmentckan/init/{id}',
            [SubElementController::class, 'sendckanInit']
        )->name('sub-element.ckan.init');
    Route::post(
            '/sendsubelmentckan/subelement/{id}',
            [SubElementController::class, 'sendckanSubElement']
        )->name('sub-element.ckan.subelement');

    Route::resource('jenis_data', JenisDataController::class);
    Route::resource('jenis_unit', JenisUnitController::class);
    Route::resource('group', GroupController::class);

    Route::resource('unit', UnitController::class);
    Route::post('/sendckan/{id}', [UnitController::class, 'sendckan'])->name('unit.ckan');
    Route::post('/sendckan/element/{id}', [UnitController::class, 'sendckanElement'])->name('unit.ckan.element');

    Route::resource('legenda', LegendaController::class);
    Route::resource('banner', BannerController::class);
    Route::resource('gallery', GalleryController::class);
    Route::get('/api/galleries', [GalleryController::class, 'apiIndex'])->name('galleries.api');
    Route::post('/api/galleries/upload', [GalleryController::class, 'apiUpload'])->name('galleries.upload');
    Route::resource('kategori_infografik', KategoriInfografikController::class);
    
    
    // ubah profile
    Route::get('/ubahuser', [UserController::class, 'ubah'])->name('user.ubah');
    Route::post('/simpanuser', [UserController::class, 'simpan'])->name('user.simpan')->middleware('throttle:5,1');
    Route::put('/save-token', [UserController::class, 'token'])->name('user.token');
    Route::get('/user-notification', [UserController::class, 'notification'])->name('user.notification');
});

Route::resource('infografik', InfografikController::class);
// jenis data getDetail
Route::get('/jenisdetail', [JenisDataController::class, 'detail'])->name('jenisdata.detail');

Route::get('/kategorielement', [SubElementController::class, 'kategorielement'])->name('kategorielement');
Route::get('/kelompokelement', [SubElementController::class, 'kelompokelement'])->name('kelompokelement');

Route::get('/element/{id}/metadata', [ElementController::class, 'metadata'])->name('element.metadata');

Route::resource('element', ElementController::class);

Route::resource('sub_element', SubElementController::class);

// detail infografik
Route::get('/infografiks/{slug}', [InfografikController::class, 'detail'])->name('infografik.detail');
Route::get('/sendinfografikckan/{id}', [InfografikController::class, 'sendckan'])
    ->middleware('auth')
    ->name('infografik.ckan');
