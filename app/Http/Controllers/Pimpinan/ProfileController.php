<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class ProfileController extends Controller
{
    public function index() 
    {
        $user = User::find(auth()->user()->id_user);
        return view('pimpinan.profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string',
            'username' => 'required|string|unique:users,username,' . $user->id_user . ',id_user',
            'password' => 'nullable|string|min:4'
        ]);

        $user->name = $request->name;
        $user->username = $request->username;
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('pimpinan.profile.index')->with('status', 'Profile berhasil diupdate');
    }
}
