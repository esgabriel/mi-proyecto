<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminUserAuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = 'console/';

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
        return view('Admin.login');
    }


    public function login(Request $request)
    {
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

    // Verificar si hay tildes en las letras después del arroba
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
       if( Auth::guard('admin_user')->attempt([
            'email'    => $request->input('email'),
            'password' => $request->input('password')
        ])){
            return redirect()->intended( route('console.home') );
        }

       return redirect()->back()->withInput($request->only('email'))->with('error','Usuario o contraseña inválido');
    }

    /**
     * Show the application logout.
     *
     * @return \Illuminate\Http\Response
     */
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
            : redirect('/console');
    }
   /* public function logout()
    {
        auth()->guard('admin_user')->logout();
        \Session::flush();
        return redirect(route('admin_user_login'));
    }*/
}
