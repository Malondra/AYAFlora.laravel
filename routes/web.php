<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CrudController;

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| Registro
|--------------------------------------------------------------------------
*/

Route::get('/registro', [AuthController::class, 'registro']);
Route::post('/registro', [AuthController::class, 'registrar']);

/*
|--------------------------------------------------------------------------
| Recuperar contraseña
|--------------------------------------------------------------------------
*/

Route::get('/recuperar', [AuthController::class, 'recuperar']);
Route::post('/recuperar', [AuthController::class, 'recuperarPassword']);

/*
|--------------------------------------------------------------------------
| Principal
|--------------------------------------------------------------------------
*/

Route::get('/principal', function () {

    if (!session()->has('id_usuario')) {
        return redirect('/login');
    }

    $rol = session('rol');

    $insumos = DB::table('insumo')->get();
    $proveedores = DB::table('proveedor')->get();
    $clientes = DB::table('cliente')->get();
    $trabajadores = DB::table('trabajador')->get();

    $totalInsumos = $insumos->count();
    $totalProveedores = $proveedores->count();
    $totalClientes = $clientes->count();
    $totalTrabajadores = $trabajadores->count();

    return view('principal', compact(
        'insumos',
        'proveedores',
        'clientes',
        'trabajadores',
        'totalInsumos',
        'totalProveedores',
        'totalClientes',
        'totalTrabajadores'
    ));
});

/*
|--------------------------------------------------------------------------
| CRUD
|--------------------------------------------------------------------------
*/

Route::get('/crud/{tipo}', [CrudController::class, 'index']);

Route::post(
    '/crud/{tipo}/guardar',
    [CrudController::class, 'guardar']
);

Route::get(
    '/crud/{tipo}/editar/{id}',
    [CrudController::class, 'editar']
);

Route::post(
    '/crud/{tipo}/actualizar/{id}',
    [CrudController::class, 'actualizar']
);

Route::get(
    '/crud/{tipo}/eliminar/{id}',
    [CrudController::class, 'eliminar']
);