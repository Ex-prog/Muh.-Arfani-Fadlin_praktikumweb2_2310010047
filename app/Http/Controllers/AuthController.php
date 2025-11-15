<?php

namespace App\Http\Controllers;

use App\Models\Posts;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginStore(Request $request)
    {
        $credentials = $request->only('username', 'password'); 
        if(Auth::attempt($credentials, true))
    {
        //login berhasil
        return redirect()->route('dashboard');
    } else {
        //login gagal
        return redirect()->route('register')->withErrors('Login failed');
    }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function register()
    {
        return view('register');
    }

    public function registerStore(Request $request)
    {
        $user = User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if(Auth::attempt(['username' =>$user->username, 'password' => $request->password], true))
        {
        //login berhasil
        return redirect()->route('dashboard');
        } else {
        //login gagal
        return redirect()->route('register');
        }
    }
    public function dashboard()
    {
        $posts = Posts::paginate();
        return view('dashboard', compact('posts'));
    }
}