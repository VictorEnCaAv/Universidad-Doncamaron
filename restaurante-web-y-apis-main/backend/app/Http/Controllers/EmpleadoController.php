<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class EmpleadoController extends Controller
{
    public function index()
    {
        $empleados = Empleado::all();
        return view('empleados.index', compact('empleados'));
    }

    public function create()
    {
        $roles = Role::all(); // Obtiene todos los roles de la BD
        return view('empleados.crear', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_empleado' => 'required|string|max:255',
            'correo_empleado' => 'required|email|unique:empleados',
            'rfc_empleado' => 'required|string|max:13',
            'contraseña_empleado' => 'required|string|min:4',
            'celular_empleado' => 'required|string|max:15',
            'role' => 'required|string|exists:roles,name'
        ]);

       $empleado = Empleado::create([
            'nombre_empleado' => $request->nombre_empleado,
            'correo_empleado' => $request->correo_empleado,
            'rfc_empleado' => $request->rfc_empleado,
            'contraseña_empleado' => Hash::make($request->contraseña_empleado),
            'celular_empleado' => $request->celular_empleado,
        ]);

        $empleado->assignRole($request->role); // Asigna el rol seleccionado

        return redirect()->route('empleados.index')
                         ->with('success', 'Empleado registrado con éxito.');
    }

    public function edit(Empleado $empleado)
    {
        $roles = Role::all(); // Obtiene todos los roles
        // Pasa el empleado Y los roles
        return view('empleados.edit', compact('empleado', 'roles'));
    }

    public function update(Request $request, Empleado $empleado)
    {
        $request->validate([
            'nombre_empleado' => 'required|string|max:255',
            'correo_empleado' => 'required|email|unique:empleados,correo_empleado,' . $empleado->Id_empleado . ',Id_empleado',
            'rfc_empleado' => 'required|string|max:13',
            'celular_empleado' => 'required|string|max:15',
            'contraseña_empleado' => 'nullable|string|min:4',
            'role' => 'required|string|exists:roles,name'
        ]);

        $datos = $request->only('nombre_empleado', 'correo_empleado', 'rfc_empleado', 'celular_empleado');

        if ($request->filled('contraseña_empleado')) {
            $datos['contraseña_empleado'] = Hash::make($request->contraseña_empleado);
        }

        $empleado->update($datos);

        $empleado->syncRoles([$request->role]);

        return redirect()->route('empleados.index')
                         ->with('success', 'Empleado actualizado con éxito.');
    }

    public function destroy(Empleado $empleado)
    {
        $empleado->delete();
        return redirect()->route('empleados.index')
                         ->with('success', 'Empleado eliminado con éxito.');
    }
}