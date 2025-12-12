<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PlatilloController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\OrdenController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    }
    return view('welcome');
});


Route::middleware('auth')->group(function () {

    Route::get('/Menu', function () {
        return view('menu');
    })->name('dashboard');

    Route::get('/quienes-somos', function () {
        return view('quienes_somos');
    })->name('quienes.somos');

   
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


   

  
    Route::get('/platillos', [PlatilloController::class, 'index'])
         ->name('platillos.index')
         ->middleware('permission:ver platillos'); 

    Route::get('/platillos/crear', [PlatilloController::class, 'create'])
         ->name('platillos.create')
         ->middleware('permission:crear platillos');

    Route::post('/platillos', [PlatilloController::class, 'store'])
         ->name('platillos.store')
         ->middleware('permission:crear platillos');

    Route::get('/platillos/{platillo}/edit', [PlatilloController::class, 'edit'])
         ->name('platillos.edit')
         ->middleware('permission:editar platillos');

    Route::put('/platillos/{platillo}', [PlatilloController::class, 'update'])
         ->name('platillos.update')
         ->middleware('permission:editar platillos');

    Route::delete('/platillos/{platillo}', [PlatilloController::class, 'destroy'])
         ->name('platillos.destroy')
         ->middleware('permission:eliminar platillos');


    
    Route::get('/empleados', [EmpleadoController::class, 'index'])
         ->name('empleados.index')
         ->middleware('permission:ver empleados');

    Route::get('/empleados/crear', [EmpleadoController::class, 'create'])
         ->name('empleados.create')
         ->middleware('permission:crear empleados');

    Route::post('/empleados', [EmpleadoController::class, 'store'])
         ->name('empleados.store')
         ->middleware('permission:crear empleados');

    Route::get('/empleados/{empleado}/edit', [EmpleadoController::class, 'edit'])
         ->name('empleados.edit')
         ->middleware('permission:editar empleados');

    Route::put('/empleados/{empleado}', [EmpleadoController::class, 'update'])
         ->name('empleados.update')
         ->middleware('permission:editar empleados');

    Route::delete('/empleados/{empleado}', [EmpleadoController::class, 'destroy'])
         ->name('empleados.destroy')
         ->middleware('permission:eliminar empleados');


    
    Route::get('/ordenes', [OrdenController::class, 'index'])
         ->name('ordenes.index')
         ->middleware('permission:ver ordenes');

    Route::get('/ordenes/crear', [OrdenController::class, 'create'])
         ->name('ordenes.crear')
         ->middleware('permission:crear ordenes');

    Route::post('/ordenes', [OrdenController::class, 'store'])
         ->name('ordenes.store')
         ->middleware('permission:crear ordenes');

    Route::delete('/ordenes/{orden}', [OrdenController::class, 'destroy'])
         ->name('ordenes.destroy')
         ->middleware('permission:eliminar ordenes');
    
    Route::get('/ordenes/{orden}/ticket', [OrdenController::class, 'generarTicket'])
         ->name('ordenes.ticket')
         ->middleware('permission:generar ticket');

    
    Route::get('/ordenes/paypal/success', [OrdenController::class, 'successPayPal'])->name('ordenes.paypal.success');
    Route::get('/ordenes/paypal/cancel', [OrdenController::class, 'cancelPayPal'])->name('ordenes.paypal.cancel');
   
    Route::get('/notificaciones', [OrdenController::class, 'notificaciones'])->name('notificaciones.index');
    Route::post('/notificaciones/marcar-leida', [OrdenController::class, 'marcarLeida'])->name('notificaciones.marcarLeida');

});

require __DIR__.'/auth.php';