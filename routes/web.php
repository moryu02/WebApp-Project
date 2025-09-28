<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\bookcontroller;
use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\ArtworkController;
use App\Http\Controllers\AuthController;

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

//แสดงหน้า login
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// แสดงหน้า register
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// dashboard (หลัง login สำเร็จ)
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');


Route::get('/about', function () {
    return view('about');
});

Route::get('/books', [bookController::class, "index"]);




Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

     //Route::get('/exhibition', [ExhibitionController::class, 'index']);

    Route::get('/artworks', [ArtworkController::class, "index"])->name('artworks');

    Route::post('/artworks/insert', [ArtworkController::class, 'insert'])->name('artworks.insert');


Route::get('/artworks/{id}/edit', [ArtworkController::class, 'edit'])->name('artworks.edit');


Route::post('/artworks/{id}', [ArtworkController::class, 'update'])->name('artworks.update');

Route::get('/artworks/{id}/delete', [ArtworkController::class, 'delete'])->name('artworks.delete');



});

//Route::get('/exhibition', [ExhibitionController::class, 'index'])
    //->middleware(['auth']);




