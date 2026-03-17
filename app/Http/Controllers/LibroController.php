<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

//Usar el modelo Libro
use App\Models\Libro;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Obtener todos los registros de libros
        $libros = Libro::all();
        //Se manda la informacion a la vista vindex
        return view('libros.index', compact('libros'));
    }           

    /**
     * Retornar la vista del formulario
     */
    public function create()
    {
        //
        return view('libros.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Esquema para enviar a la BD
        Libro::create([
            // <NombreFormulario> => $request-><NombreBD> >
            'nombre' => $request->nombre,
            'autor' => $request->autor,
            'editorial' => $request->editorial,
            'precio' => $request->precio
        ]);
        //Redireccion a una ruta especifica
        return redirect()->route('libros.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Consultar informacion
     */
    public function edit(Libro $libro)
    {
        //Retornar vista con los datos del libro
        return view('libros.edit', compact('libro'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Libro $libro)
    {
        //Realizar validaciones de los campos del formulario
        $request->validate([
        'nombre' => 'required',
        'autor' => 'required',
        'editorial' => 'required',
        'precio' => 'required'
        
        ]);

        //Realizar la actualizacion en la base de datos
        $libro->update($request->all());

        return redirect()->route('libros.index')
        ->with('success', 'Actualizacion con exito');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Libro $libro)
    {
        //Eliminacion del registro
        $libro -> delete();

        //Redireccionar al usuario
        return redirect()->route('libros.index')
        ->with('success', 'Libro eliminado');
    }
}
