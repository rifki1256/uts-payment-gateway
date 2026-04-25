<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /* ================= LOGIN ================= */

    public function login()
    {
        return view('auth.login');
    }

    public function loginProcess(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->route('afterlogin');
        }

        return back()->with('error', 'Email atau password salah');
    }

    /* ================= REGISTER ================= */

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:user,email',
            'password' => 'required|min:6'
        ]);

        User::create([
            'nama_pelanggan' => $request->name,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil');
    }

    /* ================= EDIT AKUN ================= */
    // Email & Password

    public function editAkun()
    {
        return view('layouts.EditAkun');
    }

    public function updateAkun(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:user,email,' . Auth::id() . ',id_user',
            'password' => 'nullable|min:6',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('profile')
            ->with('success', 'Akun berhasil diperbarui');
    }

    /* ================= EDIT PROFIL ================= */
    // Nama & Foto

    public function editProfil()
    {
        return view('layouts.EditProfile');
    }

   public function updateProfil(Request $request)
{
    $request->validate([
        'nama_pelanggan' => 'required|string|max:100',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    /** @var \App\Models\User $user */
    $user = Auth::user();

    $user->nama_pelanggan = $request->nama_pelanggan;

    if ($request->hasFile('foto')) {
        $file = $request->file('foto');
        $namaFile = 'profil_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images_profil'), $namaFile);
        $user->foto = $namaFile;
    }

    $user->save();

    return redirect()->route('profile')
        ->with('success', 'Profil berhasil diperbarui');
}

    /* ================= EDIT DETAIL AKUN ================= */
    public function editDetailAkun()
{
    return view('layouts.edit-detail-akun');
}
    public function updateDetailAkun(Request $request)
{
    $request->validate([
        'nama_depan'     => 'required|string|max:50',
        'nama_belakang'  => 'required|string|max:50',
        'tanggal_lahir'  => 'nullable|date',
        'jenis_kelamin'  => 'nullable|in:Laki Laki,Perempuan',
    ]);

    /** @var User $user */
    $user = Auth::user();

    $user->nama_depan    = $request->nama_depan;
    $user->nama_belakang = $request->nama_belakang;
    $user->tanggal_lahir = $request->tanggal_lahir;
    $user->jenis_kelamin = $request->jenis_kelamin;

    $user->save(); 

    return redirect()->route('profile')
        ->with('success', 'Detail akun berhasil diperbarui');
}

    public function editAlamat()
    {
        return view('layouts.edit_alamat');
    }

    public function updateAlamat(Request $request)
{
    $request->validate([
        'alamat'          => 'required|string|max:255',
        'no_hp'           => 'required|string|max:20',
        'provinsi_kota'   => 'required|string|max:100',
        'jalan'           => 'required|string|max:150',
        'detail_alamat'   => 'nullable|string|max:255',
    ]);

    /** @var User $user */
    $user = Auth::user();

    $user->alamat         = $request->alamat;
    $user->no_hp          = $request->no_hp;
    $user->provinsi_kota  = $request->provinsi_kota;
    $user->jalan          = $request->jalan;
    $user->detail_alamat  = $request->detail_alamat;

    $user->save();

    return redirect()->route('profile')
        ->with('success', 'Alamat pengiriman berhasil diperbarui');
}

    /* ================= LOGOUT ================= */

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}