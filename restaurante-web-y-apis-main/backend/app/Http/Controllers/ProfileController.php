<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $empleado = $request->user();

        return view('profile.edit', [
            'user' => $empleado,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $empleado = $request->user();

        $empleado->nombre_empleado = $request->input('name');
        $empleado->correo_empleado = $request->input('email');

        if ($request->filled('rfc_empleado')) {
            $empleado->rfc_empleado = $request->input('rfc_empleado');
        }
        if ($request->filled('celular_empleado')) {
            $empleado->celular_empleado = $request->input('celular_empleado');
        }

        if ($empleado->isDirty('correo_empleado')) {
            // $empleado->email_verified_at = null;
        }

        $empleado->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $empleado = $request->user();

        Auth::logout();

        $empleado->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
