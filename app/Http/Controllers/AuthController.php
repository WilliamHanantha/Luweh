<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        $selectedRole = $request->query('role');
        return view('login.login', compact('selectedRole'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (!Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'expected_role'))
                ->withErrors(['email' => 'Email atau password tidak sesuai.']);
        }

        $user = Auth::user();
        $expectedRole = $request->input('expected_role');

        if ($expectedRole) {
            $normUser = $user->role === 'courier' ? 'courrier' : $user->role;
            $normExpected = $expectedRole === 'courier' ? 'courrier' : $expectedRole;

            if ($normUser !== $normExpected) {
                Auth::logout();
                return back()
                    ->withInput($request->only('email', 'expected_role'))
                    ->withErrors(['email' => 'Akun ini terdaftar sebagai "' . $user->role . '", silakan login melalui role yang sesuai.']);
            }
        }

        $request->session()->regenerate();

        return redirect()->intended($this->redirectPathForRole($user->role));
    }

    public function showSignupCustomer()
    {
        return view('signup.customer');
    }

    public function showSignupFnbOwner()
    {
        return view('signup.fnb-owner');
    }

    public function showSignupCourrier()
    {
        return view('signup.courrier');
    }

    public function registerCustomer(Request $request)
    {
        $validated = $request->validate([
            'username'   => ['required', 'string', 'max:50', 'unique:users,username'],
            'email'      => ['required', 'email', 'max:50', 'unique:users,email'],
            'alamat'     => ['required', 'string', 'max:100'],
            'latitude'   => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'  => ['nullable', 'numeric', 'between:-180,180'],
            'no_telepon' => ['nullable', 'string', 'max:50'],
            'password'   => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name'         => $validated['username'],
            'username'     => $validated['username'],
            'email'        => $validated['email'],
            'no_telepon'   => $validated['no_telepon'] ?? null,
            'password'     => Hash::make($validated['password']),
            'role'         => 'customer',
            'alamat'       => $validated['alamat'],
            'latitude'     => $validated['latitude'] ?? null,
            'longitude'    => $validated['longitude'] ?? null,
            'point'        => null,
            'food_saved'   => 0,
            'nama_resto'   => null,
            'alamat_resto' => null,
            'rating'       => null,
            'gambar'       => null,
            'vehicle_type' => null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/customer-home');
    }

    public function registerFnbOwner(Request $request)
    {
        $validated = $request->validate([
            'username'           => ['required', 'string', 'max:50', 'unique:users,username'],
            'email'              => ['required', 'email', 'max:50', 'unique:users,email'],
            'nama_resto'         => ['required', 'string', 'max:50'],
            'alamat_resto'       => ['required', 'string', 'max:100'],
            'latitude'           => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'          => ['nullable', 'numeric', 'between:-180,180'],
            'no_telepon'         => ['nullable', 'string', 'max:50'],
            'password'           => ['required', 'string', 'min:6', 'confirmed'],
            'setuju_tukar_point' => ['accepted'],
        ]);

        $user = User::create([
            'name'               => $validated['username'],
            'username'           => $validated['username'],
            'email'              => $validated['email'],
            'no_telepon'         => $validated['no_telepon'] ?? null,
            'password'           => Hash::make($validated['password']),
            'role'               => 'fnb-owner',
            'nama_resto'         => $validated['nama_resto'],
            'alamat_resto'       => $validated['alamat_resto'],
            'latitude'           => $validated['latitude'] ?? null,
            'longitude'          => $validated['longitude'] ?? null,
            'setuju_tukar_point' => true,
            'point'              => null,
            'food_saved'         => null,
            'rating'             => 0.0,
            'gambar'             => null,
            'alamat'             => null,
            'vehicle_type'       => null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/fnb-owner');
    }

    public function registerCourrier(Request $request)
    {
        $validated = $request->validate([
            'username'      => ['required', 'string', 'max:50', 'unique:users,username'],
            'email'         => ['required', 'email', 'max:50', 'unique:users,email'],
            'vehicle_type'  => ['required', 'string', 'max:30'],
            'no_telepon'    => ['nullable', 'string', 'max:50'],
            'password'      => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name'         => $validated['username'],
            'username'     => $validated['username'],
            'email'        => $validated['email'],
            'no_telepon'   => $validated['no_telepon'] ?? null,
            'password'     => Hash::make($validated['password']),
            'role'         => 'courrier',
            'vehicle_type' => $validated['vehicle_type'],
            'point'        => 0,
            'food_saved'   => 0,
            'nama_resto'   => null,
            'alamat_resto' => null,
            'rating'       => null,
            'gambar'       => null,
            'alamat'       => null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/courier');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('option');
    }

    private function redirectPathForRole(string $role): string
    {
        return match ($role) {
            'fnb-owner'           => '/fnb-owner',
            'courrier', 'courier' => '/courier',
            default               => '/customer-home',
        };
    }
}
