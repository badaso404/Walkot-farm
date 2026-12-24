<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\TanamanDetail;
use App\Models\User;
use App\Models\AuditTrail;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;


class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | KODE LOGIN FRONTEND (TETAP)
    |--------------------------------------------------------------------------
    */

    public function get_footer_data() {
        $footer['kegiatan'] = Kegiatan::orderByDesc('tanggal')->limit(3)->get();
        $footer['tanaman'] = TanamanDetail::inRandomOrder()->limit(8)->get();
        return $footer;
    }

    public function login() {
        $footer = $this->get_footer_data();
        return view("front.auth.main", [
            'jenis_page' => 'Login',
            'footerkegiatan' => $footer['kegiatan'],
            'footertanaman' => $footer['tanaman']
        ]);
    }

    public function logout(Request $request)
{
    $user = Auth::user();

    $userName = $user ? $user->name : null;

    $userId = $user
        ? (int) $user->getKey()
        : null;

    AuditTrail::log(
        'logout',
        'auth',
        'Pengguna berhasil logout dari website.',
        User::class,
        $userId,
        [],
        $userName,
        AuditTrail::CATEGORY_ACTIVITY_LOG
    );

    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('login')
        ->with('status', 'Anda berhasil logout.');
}

    

    /*
    |--------------------------------------------------------------------------
    | LOGIN ADMIN WALKOT FARM
    |--------------------------------------------------------------------------
    */

    // Menampilkan halaman login admin
    
    public function adminLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }


    // Memproses login admin dan super admin
    public function authenticateAdmin(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = trim($request->login);

        // Mencari akun berdasarkan username atau email
        $user = User::where(function ($query) use ($login) {
            $query->where('username', $login)
                  ->orWhere('email', $login);
        })->first();

        // Memeriksa username/email dan password
        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'login' => 'Username/email atau password tidak sesuai.'
            ]);
        }

        // Memeriksa hak akses
        if (!in_array($user->role, ['super_admin', 'admin'], true)) {
            throw ValidationException::withMessages([
                'login' => 'Anda tidak memiliki akses ke dashboard admin.'
            ]);
        }

        // Login pengguna
Auth::login($user, $request->boolean('remember'));

// Regenerasi session
$request->session()->regenerate();

// CATAT LOGIN BERHASIL
AuditTrail::log(
    'login',
    'auth',
    'Pengguna berhasil login ke dashboard admin.',
    User::class,
    (int) $user->getKey(),
    [],
    $user->name,
    AuditTrail::CATEGORY_ACTIVITY_LOG
);

        // Menuju dashboard
        return redirect()->intended(route('admin.dashboard'));
    }


    /*
    |--------------------------------------------------------------------------
    | LOGOUT ADMIN WALKOT FARM
    |--------------------------------------------------------------------------
    */

    public function adminLogout(Request $request)
{
    // Ambil informasi pengguna sebelum logout
    $user = Auth::user();

    $userName = $user ? $user->name : null;

    $userId = $user
        ? (int) $user->getKey()
        : null;


    // CATAT LOG SEBELUM AUTH::LOGOUT
    AuditTrail::log(
        'logout',
        'auth',
        'Pengguna berhasil logout dari dashboard admin.',
        User::class,
        $userId,
        [],
        $userName,
        AuditTrail::CATEGORY_ACTIVITY_LOG
    );


    // Mengakhiri sesi autentikasi
    Auth::logout();


    // Menghapus session
    $request->session()->invalidate();


    // Membuat token CSRF baru
    $request->session()->regenerateToken();


    // Kembali ke halaman login
    return redirect()->route('admin.login')
        ->with('success', 'Anda berhasil logout.');
}

}    