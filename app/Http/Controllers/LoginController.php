<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    public function index() {
        return view('login');
    }

    public function authenticate(Request $request) {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {

            $request->session()->regenerate();

            if (Auth::user()->role === 'Admin') {
                return redirect()->route('admin.dashboard');
            } elseif (Auth::user()->role === 'Petugas') {
                return redirect()->route('petugas.dashboard');
            } elseif (Auth::user()->role === 'Pimpinan') {
                return redirect()->route('pimpinan.dashboard');
            }
            return redirect('/');
        }
        return back()->with('status', 'Username atau password salah');
    }

    public function logout(Request $request) {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
