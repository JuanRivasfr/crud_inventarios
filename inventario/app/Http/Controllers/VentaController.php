<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Producto;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with('producto')->get();
        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        $productos = Producto::all();
        return view('ventas.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        $producto = Producto::findOrFail($request->producto_id);

        if ($producto->stock < $request->cantidad) {
            return back()->with('error', 'No hay suficiente stock disponible.');
        }

        $venta = Venta::create([
            'producto_id' => $producto->id,
            'cantidad' => $request->cantidad,
            'total' => $producto->precio * $request->cantidad,
        ]);

        // Descontar stock
        $producto->stock -= $request->cantidad;
        $producto->save();

        return redirect()->route('ventas.index')->with('success', 'Venta registrada correctamente.');
    }
}
