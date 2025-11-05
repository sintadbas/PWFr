<?php

use App\Http\Controllers\CobaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/login', function () {
    return view('login');
});
Route::get('/greeting', function () {
    return ('Hello World');
});
Route::get('/user/{id}', function ($id) {
    return 'User ID : '. $id;
});


Route::post('/login-form', function () {
    return 'Form submitted succesfully!';
});
Route::get('/', [CobaController::class, 'home']);
Route::get('/login', [CobaController::class, 'login']);
Route::get('/about', [CobaController::class, 'about']);
Route::get('/contact', [CobaController::class, 'contact']);



// Route::put('/user/{id}', function ($id) {
//     return 'User {$id} updated succesfully';
// });

// Route::delete('/user/{id}', function ($id) {
//     return 'User {$id} daleted succesfully';
// });
 