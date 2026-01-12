<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/datasiswa', function (){
    return 'Berikut data data siswa yang ada di kelas RPL 1, 2';
});

Route::get('/student', [App\Http\Controllers\StudentController::class, 'index']);
Route::get('/student/{nama}', [App\Http\Controllers\StudentController::class, 'swow']);