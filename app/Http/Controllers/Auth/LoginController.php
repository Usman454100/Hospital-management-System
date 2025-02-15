<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Add 'is_active' condition to the login credentials.
     */
    protected function credentials(Request $request)
    {
        // Get the default credentials (email and password)
        $credentials = $request->only($this->username(), 'password');

        // Add condition to ensure the user is active
        return array_merge($credentials, ['is_active' => 1]);
    }

    /**
     * Redirect users based on their role after successful login.
     */
    protected function redirectTo()
    {
        $user = Auth::user();
        $roleName = $user->role->name ?? null;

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

    /**
     * Handle failed login attempts for inactive users.
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        $user = \App\Models\User::where($this->username(), $request->{$this->username()})->first();

        if ($user && !$user->is_active) {
            return redirect()->back()
                ->withInput($request->only($this->username(), 'remember'))
                ->withErrors([$this->username() => 'Your account is Blocked. Please contact the administrator.']);
        }

        return redirect()->back()
            ->withInput($request->only($this->username(), 'remember'))
            ->withErrors([$this->username() => trans('auth.failed')]);
    }
}
