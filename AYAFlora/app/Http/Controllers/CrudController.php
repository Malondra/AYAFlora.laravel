<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CrudController extends Controller
{
    private $tablasPermitidas = [
        'insumo',
        'proveedor',
        'cliente',
        'trabajador'
    ];

    private function verificarAcceso()
    {
        if (!session()->has('id_usuario')) {
            return redirect('/login');
        }

       if (!in_array(session('rol'), [
    'admin',
    'administrador'
])) {
            return redirect('/principal');
        }

        return null;
    }

    private function obtenerIdCampo($tabla)
    {
        return match ($tabla) {

            'insumo' => 'id_insumo',

            'proveedor' => 'id_proveedor',

            'cliente' => 'id_cliente',

            'trabajador' => 'id_trabajador',

            default => 'id'
        };
    }

     public function index($tipo)
{
    if ($redir = $this->verificarAcceso()) {
        return $redir;
    }

    if (!in_array($tipo, $this->tablasPermitidas)) {
        abort(404);
    }

    $datos = DB::table($tipo)->get();

    $registro = null;

    return view('crud', compact(
        'tipo',
        'datos',
        'registro'
    ));
}


    public function guardar(Request $request, $tipo)
    {
        if ($redir = $this->verificarAcceso()) {
            return $redir;
        }

        if (!in_array($tipo, $this->tablasPermitidas)) {
            abort(404);
        }

        DB::table($tipo)->insert(
            $request->except('_token')
        );

        return redirect('/crud/'.$tipo)
            ->with(
                'success',
                'Registro agregado correctamente'
            );
    }

    public function editar($tipo, $id)
    {
        if ($redir = $this->verificarAcceso()) {
            return $redir;
        }

        if (!in_array($tipo, $this->tablasPermitidas)) {
            abort(404);
        }

        $idCampo = $this->obtenerIdCampo($tipo);

        $registro = DB::table($tipo)
            ->where($idCampo, $id)
            ->first();

        $datos = DB::table($tipo)->get();

        return view('crud', compact(
            'tipo',
            'datos',
            'registro'
        ));
    }

    public function actualizar(Request $request, $tipo, $id)
    {
        if ($redir = $this->verificarAcceso()) {
            return $redir;
        }

        if (!in_array($tipo, $this->tablasPermitidas)) {
            abort(404);
        }

        $idCampo = $this->obtenerIdCampo($tipo);

        DB::table($tipo)
            ->where($idCampo, $id)
            ->update(
                $request->except('_token')
            );

        return redirect('/crud/'.$tipo)
            ->with(
                'success',
                'Registro actualizado correctamente'
            );
    }

    public function eliminar($tipo, $id)
    {
        if ($redir = $this->verificarAcceso()) {
            return $redir;
        }

        if (!in_array($tipo, $this->tablasPermitidas)) {
            abort(404);
        }

        $idCampo = $this->obtenerIdCampo($tipo);

        DB::table($tipo)
            ->where($idCampo, $id)
            ->delete();

        return redirect('/crud/'.$tipo)
            ->with(
                'success',
                'Registro eliminado correctamente'
            );
    }
}