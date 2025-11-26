<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use Illuminate\Http\Request;


class MovementController extends Controller
{
    /**
     * Mostrar el listado de movimientos.
     */
    public function index()
    {
        // Datos de ejemplo (más adelante los traeremos de la base de datos)
        $movimientos = [
            [
                'id' => 1,
                'tipo' => 'Entrada',
                'cantidad' => 10,
                'caja_venta' => 'Caja 1',
            ],
            [
                'id' => 2,
                'tipo' => 'Salida',
                'cantidad' => 5,
                'caja_venta' => 'Caja 2',
            ],
        ];

        // Enviamos los datos a la vista
        return view('movements.index', compact('movimientos'));
    }

    /**
     * Mostrar el formulario para crear un nuevo movimiento.
     */
    public function create()
    {
        // Simplemente mostramos el formulario
        return view('movements.create');
    }

    /**
     * Guardar un nuevo movimiento (solo simulación por ahora).
     */
    public function store(Request $request)
    {
        // Aquí más adelante guardarás el movimiento en la BD.
        // Por ahora, solo mostramos los datos enviados.
        dd($request->all());
    }

    // Los demás métodos se dejan vacíos por ahora
}
