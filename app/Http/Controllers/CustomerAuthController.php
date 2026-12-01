<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

// Login & register PELANGGAN (guard "customer"), terpisah dari login admin (tabel users)
class CustomerAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('shop.index');
        }

        return view('shop.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::guard('customer')->attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('shop.index'));
    }

    public function showRegister()
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('shop.index');
        }

        return view('shop.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255'],
            'phone'    => ['required', 'string', 'max:30'],
            'address'  => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $customer = Customer::where('email', $data['email'])->first();

        if ($customer) {
            // Sudah punya password -> akun sudah aktif
            if ($customer->password) {
                throw ValidationException::withMessages([
                    'email' => 'Email sudah terdaftar. Silakan masuk.',
                ]);
            }

            // Customer lama tanpa password (dibuat admin / order sebelumnya):
            // boleh "mengaktifkan" akun hanya jika nomor telepon sama.
            if ($customer->phone !== $data['phone']) {
                throw ValidationException::withMessages([
                    'email' => 'Email ini sudah ada di data kami. Isi nomor telepon yang sama dengan data lama untuk mengaktifkan akun.',
                ]);
            }

            $customer->update(['password' => Hash::make($data['password'])]);
        } else {
            $customer = Customer::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'phone'    => $data['phone'],
                'address'  => $data['address'],
                'password' => Hash::make($data['password']),
            ]);
        }

        Auth::guard('customer')->login($customer);
        $request->session()->regenerate();

        return redirect()->route('shop.index')->with('success', 'Pendaftaran berhasil. Selamat datang, ' . $customer->name . '!');
    }

    public function logout(Request $request)
    {
        // Jangan invalidate session penuh, supaya login admin di browser yang sama tidak ikut keluar
        Auth::guard('customer')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('shop.index')->with('success', 'Anda sudah keluar.');
    }
}
