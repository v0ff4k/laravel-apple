<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AppleController;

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
    return view('welcome');
});


Route::prefix('admin')
    ->name('admin.')
    ->group(
        function () {
            Route::get('/apple', [AppleController::class, 'index'])
                ->name('apple.index');
            Route::post('/apple/generate', [AppleController::class, 'generate'])
                ->name('apple.generate');
            Route::post('/apple/{id}/fall', [AppleController::class, 'fall'])
                ->name('apple.fall');
            Route::post('/apple/{id}/eat', [AppleController::class, 'eat'])
                ->name('apple.eat');
        }
    );

