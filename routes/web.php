<?php

use Illuminate\Support\Facades\Route;
//Usar la ruta del controlador
use App\Http\Controllers\LibroController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    //Usar los metodos del controlador en la ruta
    Route::resource('libros', LibroController::class);
});


//Ruta para consultar la informacion de un libro
Route::get('libro/{id}/edit', [
    LibroController::class, 'edit'
])->name('libros.edit');

//Ruta para actualizar la información
Route::put('libro/{id}', [
    LibroController::class, 'update'
])->name('libros.update');

//-----------

// Ruta para regresar vista del formulario de registro
Route::get('/register', [
    AuthController::class, 'registerForm'
])->name('register');

//Ruta para registrar usuairos
Route::post('/registro', [
    AuthController::class, 'register'
])->name('registro.store');

//------------

//Ruta para regresar vista de inicio de sesion
Route::get('/acceso', [
    AuthController::class, 'loginForm'
])->name('acceso');

//Ruta para iniciar sesion
Route::post('/acceso',[
    AuthController::class,'login'
])->name('acceso.store');

//Ruta para cerrar sesión
Route::post('/cerrar',[
    AuthController::class, 'logout'
])->name('cerrar');

//
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin-dashboard',[
        AuthController::class, 'adminDashboard'
    ])->name('admin-dashboard');
});

