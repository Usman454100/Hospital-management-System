<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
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
    // protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    protected function redirectTo()
    {
        // Get the authenticated user
        $user = Auth::user();
        // Get the role name
        $roleName = $user->role->name ?? null;

        // dd( $user->role."-----".$roleName);

        // Redirect based on role name
        switch ($roleName) {
            case 'admin':
                return '/admin/dashboard';
            case 'receptionist':
                return '/receptionist/dashboard';
            case 'accountant':
                return '/accountant/dashboard';
            case 'doctor':
                return '/doctor/dashboard';
            case 'pharmacist':
                return '/pharmacist/dashboard';
            case 'pathologist':
                return '/pathologist/dashboard';
            case 'radiologist':
                return '/radiologist/dashboard';
            case 'patient':
                return '/patient/dashboard';
            default:
                return RouteServiceProvider::HOME;
        }
    }
}
