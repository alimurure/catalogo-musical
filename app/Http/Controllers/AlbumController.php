<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Genero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AlbumController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SECCIÓN DEL ADMINISTRADOR (CRUD COMPLETO)
    |--------------------------------------------------------------------------
    */

    /**
     * RF-15: Listar los álbumes con su género asociado en el panel administrativo.
     */
    public function index()
    {
        // Usamos 'with' para optimizar la consulta trayendo la relación del género de golpe
        $albumes = Album::with('genero')->get();
        return view('admin.albumes.index', compact('albumes'));
    }

    /**
     * Muestra el formulario para registrar un nuevo álbum.
     */
    public function create()
    {
        $generos = Genero::all(); // Necesario para rellenar el select de géneros (RF-23)
        return view('admin.albumes.create', compact('generos'));
    }

    /**
     * RF-16 y RF-19: Almacena un nuevo álbum e implementa la subida física del archivo de imagen.
     */
    public function store(Request $request)
    {
        // RF-49: Validaciones estrictas de tipos de datos
        $request->validate([
            'titulo' => 'required|string|max:255',
            'artista' => 'required|string|max:255',
            'anio' => 'required|integer|min:1800|max:' . date('Y'),
            'precio' => 'required|numeric|min:0',
            'genero_id' => 'required|exists:generos,id',
            'portada' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // RF-21: Restricción de tipo imagen y peso
        ]);

        $data = $request->all();

        // RF-19 y RESTRICCIÓN: Manejo físico de archivos en el servidor (No Base64)
        if ($request->hasFile('portada')) {
            $file = $request->file('portada');
            // Creamos un nombre único usando la marca de tiempo para evitar duplicados
            $filename = time() . '_' . $file->getClientOriginalName();
            // Lo movemos de forma física a la carpeta pública 'uploads/portadas/'
            $file->move(public_path('uploads/portadas'), $filename);
            $data['portada'] = $filename;
        }

        Album::create($data);

        return redirect()->route('admin.albumes.index')->with('success', 'Álbum musical creado con éxito.');
    }

    /**
     * RF-17: Muestra el formulario de edición con los datos del álbum cargados.
     */
    public function edit($id)
    {
        $album = Album::findOrFail($id);
        $generos = Genero::all();
        return view('admin.albumes.edit', compact('album', 'generos'));
    }

    /**
     * RF-20: Actualiza la información del álbum y reemplaza el archivo físico de imagen si se sube uno nuevo.
     */
    public function update(Request $request, $id)
    {
        $album = Album::findOrFail($id);

        $request->validate([
            'titulo' => 'required|string|max:255',
            'artista' => 'required|string|max:255',
            'anio' => 'required|integer|min:1800|max:' . date('Y'),
            'precio' => 'required|numeric|min:0',
            'genero_id' => 'required|exists:generos,id',
            'portada' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('portada')) {
            // Eliminar la imagen anterior del servidor si es que existía una
            if ($album->portada && File::exists(public_path('uploads/portadas/' . $album->portada))) {
                File::delete(public_path('uploads/portadas/' . $album->portada));
            }

            // Guardar el nuevo archivo
            $file = $request->file('portada');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/portadas'), $filename);
            $data['portada'] = $filename;
        }

        $album->update($data);

        return redirect()->route('admin.albumes.index')->with('success', 'Álbum musical actualizado de forma correcta.');
    }

    /**
     * RF-24: Elimina un álbum de la base de datos y borra su archivo de imagen física del servidor.
     */
    public function destroy($id)
    {
        $album = Album::findOrFail($id);

        // Borramos el archivo del disco para no dejar basura espacial en el servidor
        if ($album->portada && File::exists(public_path('uploads/portadas/' . $album->portada))) {
            File::delete(public_path('uploads/portadas/' . $album->portada));
        }

        $album->delete();

        return redirect()->route('admin.albumes.index')->with('success', 'El álbum musical ha sido eliminado del sistema.');
    }


    /*
    |--------------------------------------------------------------------------
    | SECCIÓN DEL USUARIO REGISTRADO (CATÁLOGO CON FILTROS AVANZADOS)
    |--------------------------------------------------------------------------
    */

    /**
     * RF-25: Listar el catálogo musical disponible para el usuario común con filtros dinámicos.
     */
    public function userIndex(Request $request)
    {
        // Iniciamos la consulta base con la relación cargada
        $query = Album::with('genero');

        // Filtro 1: Buscador por texto (Aplica para Título o Artista)
        if ($request->filled('buscar')) {
            $buscar = $request->input('buscar');
            $query->where(function($q) use ($buscar) {
                $q->where('titulo', 'LIKE', "%{$buscar}%")
                  ->orWhere('artista', 'LIKE', "%{$buscar}%");
            });
        }

        // Filtro 2: Selector por Género Musical específico
        if ($request->filled('genero_id')) {
            $query->where('genero_id', $request->input('genero_id'));
        }

        // Ejecutamos la consulta filtrada
        $albumes = $query->get();
        
        // Obtenemos los géneros para pintar las opciones del buscador select
        $generos = Genero::all();

        return view('user.catalogo', compact('albumes', 'generos'));
    }

    /**
     * RF-26: Mostrar la vista detallada de un álbum específico con opción de compra/carrito.
     */
    public function userShow($id)
    {
        $album = Album::with('genero')->findOrFail($id);
        return view('user.show', compact('album'));
    }
}