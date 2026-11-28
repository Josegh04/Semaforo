<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    // REDIRIGIR AL USUARIO HACIA GOOGLE
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    // RECIBIR LA RESPUESTA DE GOOGLE
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // OBTENER LOS DATOS ORIGINALES ENVIADOS POR GOOGLE
            $datosGoogle = $googleUser->user;

            $correo = strtolower(trim($googleUser->getEmail()));

            // COMPROBAR QUE EL CORREO SEA VÁLIDO Y ESTÉ VERIFICADO
            $correoVerificado = $datosGoogle['email_verified']
                ?? $datosGoogle['verified_email']
                ?? false;

            if (
                empty($correo) ||
                !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
                !filter_var($correoVerificado, FILTER_VALIDATE_BOOLEAN)
            ) {
                return redirect('/login')->with(
                    'error',
                    'No fue posible verificar tu correo de Google.'
                );
            }

            // EVITAR QUE UN EMPLEADO ENTRE MEDIANTE EL ACCESO DE CLIENTES
            $esEmpleado = DB::table('empleados')
                ->whereRaw('LOWER(correo) = ?', [$correo])
                ->exists();

            if ($esEmpleado) {
                return redirect('/login')->with(
                    'error',
                    'Esta cuenta pertenece a un empleado. Inicia sesión con tus credenciales habituales.'
                );
            }

            // BUSCAR SI EL CLIENTE YA TIENE UNA CUENTA
            $cliente = DB::table('clientes')
                ->whereRaw('LOWER(correo) = ?', [$correo])
                ->first();

            // SI YA EXISTE, INICIAR SESIÓN CON SU CUENTA ACTUAL
            if ($cliente) {
                $request->session()->regenerate();

                session([
                    'tipo_usuario' => 'cliente',
                    'cliente_id' => $cliente->id_cliente,
                    'cliente_nombre' => $cliente->nombre,
                ]);

                return redirect('/');
            }

            // GUARDAR TEMPORALMENTE LOS DATOS PARA COMPLETAR EL REGISTRO
            session([
                'google_registro_pendiente' => [
                    'correo' => $correo,
                    'nombre' => $datosGoogle['given_name'] ?? '',
                    'apellido' => $datosGoogle['family_name'] ?? '',
                ],
            ]);

            return redirect('/crear-cuenta/google/completar');

        } catch (\Throwable $e) {
            report($e);

            return redirect('/login')->with(
                'error',
                'No se pudo iniciar sesión con Google. Inténtalo nuevamente.'
            );
        }
    }
}
