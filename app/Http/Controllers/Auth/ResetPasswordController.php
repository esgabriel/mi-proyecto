<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordMail;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

class ResetPasswordController extends Controller
{
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => 'El correo ingresado no está registrado en nuestro sistema. Verifica y vuelve a intentarlo.'
        ]);

        $user = User::where('email', $request->email)->first();

        $token = Password::createToken($user);

        $resetLink = url('/reset-password/' . $token . '?email=' . urlencode($user->email));

        Mail::send('emails.reset-password', ['resetLink' => $resetLink, 'user' => $user], function ($message) use ($user) {
            $message->to($user->email)->subject('Recuperación de Contraseña');
        });

        return response()->json(['message' => 'Te hemos enviado un correo con el enlace para restablecer tu contraseña.']);
    }


    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
            'token' => 'required'
        ]);
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Tu contraseña ha sido cambiada.')
            : back()->withErrors(['email' => 'No se pudo restablecer la contraseña.']);
    }

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;
}
