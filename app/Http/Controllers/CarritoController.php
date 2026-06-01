<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Album;

class CarritoController extends Controller
{
    /**
     * Muestra la vista del carrito con los productos agregados y el total calculado.
     */
    public function index()
    {
        // Recuperamos el carrito de la sesión, si no existe devolvemos un arreglo vacío
        $carrito = session()->get('carrito', []);
        
        // Calculamos el total acumulado multiplicando precio por cantidad de cada ítem
        $total = 0;
        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        return view('user.carrito', compact('carrito', 'total'));
    }

    /**
     * Agrega un álbum al carrito o incrementa su cantidad si ya existe.
     */
    public function add($id)
    {
        $album = Album::findOrFail($id);
        $carrito = session()->get('carrito', []);

        // Si el álbum ya está en el carrito, incrementamos su cantidad
        if (isset($carrito[$id])) {
            $carrito[$id]['cantidad']++;
        } else {
            // Si es un álbum nuevo en el carrito, estructuramos sus datos iniciales
            $carrito[$id] = [
                "titulo"   => $album->titulo,
                "artista"  => $album->artista,
                "precio"   => $album->precio,
                "portada"  => $album->portada,
                "cantidad" => 1
            ];
        }

        // Guardamos el arreglo actualizado de vuelta en la sesión
        session()->put('carrito', $carrito);

        return redirect()->back()->with('success', '¡Álbum agregado al carrito con éxito!');
    }

    /**
     * NUEVO: Incrementa en 1 la cantidad de un producto desde el carrito.
     */
    public function increment($id)
    {
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            $carrito[$id]['cantidad']++;
            session()->put('carrito', $carrito);
        }

        return redirect()->back();
    }

    /**
     * NUEVO: Disminuye en 1 la cantidad de un producto. Si llega a 0, se remueve.
     */
    public function decrement($id)
    {
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            if ($carrito[$id]['cantidad'] > 1) {
                $carrito[$id]['cantidad']--;
            } else {
                unset($carrito[$id]); // Lo elimina si la cantidad baja de 1
            }
            session()->put('carrito', $carrito);
        }

        return redirect()->back();
    }

    /**
     * Elimina un producto específico del carrito de compras.
     */
    public function remove($id)
    {
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            unset($carrito[$id]);
            session()->put('carrito', $carrito);
        }

        return redirect()->back()->with('success', 'Producto eliminado del carrito.');
    }

    /**
     * Vacía por completo todos los elementos del carrito de compras en la sesión.
     */
    public function clear()
    {
        session()->forget('carrito');

        return redirect()->back()->with('success', 'Se ha vaciado el carrito de compras.');
    }

    /**
     * Procesa la verificación de la compra y genera el recibo formal.
     */
    public function checkout(Request $request)
    {
        $carrito = session()->get('carrito', []);

        if (empty($carrito)) {
            return redirect()->route('user.catalogo')->with('errors', 'No puedes procesar una compra con el carrito vacío.');
        }

        // Calcular el total final antes de limpiar la sesión
        $total = 0;
        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        // Generamos un código de boleta/recibo aleatorio y único para la simulación
        $nro_boleta = 'FAC-' . strtoupper(bin2hex(random_bytes(4)));

        // Guardamos la estructura del resumen que requiere la vista user.recibo
        $resumen_compra = [
            'boleta' => $nro_boleta,
            'items'  => $carrito,
            'total'  => $total,
            'fecha'  => date('d/m/Y H:i A')
        ];

        // Vaciamos el carrito de compras (Verificación completada con éxito)
        session()->forget('carrito');

        // Retornamos la vista con el resumen temporal de la boleta generado
        return view('user.recibo', compact('resumen_compra'));
    }
}