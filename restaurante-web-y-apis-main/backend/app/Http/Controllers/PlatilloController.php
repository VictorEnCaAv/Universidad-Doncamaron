<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Platillo;

class PlatilloController extends Controller
{
    public function index()
    {
        $platillos = Platillo::all();
        return view('platillos.index', compact('platillos'));
    }

    public function create()
    {
        return view('platillos.crear');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_platillo'      => 'required|string',
            'precio_platillo'      => 'required|numeric',
            'descripcion_platillo' => 'required',
        ]);

        Platillo::create($request->all());

        return redirect()->route('platillos.index')
                         ->with('success', '¡Platillo registrado con éxito!');
    }

    public function edit(Platillo $platillo)
    {
        return view('platillos.edit', compact('platillo'));
    }

    public function update(Request $request, Platillo $platillo)
    {
        $request->validate([
            'nombre_platillo'      => 'required|string|max:255',
            'precio_platillo'      => 'required|numeric|min:0',
            'descripcion_platillo' => 'required|string',
        ]);

        $platillo->update($request->all());

        return redirect()->route('platillos.index')
                         ->with('success', '¡Platillo actualizado con éxito!');
    }

    public function destroy(Platillo $platillo)
    {
        $platillo->delete();

        return redirect()->route('platillos.index')
                         ->with('success', 'Platillo eliminado con éxito.');
    }
}