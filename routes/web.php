<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\FacturaController; // Import the FacturaController

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    }
    return redirect('/login');
})->name('home');

Route::get('/dashboard', function () {
    $role = Auth::user()->role;
    switch ($role) {
        case 'administrador':
            return redirect()->route('admin.dashboard');
        case 'supervisor':
            return redirect()->route('supervisor.dashboard');
        case 'operario':
            return redirect()->route('operario.dashboard');
        default:
            return redirect('/login');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:administrador', 'auditoria'])->name('admin.')->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::resource('proveedores', \App\Http\Controllers\Admin\ProveedorController::class)
        ->parameters(['proveedores' => 'proveedor']);
    Route::resource('materials', \App\Http\Controllers\Admin\MaterialController::class);
    Route::resource('clientes', \App\Http\Controllers\Admin\ClienteController::class);
    Route::resource('movimientos', \App\Http\Controllers\MovimientoController::class)->except(['edit', 'update']);
});

Route::middleware(['auth', 'role:supervisor', 'auditoria'])->name('supervisor.')->prefix('supervisor')->group(function () {
    Route::get('/dashboard', function () {
        return view('supervisor.dashboard');
    })->name('dashboard');
    Route::resource('movimientos', \App\Http\Controllers\Supervisor\MovimientoController::class);
});

Route::middleware(['auth', 'role:operario', 'auditoria'])->name('operario.')->prefix('operario')->group(function () {
    Route::get('/dashboard', function () {
        return view('operario.dashboard');
    })->name('dashboard');
    Route::resource('movimientos', \App\Http\Controllers\Operario\MovimientoController::class)->only(['index', 'create', 'store']);
    Route::get('movimientos/salida/create', [\App\Http\Controllers\Operario\MovimientoController::class, 'createSalida'])->name('movimientos.salida.create');
    Route::get('movimientos/entrada/create', [\App\Http\Controllers\Operario\MovimientoController::class, 'createEntrada'])->name('movimientos.entrada.create');
});

// Facturas routes - Accesible para todos los roles autenticados
Route::middleware('auth')->group(function () {
    // Registramos solo la lista (index) aquí para evitar que la ruta
    // parametrizada `facturas/{factura}` (show) capture segmentos como "create".
    // Las rutas de creación/edición/visualización más específicas se definen
    // más abajo en el grupo con prefijo 'facturas' y roles.
    Route::resource('facturas', FacturaController::class)->only(['index']);
    Route::get('facturas/{factura}/pdf', [FacturaController::class, 'pdf'])->name('facturas.pdf');
});

// Facturas creation/editing - Solo administrador
Route::middleware(['auth', 'role:administrador'])->group(function () {
    Route::resource('facturas', FacturaController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
});

require __DIR__.'/auth.php';

Route::middleware(['auth','role:administrador|supervisor'])->group(function () {
    Route::get('/reportes', function () {
        return view('reportes.index');
    })->name('reportes.index');

    Route::get('/reportes/generador', function () {
        return view('reportes.generator');
    })->name('reportes.generator');
});

// Ajustes - Operario, Supervisor y Administrador
Route::middleware(['auth', 'role:operario|supervisor|administrador'])->prefix('ajustes')->name('ajustes.')->group(function () {
    // Ver ajustes
    Route::get('/', [\App\Http\Controllers\AjusteController::class, 'index'])->name('index');
    
    // Crear ajustes manualmente (operarios y administradores pueden crear)
    Route::get('/create', [\App\Http\Controllers\AjusteController::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\AjusteController::class, 'store'])->name('store');
    
    // Aprobar/rechazar ajustes (solo administrador y supervisor)
    Route::middleware('role:supervisor|administrador')->group(function () {
        Route::post('/{ajuste}/approve', [\App\Http\Controllers\AjusteController::class, 'approve'])->name('approve');
        Route::post('/{ajuste}/reject', [\App\Http\Controllers\AjusteController::class, 'reject'])->name('reject');
    });
});

// Endpoint para guardar conteo físico y generar ajustes
Route::middleware(['auth', 'role:operario|supervisor|administrador'])->post('/conteo-fisico/guardar', [\App\Http\Controllers\AjusteController::class, 'guardarConteoFisico'])->name('conteo.guardar');

// Facturas routes
Route::middleware(['auth', 'role:operario|supervisor|administrador'])->prefix('facturas')->name('facturas.')->group(function () {
    Route::get('/', [FacturaController::class, 'index'])->name('index');
    Route::get('/create', [FacturaController::class, 'create'])->name('create');
    Route::post('/', [FacturaController::class, 'store'])->name('store');
    Route::get('/{factura}', [FacturaController::class, 'show'])->name('show');
    Route::get('/{factura}/edit', [FacturaController::class, 'edit'])->name('edit');
    Route::put('/{factura}', [FacturaController::class, 'update'])->name('update');
    Route::delete('/{factura}', [FacturaController::class, 'destroy'])->name('destroy');
    Route::get('/dashboard', [FacturaController::class, 'dashboard'])->name('dashboard');
});

Route::middleware(['auth', 'role:operario|supervisor|administrador'])->group(function () {
    Route::get('/conteo-fisico', function () {
        return view('ajustes.conteo');
    })->name('conteo.fisico');
});

Route::middleware(['auth', 'role:administrador|supervisor'])->group(function () {
    // Rutas de logística solo para administradores y supervisores
    Route::prefix('logistica')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\LogisticaController::class, 'dashboard'])
            ->name('logistica.dashboard');
        Route::get('/planificar', [\App\Http\Controllers\LogisticaController::class, 'planificarDespacho'])
            ->name('logistica.planificar');
        Route::get('/manifiesto/{guia}', [\App\Http\Controllers\LogisticaController::class, 'generarManifiesto'])
            ->name('logistica.manifiesto');
    });
    
    // CRUD routes for transport entities
    Route::resource('empresas-transporte', \App\Http\Controllers\EmpresaTransporteController::class)
        ->parameters(['empresas-transporte' => 'empresaTransporte']);
    Route::resource('camiones', \App\Http\Controllers\CamionController::class)
        ->parameters(['camiones' => 'camion']);
    Route::resource('choferes', \App\Http\Controllers\ChoferController::class)
        ->parameters(['choferes' => 'chofer']);
    
    // Rutas de guías de remisión (CRUD completo) - Admin y Supervisor
    Route::resource('guias-remision', \App\Http\Controllers\GuiaRemisionController::class)
        ->parameters(['guias-remision' => 'guiaRemision']);
    Route::get('guias-remision/{guiaRemision}/pdf', [\App\Http\Controllers\GuiaRemisionController::class, 'pdf'])->name('guias-remision.pdf');
    Route::put('guias-remision/{guiaRemision}/status', [\App\Http\Controllers\GuiaRemisionController::class, 'updateStatus'])->name('guias-remision.update-status');
    
    // API route for fetching transport data
    Route::get('/api/empresa/{empresa}/transportes', function($empresa) {
        $camiones = \App\Models\Camion::where('empresa_transporte_id', $empresa)->get();
        $choferes = \App\Models\Chofer::where('empresa_transporte_id', $empresa)->get();
        
        return response()->json([
            'camiones' => $camiones,
            'choferes' => $choferes
        ]);
    })->name('api.empresa.transportes');
});

// Guías de remisión - Operario solo puede ver (read-only)
Route::middleware(['auth', 'role:operario'])->prefix('operario')->name('operario.')->group(function () {
    Route::get('guias-remision', [\App\Http\Controllers\GuiaRemisionController::class, 'index'])->name('guias-remision.index');
    Route::get('guias-remision/{guiaRemision}', [\App\Http\Controllers\GuiaRemisionController::class, 'show'])->name('guias-remision.show');
    Route::get('guias-remision/{guiaRemision}/pdf', [\App\Http\Controllers\GuiaRemisionController::class, 'pdf'])->name('guias-remision.pdf');
});

// Attachments upload routes
Route::middleware(['auth'])->group(function () {
    Route::post('facturas/{factura}/attachments', [\App\Http\Controllers\FacturaController::class, 'uploadAttachment'])->name('facturas.attachments.upload');
    Route::delete('facturas/{factura}/attachments/{attachment}', [\App\Http\Controllers\FacturaController::class, 'deleteAttachment'])->name('facturas.attachments.delete');
    Route::post('guias-remision/{guiaRemision}/attachments', [\App\Http\Controllers\GuiaRemisionController::class, 'uploadAttachment'])->name('guias-remision.attachments.upload');
    Route::delete('guias-remision/{guiaRemision}/attachments/{attachment}', [\App\Http\Controllers\GuiaRemisionController::class, 'deleteAttachment'])->name('guias-remision.attachments.delete');
});