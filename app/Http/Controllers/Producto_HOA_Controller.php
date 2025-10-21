<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Producto_HOA;
use Illuminate\Http\Request;

class Producto_HOA_Controller extends Controller
{
    /**
     * Muestra la lista de todos los productos
     * 
     * Este método obtiene todos los productos de la base de datos
     * y los pasa a la vista para su visualización.
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Obtener todos los productos ordenados por nombre
        $productos = Producto_HOA::orderBy('nombre', 'asc')->get();
        
        // Retornar la vista con los productos
        return view('productos.index', compact('productos'));
    }

    /**
     * Muestra el detalle de un producto específico
     * 
     * Este método busca un producto por su ID y muestra
     * toda su información en una vista de detalle.
     * 
     * Si el producto no existe, retorna un error 404.
     * 
     * @param int $id ID del producto a mostrar
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Buscar el producto por ID
        // findOrFail lanza una excepción 404 si no encuentra el producto
        $producto = Producto_HOA::findOrFail($id);
        
        // Retornar la vista de detalle con el producto
        return view('productos.show', compact('producto'));
    }
}
