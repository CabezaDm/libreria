<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

class AuthController extends Controller
{
    //Metodo para regresar vistas de registro
    public function registerForm() {
        return view('auth.register');
    }

    //Metodo para registrar los usuarios
    public function register(Request $request) {
        $request -> validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        //Guardar informacion en la base de datos
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'is_admin' => $request->has('is_admin'),
        ]);

        //Inicio de sesion automaticos
        Auth::login($user);

        return redirect()->route('libros.index');
    }

    //Aqui devuelve la vista
    public function loginForm() {
        return view('auth.login');
    }

    //Metodo para iniciar sesion
    public function login(Request $request) {
        //Validar datos en el formulario
        $data = $request -> validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        //Intentar realizar el inicio de sesion con la informacion del formulario
        if(Auth::attempt($data)) {
            $request -> session() -> regenerate();
            
            //Ruta para enviar al usuario cuando se inicie sesion
            return redirect()->route('libros.index');
        } 

        return back()->withErrors([
            'email' => 'Datos incorrectos',

        ]);
    }

    //Metodo para cerrar sesion
    public function logout(Request $request) {

        //Cerrar sesion
        Auth::logout();

        //Cerrar las credenciales del usuario
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/acceso');
    }

    //Metodo para devolver la vista del administrador
    public function adminDashboard() {
        return view('admin.dashboard');
    }

    //
}
