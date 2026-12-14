<?php

namespace App\Http\Controllers;

use App\Models\User;
use Closure;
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
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email        = mb_strtolower(trim((string) $request->input('email')));
        $password     = (string) $request->input('password');
        $remember     = $request->boolean('remember');
        $expectedRole = $request->input('expected_role');

        // Satu email boleh punya akun customer dan akun kurir,
        // jadi ambil semua akun beremail sama yang passwordnya cocok.
        $akunCocok = User::whereRaw('LOWER(email) = ?', [$email])
            ->get()
            ->filter(fn (User $u) => Hash::check($password, $u->password))
            ->values();

        if ($akunCocok->isEmpty()) {
            return back()
                ->withInput($request->only('email', 'expected_role'))
                ->withErrors(['email' => 'Email atau password tidak sesuai.']);
        }

        if ($expectedRole) {
            // Pilih akun yang rolenya sama dengan halaman login yang dibuka
            $user = $akunCocok->first(
                fn (User $u) => $this->normalisasiRole($u->role) === $this->normalisasiRole($expectedRole)
            );

            if (!$user) {
                return back()
                    ->withInput($request->only('email', 'expected_role'))
                    ->withErrors(['email' => 'Akun ini terdaftar sebagai "' . $akunCocok->first()->role . '", silakan login melalui role yang sesuai.']);
            }
        } elseif ($akunCocok->count() > 1) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email ini terdaftar untuk lebih dari satu role. Silakan login lewat halaman pilih role.']);
        } else {
            $user = $akunCocok->first();
        }

        Auth::login($user, $remember);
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
        $this->rapikanEmail($request);

        $validated = $request->validate([
            'username'   => ['required', 'string', 'max:50', 'unique:users,username'],
            'email'      => ['required', 'email', 'max:50', $this->aturanEmail('customer')],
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
            'point'        => 0,
            'food_saved'   => 0,
            'nama_resto'   => null,
            'alamat_resto' => null,
            'rating'       => null,
            'gambar'       => null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/customer-home');
    }

    public function registerFnbOwner(Request $request)
    {
        $this->rapikanEmail($request);

        $validated = $request->validate([
            'username'           => ['required', 'string', 'max:50', 'unique:users,username'],
            'email'              => ['required', 'email', 'max:50', $this->aturanEmail('fnb-owner')],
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
            'point'              => 0,
            'food_saved'         => 0,
            'rating'             => 0.0,
            'gambar'             => null,
            'alamat'             => null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/fnb-owner');
    }

    public function registerCourrier(Request $request)
    {
        $this->rapikanEmail($request);

        $validated = $request->validate([
            'username'      => ['required', 'string', 'max:50', 'unique:users,username'],
            'email'         => ['required', 'email', 'max:50', $this->aturanEmail('courrier')],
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

    // 'courier' dan 'courrier' dianggap role yang sama
    private function normalisasiRole(?string $role): ?string
    {
        return $role === 'courier' ? 'courrier' : $role;
    }

    // Email disimpan huruf kecil tanpa spasi, supaya Budi@x.com dan budi@x.com dianggap sama
    private function rapikanEmail(Request $request): void
    {
        $request->merge([
            'email' => mb_strtolower(trim((string) $request->input('email'))),
        ]);
    }

    /**
     * Aturan email saat daftar:
     * - customer dan kurir boleh memakai email yang sama, tetapi tiap role hanya satu akun
     * - pemilik restoran (fnb-owner) harus memakai email yang belum dipakai role mana pun
     *   dan emailnya tidak boleh dipakai role lain
     */
    private function aturanEmail(string $roleBaru): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($roleBaru) {
            $akunAda = User::whereRaw('LOWER(email) = ?', [mb_strtolower((string) $value)])->get();

            foreach ($akunAda as $akun) {
                $roleAda = $this->normalisasiRole($akun->role);

                if ($roleAda === 'fnb-owner') {
                    $fail('Email ini sudah terdaftar sebagai pemilik restoran dan tidak bisa dipakai untuk role lain.');
                    return;
                }

                if ($roleBaru === 'fnb-owner') {
                    $fail('Email ini sudah dipakai role lain. Pemilik restoran harus memakai email yang belum terdaftar.');
                    return;
                }

                if ($roleAda === $this->normalisasiRole($roleBaru)) {
                    $fail('Email ini sudah terdaftar untuk role ini.');
                    return;
                }
            }
        };
    }
}
