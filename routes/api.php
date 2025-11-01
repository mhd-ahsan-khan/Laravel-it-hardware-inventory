<?php
// use App\Http\Controllers\Api\BookController;
// use App\Models\Book;
// use App\Http\Controllers\AuthController;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Route;

// /*
// |--------------------------------------------------------------------------
// | API Routes
// |--------------------------------------------------------------------------
// |
// | Here is where you can register API routes for your application. These
// | routes are loaded by the RouteServiceProvider within a group which
// | is assigned the "api" middleware group. Enjoy building your API!
// |
// */

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
//     Route::resource('books', BookController::class)->except(['create', 'edit']);
// });


// Route::post('/login', [AuthController::class, 'login']);           // returns token



// Route::get('books/{id}', [BookController::class, 'show']);


// <?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']); // public

// Protected API
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $r) => $r->user());

    // Use apiResource (no create/edit) 
    Route::apiResource('books', BookController::class);
});



Route::get('books/{id}', [BookController::class, 'show']);
