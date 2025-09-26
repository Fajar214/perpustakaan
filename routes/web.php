<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::middleware(['auth', 'superadmin'])->group(function () {

    //anggota
    Route::get('/formanggota',              [App\Http\Controllers\SuperadminController::class, 'indexanggota']);
    Route::get('/formanggota/tambah',       [App\Http\Controllers\SuperadminController::class, 'indexanggotatambah']);
    Route::post('/formanggota/submit',      [App\Http\Controllers\SuperadminController::class, 'indexanggotasubmit']);
    Route::get('/formanggota/edit/{id}',    [App\Http\Controllers\SuperadminController::class, 'indexanggotaedit']);
    Route::post('/formanggota/update',      [App\Http\Controllers\SuperadminController::class, 'indexanggotaupdate']);
    Route::get('/formanggota/delete/{id}',  [App\Http\Controllers\SuperadminController::class, 'indexanggotadelete']);
    
    //buku
    Route::get('/databuku',                 [App\Http\Controllers\SuperadminController::class, 'databuku']);
    Route::get('/databuku/tambah',          [App\Http\Controllers\SuperadminController::class, 'databukutambah']);
    Route::post('/databuku/submit',         [App\Http\Controllers\SuperadminController::class, 'databukusubmit']);
    Route::get('/databuku/edit{id}',        [App\Http\Controllers\SuperadminController::class, 'databukuedit']);
    Route::post('/databuku/update',         [App\Http\Controllers\SuperadminController::class, 'databukuupdate']);
    Route::get('/databuku/delete{id}',      [App\Http\Controllers\SuperadminController::class, 'databukudelete']);
    
    //data petugas
    Route::get('/datapetugas',              [App\Http\Controllers\SuperadminController::class, 'datapetugas']);
    Route::get('/datapetugas/tambah',       [App\Http\Controllers\SuperadminController::class, 'datapetugastambah']);
    Route::post('/datapetugas/submit',      [App\Http\Controllers\SuperadminController::class, 'datapetugassubmit']);
    Route::get('/datapetugas/edit{id}',     [App\Http\Controllers\SuperadminController::class, 'datapetugasedit']);
    Route::post('/datapetugas/update',      [App\Http\Controllers\SuperadminController::class, 'datapetugasupdate']);
    Route::get('/datapetugas/delete{id}',   [App\Http\Controllers\SuperadminController::class, 'datapetugasdelete']);
    
    //data pinjam
    Route::get('/datapinjam',               [App\Http\Controllers\SuperadminController::class, 'datapinjam']);
    Route::get('/datapinjam/tambah',        [App\Http\Controllers\SuperadminController::class, 'datapinjamtambah']);
    Route::post('/datapinjam/submit',       [App\Http\Controllers\SuperadminController::class, 'datapinjamsubmit']);
    Route::get('/datapinjam/edit{id}',      [App\Http\Controllers\SuperadminController::class, 'datapinjamedit']);
    Route::post('/datapinjam/update',       [App\Http\Controllers\SuperadminController::class, 'datapinjamupdate']);
    Route::get('/datapinjam/delete{id}',    [App\Http\Controllers\SuperadminController::class, 'datapinjamdelete']);
    
    //data pengembalian
    Route::get('/datapengembalian',               [App\Http\Controllers\SuperadminController::class, 'datapengembalian']);
    Route::get('/datapengembalian/tambah',        [App\Http\Controllers\SuperadminController::class, 'datapengembaliantambah']);
    Route::post('/datapengembalian/submit',       [App\Http\Controllers\SuperadminController::class, 'datapengembaliansubmit']);
    Route::get('/datapengembalian/edit{id}',      [App\Http\Controllers\SuperadminController::class, 'datapengembalianedit']);
    Route::post('/datapengembalian/update',       [App\Http\Controllers\SuperadminController::class, 'datapengembalianupdate']);
    Route::get('/datapengembalian/delete{id}',    [App\Http\Controllers\SuperadminController::class, 'datapengembaliandelete']);
    
    //foto petugas
    // Route::get('/formpetugas',              [App\Http\Controllers\SuperadminController::class, 'indexpetugas']);
    // Route::get('/formpetugas/tambah',       [App\Http\Controllers\SuperadminController::class, 'indexpetugastambah']);
    // Route::get('/formpetugas/submit',       [App\Http\Controllers\SuperadminController::class, 'indexpetugassubmit']);
    // Route::get('/formpetugas/edit{id}',     [App\Http\Controllers\SuperadminController::class, 'indexpetugasedit']);
    // Route::get('/formpetugas/update',       [App\Http\Controllers\SuperadminController::class, 'indexpetugasupdate']);
    // Route::get('/formpetugas/delete{id}',   [App\Http\Controllers\SuperadminController::class, 'indexpetugasdelete']);
    
});
Route::middleware(['auth', 'petugas'])->group(function () {
    //dataanggota (petugas)
    Route::get('/formanggota',              [App\Http\Controllers\PetugasController::class, 'indexanggota']);
    Route::get('/formanggota/tambah',       [App\Http\Controllers\PetugasController::class, 'indexanggotatambah']);
    Route::post('/formanggota/submit',      [App\Http\Controllers\PetugasController::class, 'indexanggotasubmit']);
    Route::get('/formanggota/edit/{id}',    [App\Http\Controllers\PetugasController::class, 'indexanggotaedit']);
    Route::post('/formanggota/update',      [App\Http\Controllers\PetugasController::class, 'indexanggotaupdate']);
    Route::get('/formanggota/delete/{id}',  [App\Http\Controllers\PetugasController::class, 'indexanggotadelete']);

    //data pinjam(petugas)
    Route::get('/datapinjam',               [App\Http\Controllers\PetugasController::class, 'datapinjam']);
    Route::get('/datapinjam/tambah',        [App\Http\Controllers\PetugasController::class, 'datapinjamtambah']);
    Route::post('/datapinjam/submit',       [App\Http\Controllers\PetugasController::class, 'datapinjamsubmit']);
    Route::get('/datapinjam/edit/{id}',    [App\Http\Controllers\PetugasController::class, 'datapinjamedit']);
    Route::post('/datapinjam/update',       [App\Http\Controllers\PetugasController::class, 'datapinjamupdate']);
    Route::get('/datapinjam/delete/{id}',    [App\Http\Controllers\PetugasController::class, 'datapinjamdelete']);

    //data pengembalian(petugas)
    Route::get('/datapengembalian',             [App\Http\Controllers\PetugasController::class, 'datapengembalian']);
    Route::get('/datapengembalian/tambah',      [App\Http\Controllers\PetugasController::class, 'datapengembaliantambah']);
    Route::post('/datapengembalian/submit',     [App\Http\Controllers\PetugasController::class, 'datapengembaliansubmit']);
    Route::get('/datapengembalian/edit{id}',    [App\Http\Controllers\PetugasController::class, 'datapengembalianedit']);
    Route::post('/datapengembalian/update',     [App\Http\Controllers\PetugasController::class, 'datapengembalianupdate']);
    Route::get('/datapengembalian/delete{id}',  [App\Http\Controllers\PetugasController::class, 'datapengembaliandelete']);
});

Route::middleware(['auth', 'auth.anggota'])->group(function () {
});

//sensor

Route::get('/sensor/{nilairfid}/{nilairfiddua}', [App\Http\Controllers\SuperadminController::class, 'sensor']);
Route::get('/kartu', [App\Http\Controllers\SuperadminController::class, 'getkartu']);
Route::get('/anggota', [App\Http\Controllers\SuperadminController::class, 'getanggota']);

