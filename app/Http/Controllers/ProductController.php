<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'name' => 'required',
            'ammount' => 'required|numeric',
            'unit' => 'required',
            'price' => 'required|numeric',
        ]);

        Product::create([
            'code' => $request->code,
            'name' => $request->name,
            'ammount' => $request->ammount,
            'unit' => $request->unit,
            'price' => $request->price,
        ]);

        return redirect()->route('products.index')
                         ->with('success', 'Producto creado correctamente.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function destroy($id)
{
    $product = Product::with('movements')->findOrFail($id);

    if ($product->movements->count() > 0) {
        return redirect()->route('products.index')
            ->with('error', 'No se puede eliminar un producto con movimientos registrados.');
    }

    $product->delete();

    return redirect()->route('products.index')
                     ->with('success', 'Producto eliminado correctamente.');
}

public function update(Request $request, Product $product)
{
    $request->validate([
        'code' => 'required',
        'name' => 'required',
        'ammount' => 'required|numeric',
        'unit' => 'required',
        'price' => 'required|numeric',
    ]);

    if ($product->movements()->count() > 0) {
        return redirect()->back()->with('error', 'No se puede editar un producto que ya tiene movimientos registrados.');
    }

    $product->update([
        'code' => $request->code,
        'name' => $request->name,
        'ammount' => $request->ammount,
        'unit' => $request->unit,
        'price' => $request->price,
    ]);

    return redirect()->route('products.index')->with('success', 'Producto actualizado correctamente.');
}



public function exportPdf()
{
    // Cargar productos y sus movimientos relacionados
    $products = \App\Models\Product::with('movements')->get();

    // Cargar la vista para PDF
    $pdf = Pdf::loadView('products.pdf', compact('products'))
              ->setPaper('a4', 'portrait');

    // Descargar el archivo
    return $pdf->download('inventario_productos.pdf');
}



}
