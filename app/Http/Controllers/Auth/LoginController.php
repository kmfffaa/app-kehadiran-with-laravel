<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }
public function store(Request $request)
{
    // Validasi input
    $data = $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:8',
    ]);

    if (Auth::attempt($data)) {
        if (Auth::user()->role == 'admin' || Auth::user()->role == 'panitia') {
            return redirect()->intended('admin/dashboard');
        }

        Auth::logout(); 
        return back()->withErrors([
            'email' => 'Anda tidak memiliki akses.',
        ]);
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ]);
}

}
