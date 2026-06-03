<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $user = DB::table('usuario')
            ->join('rol', 'usuario.id_rol', '=', 'rol.id_rol')
            ->where('usuario.usuario', $request->usuario)
            ->where('usuario.password', $request->password)
            ->select(
                'usuario.id_usuario',
                'usuario.usuario',
                'rol.nombre_rol'
            )
            ->first();

        if ($user) {

            session([
    'id_usuario' => $user->id_usuario,
    'usuario' => $user->usuario,
    'rol' => strtolower($user->nombre_rol)
]);

            return redirect('/principal');
        }

        return back()->with(
            'error',
            'Usuario o contraseña incorrectos'
        );
    }

    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}