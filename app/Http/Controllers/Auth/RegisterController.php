<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    // Menampilkan form register
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // Proses register
    public function register(Request $request)
    {
        // Validasi input
        $this->validator($request->all())->validate();

        // Buat user baru
        $user = $this->create($request->all());

        // Jalankan event setelah registrasi
        return $this->registered($request, $user);
    }

    // Validasi data register
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    // Membuat user baru
    protected function create(array $data)
    {
        return User::create([
            'name'           => $data['name'],
            'email'          => $data['email'],
            'password'       => Hash::make($data['password']),
            'role'           => 'user',     // default role user
            'is_verified'    => false,      // default belum diverifikasi admin
            'registered_via' => 'form',     // catatan kalau daftar via form
            'is_suspended' => false,
            'verified_at' => null,  
        ]);
    }

    // Setelah registrasi selesai
    protected function registered(Request $request, $user)
    {
        // langsung logout supaya tidak bisa login sebelum diverifikasi
        auth()->logout(); 

        // arahkan ke login dengan pesan sukses
        return redirect('/login')->with(
            'success',
            'Registration successful! Your account is awaiting admin verification.'
        );
    }
}
