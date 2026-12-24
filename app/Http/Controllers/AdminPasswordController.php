<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\User;
use App\Models\AuditTrail;

class AdminPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. Menampilkan halaman lupa password
    |--------------------------------------------------------------------------
    */

    public function showForgotPasswordForm()
    {
        return view('admin.auth.reset-password', [
            'mode' => 'forgot'
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | 2. Memproses permintaan reset password
    |--------------------------------------------------------------------------
    */

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        // Cari akun khusus admin dan super admin
        $user = User::where('email', $request->email)
            ->whereIn('role', ['super_admin', 'admin'])
            ->first();

        // Kirim tautan reset password
if ($user) {

    $status = Password::sendResetLink([
        'email' => $user->email
    ]);


    // Catat hanya apabila pengiriman berhasil
    if ($status === Password::RESET_LINK_SENT) {

        AuditTrail::log(
            'request_password_reset',
            'auth',
            'Permintaan tautan reset password berhasil dikirim.',
            User::class,
            (int) $user->getKey(),
            [
                // Digunakan helper untuk mengisi user_id
                // ketika pengguna belum login
                'user_id' => $user->getKey(),
            ],
            $user->name,
            AuditTrail::CATEGORY_ACTIVITY_LOG
        );
    }
}

        // Pesan dibuat sama untuk semua kondisi
        return back()->with(
            'status',
            'Jika email terdaftar, tautan reset password akan dikirim. Silakan periksa email Anda.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 3. Menampilkan halaman pembuatan password baru
    |--------------------------------------------------------------------------
    */

    public function showResetPasswordForm(Request $request, $token)
    {
        return view('admin.auth.reset-password', [
            'mode' => 'reset',
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | 4. Menyimpan password baru
    |--------------------------------------------------------------------------
    */

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:12|max:64|confirmed',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 12 karakter.',
            'password.max' => 'Password maksimal 64 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        // Pastikan akun merupakan admin atau super admin
        $user = User::where('email', $request->email)
            ->whereIn('role', ['super_admin', 'admin'])
            ->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Akun administrator tidak ditemukan.'
            ]);
        }

        // Data untuk validasi token Laravel
        $credentials = $request->only(
            'email',
            'password',
            'password_confirmation',
            'token'
        );

        // Validasi token dan perbarui password
        $status = Password::reset(
            $credentials,

            function ($user, $password) {

    // Perbarui password
    $user->forceFill([
        'password' => Hash::make($password),
        'remember_token' => Str::random(60),
    ])->save();


    // CATAT RESET PASSWORD BERHASIL
    AuditTrail::log(
        'reset_password',
        'auth',
        'Pengguna berhasil memperbarui password akun.',
        User::class,
        (int) $user->getKey(),
        [
            'user_id' => $user->getKey(),
        ],
        $user->name,
        AuditTrail::CATEGORY_ACTIVITY_LOG
    );


    // Event bawaan Laravel
    event(new PasswordReset($user));
}
        );

        // Jika berhasil
        if ($status === Password::PASSWORD_RESET) {

            return redirect()
                ->route('login')
                ->with(
                    'status',
                    'Password berhasil diperbarui. Silakan login kembali.'
                );
        }

        // Jika token salah atau kedaluwarsa
        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Tautan reset tidak valid atau sudah kedaluwarsa. Silakan ajukan tautan baru.'
            ]);
    }
}
