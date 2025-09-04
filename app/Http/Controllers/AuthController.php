<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $users = [
            'ktu' => ['password' => 'ktu123', 'role' => 'KTU', 'name' => 'Budi Santoso'],
            'tu' => ['password' => 'tu123', 'role' => 'TU', 'name' => 'Siti Aminah'],
            'kepsek' => ['password' => 'kepsek123', 'role' => 'KEPSEK', 'name' => 'Dr. Ahmad Wijaya'],
            'guru1' => ['password' => 'guru123', 'role' => 'GURU', 'name' => 'Maya Sari'],
            'guru2' => ['password' => 'guru123', 'role' => 'GURU', 'name' => 'Eko Prasetyo']
        ];

        $username = $request->username;
        if (isset($users[$username]) && $users[$username]['password'] === $request->password) {
            $userData = $users[$username];
            $user = new User([
                'name' => $userData['name'],
                'username' => $username,
                'role' => $userData['role'],
            ]);
            Auth::login($user);
            $request->session()->regenerate();

            switch ($userData['role']) {
                case 'GURU': return redirect('/dashboard-guru');
                case 'KTU': return redirect('/dashboard-ktu');
                case 'TU': return redirect('/dashboard-tu');
                case 'KEPSEK': return redirect('/dashboard-kepsek');
            }
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nip' => 'required|string|max:255',
            'role' => 'required|in:GURU,KTU,TU,KEPSEK',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->nama_lengkap,
            'username' => $request->username,
            'nip' => $request->nip,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        return redirect('/dashboard-' . strtolower($request->role));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}