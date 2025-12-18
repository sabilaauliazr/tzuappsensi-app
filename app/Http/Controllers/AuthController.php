<?php
namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function showLogin(){
        return view('auth.login');
    }


    public function login(Request $req){
        // 1. Ubah Validasi: Ganti 'email' menjadi 'username' atau 'identifier'
        // Jika Anda masih menggunakan field input name="email" di form, 
        // kita tetap gunakan 'email' di sini, tetapi hilangkan validasi '|email' 
        // karena 'ibu@tzu' bukan format email yang valid.
        $credentials = $req->validate([
            'email' => 'required|string', // Hanya memastikan field terisi dan berupa string
            'password' => 'required',
        ]);

        // 2. Tentukan Kolom yang Akan Digunakan untuk Login
        // Kita berasumsi di database ada kolom 'username' atau Anda ingin tetap menggunakan 'email' 
        // tetapi dengan data yang tidak berformat email (seperti 'ibu@tzu').
        // Metode ini akan menimpa field default (email) dan mencari berdasarkan kolom yang kita tentukan.
        $loginAttempt = Auth::attempt([
            // Laravel akan mencari di kolom 'email' di database
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ]);

        if($loginAttempt){
            $req->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        // Pesan error tetap merujuk ke field yang digunakan di form ('email')
        return back()->withErrors(['email' => 'Kredensial tidak cocok'])->onlyInput('email');
    }


    public function logout(Request $req){
        Auth::logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();
        return redirect()->route('login');
    }
}
