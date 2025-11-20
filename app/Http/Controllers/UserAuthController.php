<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class UserAuthController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = 'dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest', ['except' => 'logout']);
    }
    public function loginForm()
    {
        return view('User.login');
    }
    public function login(Request $request){
        $this->validate($request, [
            'email' => ['email', 'required', function($attribute, $value, $fail) {

                // Verificar si el valor es una dirección de correo electrónico válida
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $fail('No es correcta');
                }

                // Verificar si el correo electrónico comienza con un punto
                if (strpos($value, '.') === 0) {
                    return redirect()->back()->with('message','email no puede empezar con un punto');
                }

                // Verificar si hay tildes en las letras después de la arroba
                list($user, $domain) = explode('@', $value);
                $accentedLetters = ['á', 'é', 'í', 'ó', 'ú', 'Á', 'É', 'Í', 'Ó', 'Ú'];
                foreach ($accentedLetters as $letter) {
                    if (str_contains($user, $letter)) {
                        return redirect()->back()->with('message','email no puede empezar con un punto');

                    }
                }
            }],
            'password' => 'required',
        ]);
        if( Auth::guard('user')->attempt([
            'email'    => $request->input('email'),
            'password' => $request->input('password')
        ])){
            return redirect('dashboard');
        }

        return redirect()->back()->withInput($request->only('email'))->with('error','Usuario o contraseña inválido');
    }

    public function logout(Request $request)
    {
        $this->guard()->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        if ($response = $this->loggedOut($request)) {
            return $response;
        }

        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect('/dashboard/login');
    }
}
