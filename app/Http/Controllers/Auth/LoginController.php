<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth; // এই লাইনটি উপরে যোগ করুন

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    // এই ফাংশনটি নতুন করে যোগ করুন
    protected function authenticated()
    {
        if(Auth::user()->role_as == '1') // 1 = Admin
        {
            return redirect('dashboard')->with('status', 'Welcome to Dashboard');
        }
        elseif(Auth::user()->role_as == '0') // 0 = Normal User
        {
            return redirect('/')->with('status', 'Logged in successfully');
        }
    }
}
