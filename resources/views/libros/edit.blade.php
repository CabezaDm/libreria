<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDITAR</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')

        <h1> EDITAR LIBRO: BLADE {{ $libro->nombre }} </h1>

        <form action=" {{ route('libros.update', $libro) }} " method="POST">
            <!--USO OBLIGATORIO PARA LA ACTUALIZACION-->
            @csrf
            @method('PUT')

            <input type="text" name="nombre" value="{{ $libro-> nombre }}" placeholder="nombre" class="form-control">
            <br>
            <input type="text" name="autor" value="{{ $libro-> autor }}" placeholder="autor" class="form-control">
            <br>
            <input type="text" name="editorial" value="{{ $libro-> editorial }}" placeholder="editorial" class="form-control">
            <br>
            <input type="number" name="precio" value="{{ $libro-> precio }}" placeholder="precio" class="form-control">
            <br>

            <button type="submit" class="btn btn-success">Guardar</button>

        </form>

        <div class="d-flex justify-content-end">
            <a href="{{ route('libros.index') }}" class="btn btn-danger">
                Volver
            </a>
        </div>

    @endsection
</body>
</html>