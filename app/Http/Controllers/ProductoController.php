<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // select * from productos
        $productos = Producto::with(["categoria"])->get();

        return response()->json($productos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "nombre" => "required",
        ]);

        $producto = new Producto();
        $producto->nombre = $request->nombre;
        $producto->precio= $request->precio;
        $producto->imagen= $request->imagen;
        $producto->descripcion= $request->descripcion;
        $producto->categoria_id= $request->categoria_id;
        $producto->save();

        return response()->json(["mensaje" => "Producto registrado"]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $prod = Producto::find($id);

        return response()->json($prod);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $request->validate([
            "nombre" => "required",
        ]);

        $producto = Producto::find($id);
        $producto->nombre = $request->nombre;
        $producto->precio= $request->precio;
        $producto->imagen= $request->imagen;
        $producto->descripcion= $request->descripcion;
        $producto->categoria_id= $request->categoria_id;
        $producto->update();

        return response()->json(["mensaje" => "Producto modificado"]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $prod = Producto::find($id);
        $prod->delete();

        return response()->json(["mensaje" => "Producto Eliminado"]);

    }
}
