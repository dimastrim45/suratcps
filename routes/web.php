<?php

use App\Models\Surat;
use App\Models\Divisi;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\DivisiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\JenisSuratController;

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

// for staff user
Route::get('/', function () {
    return view('login');
})->middleware('guest');

Route::get('/view', [SuratController::class, 'index'])->middleware('auth');

Route::get('/queue', [SuratController::class, 'queue'])->middleware('auth');

Route::get('/add', [SuratController::class, 'create'])->middleware('auth');

Route::get('/edit/{surat:slug}', [SuratController::class, 'edit'])->middleware('auth');

Route::get('/detail/{surat:slug}', [SuratController::class, 'show'])->middleware('auth');


//for Admin
Route::get('/view-admin-user', [UserController::class, 'index'])->middleware('auth');
Route::get('/view-admin-user/edit/{user:username}', [UserController::class, 'edit'])->middleware('auth');
Route::put('/view-admin-user/edit/{user:username}', [UserController::class, 'update'])->middleware('auth');
Route::get('/add-admin-user', [UserController::class, 'create'])->middleware('auth');

Route::get('/view-admin-jenissurat', [JenisSuratController::class, 'index'])->middleware('auth');
Route::get('/view-admin-jenissurat/detail/{jenisSurat:jenis}', [JenisSuratController::class, 'edit'])->middleware('auth');
Route::put('/view-admin-jenissurat/detail/{jenisSurat:jenis}', [JenisSuratController::class, 'update'])->middleware('auth');

Route::get('/add-admin-jenissurat', [JenisSuratController::class, 'create'])->middleware('auth');
Route::post('/add-admin-jenissurat', [JenisSuratController::class, 'store'])->middleware('auth');


// for mgr user
Route::get('/view-mgr', [SuratController::class, 'indexmgr'])->middleware('auth');

Route::get('/queue-mgr',[SuratController::class, 'queuemgr'])->middleware('auth');

Route::get('/detail-mgr/{surat:slug}', [SuratController::class, 'showmgr'])->middleware('auth');


// for mgmt user
Route::get('/view-mgmt', [SuratController::class, 'indexmgmt'])->middleware('auth');

Route::get('/queue-mgmt', [SuratController::class, 'queuemgmt'])->middleware('auth');

Route::get('/detail-mgmt/{surat:slug}', [SuratController::class, 'showmgmt'])->middleware('auth');



// user management
Route::get('/register', function () {
    return view('admin.user-add', [
        "title" => 'register',
        "divisis" => Divisi::all()
    ]);
});

Route::post('/register', [UserController::class, 'store'])->middleware('auth');

Route::post('/login', [LoginController::class, 'authenticate']);

Route::post('/logout', [LoginController::class, 'logout']);


// surat management
Route::post('/add', [SuratController::class, 'store'])->middleware('auth');

Route::put('/edit/{surat:slug}', [SuratController::class, 'update'])->middleware('auth');
Route::put('/approval/{surat:slug}', [SuratController::class, 'approval'])->middleware('auth');

Route::get('/linkstorage', function () {
    Artisan::call('storage:link');
});