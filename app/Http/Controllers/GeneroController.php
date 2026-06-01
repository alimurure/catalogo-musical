<?php

namespace App\Http\Controllers;

use App\Models\Genero;
use Illuminate\Http\Request;

class GeneroController extends Controller
{
    /**
     * RF-07: Listar todos los registros de la tabla principal (Géneros) en el panel del administrador.
     */
    public function index()
    {
        $generos = Genero::all();
        return view('admin.generos.index', compact('generos'));
    }

    /**
     * Muestra el formulario para crear un nuevo género.
     */
    public function create()
    {
        return view('admin.generos.create');
    }

    /**
     * RF-08: Almacenar un nuevo registro en la tabla principal con validación de datos (RF-49).
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:generos,nombre',
            'descripcion' => 'required|string',
        ]);

        Genero::create($request->all());

        return redirect()->route('admin.generos.index')->with('success', 'Género musical creado correctamente.');
    }

    /**
     * Muestra el detalle de un género (Opcional, usualmente redirige al index o lista sus álbumes).
     */
    public function show(Genero $genero)
    {
        return view('admin.generos.show', compact('genero'));
    }

    /**
     * RF-09: Muestra el formulario de edición con los datos cargados del registro seleccionado.
     */
    public function edit(Genero $genero)
    {
        return view('admin.generos.edit', compact('genero'));
    }

    /**
     * RF-10: Actualiza el registro seleccionado en la base de datos aplicando validaciones.
     */
    public function update(Request $request, Genero $genero)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:generos,nombre,' . $genero->id,
            'descripcion' => 'required|string',
        ]);

        $genero->update($request->all());

        return redirect()->route('admin.generos.index')->with('success', 'Género musical actualizado correctamente.');
    }

    /**
     * RF-11: Eliminar un registro de la tabla principal. 
     * Nota: Al tener 'cascade' en la migración (RF-23), borrará automáticamente sus álbumes asociados.
     */
    public function destroy(Genero $genero)
    {
        $genero->delete();

        return redirect()->route('admin.generos.index')->with('success', 'Género musical y sus álbumes asociados eliminados con éxito.');
    }
}