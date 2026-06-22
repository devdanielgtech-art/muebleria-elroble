<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\CotizacionController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\UsuarioController;

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas (requieren autenticación)
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Productos
    Route::resource('productos', ProductoController::class);

    // Ventas
    Route::resource('ventas', VentaController::class);
    Route::get('/punto-venta', [VentaController::class, 'create'])->name('punto-venta');

    // Compras
    Route::resource('compras', CompraController::class);

    // Inventario
    Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
    Route::post('/inventario/{id}/ajuste', [InventarioController::class, 'ajuste'])->name('inventario.ajuste');

    // Cotizaciones
    Route::resource('cotizaciones', CotizacionController::class);
    Route::post('/cotizaciones/{id}/convertir', [CotizacionController::class, 'convertirVenta'])->name('cotizaciones.convertir');

    // Reportes
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::post('/reportes/ventas', [ReporteController::class, 'ventas'])->name('reportes.ventas');
    Route::post('/reportes/productos-mas-vendidos', [ReporteController::class, 'productosMasVendidos'])->name('reportes.productos-mas-vendidos');
    Route::get('/reportes/inventario', [ReporteController::class, 'inventario'])->name('reportes.inventario');
    Route::get('/reportes/estado-cuentas', [ReporteController::class, 'estadoCuentas'])->name('reportes.estado-cuentas');
    Route::post('/reportes/compras-proveedores', [ReporteController::class, 'comprasProveedores'])->name('reportes.compras-proveedores');

    // Clientes
    Route::resource('clientes', ClienteController::class);

    // Proveedores
    Route::resource('proveedores', ProveedorController::class);

    // Usuarios (solo administradores)
    Route::resource('usuarios', UsuarioController::class)->middleware('role:Administrador');

    // Ruta de prueba
    Route::get('/test-role', function () {
        return '✅ Tienes acceso correcto!';
    })->middleware('role:Administrador');

});