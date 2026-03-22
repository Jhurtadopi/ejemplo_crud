<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{

    public function index()
    {

        //va a la vista de gestion_productos
        //para mostrar todos los datos
        $productos = Product::all();
        return view('gestion_productos')->with('productos', $productos);
    }

    public function create()
    {
        //va a la vista crear_productos
        return view('crear_productos');
    }

    public function store(Request $request)
    {
        //Toma los datos para guadarlos en la BD
        $product = new Product();
        $product->name = $request->nombre;
        $product->description = $request->descripcion;
        $product->price=$request->precio;
        $product->save();
        return redirect()->route('productos.index');
    }

    public function show(string $id)
    {
        //se muestra en el index todos los productos...
    }

    public function edit(string $id)
    {
        //se utiliza para consultar los datos a editar
        $product = Product::find($id);
        return view('editar_productos')->with('product', $product);
    }

    public function update(Request $request, string $id)
    {
        //se hace el update en la base de datos
        $product = Product::find($id);
        $product->name = $request->nombre;
        $product->description = $request->descripcion;
        $product->price = $request->precio;
        $product->save();
        return redirect()->route('productos.index');
    }

    public function destroy(string $id)
    {
        //Para eliminar un registro de la base de datos
        $product = Product::find($id);
        $product->delete();
        return redirect()->route('productos.index');
    }

}
