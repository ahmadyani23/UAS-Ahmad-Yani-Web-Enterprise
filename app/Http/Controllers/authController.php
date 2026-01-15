<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Menampilkan halaman welcome
    public function welcome()
    {
        return view('auth.welcome');
    }

    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses login dengan validasi custom
    public function login(Request $request)
    {
        // Validasi input tidak boleh kosong
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'Email tidak boleh kosong',
            'password.required' => 'Password tidak boleh kosong',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $email = $request->email;
        $password = $request->password;

        // Validasi format email dan domain
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()
                ->withErrors(['error' => 'Username/password incorrect'])
                ->withInput();
        }

        // Validasi domain email (tidak boleh @ganteng.com atau domain tidak valid)
        $domain = substr(strrchr($email, "@"), 1);
        $invalidDomains = ['ganteng.com', 'test.com']; // Tambahkan domain yang tidak valid
        
        if (in_array($domain, $invalidDomains)) {
            return redirect()->back()
                ->withErrors(['error' => 'Username/password incorrect'])
                ->withInput();
        }

        // Validasi panjang password minimal 8 karakter
        if (strlen($password) < 8) {
            return redirect()->back()
                ->withErrors(['error' => 'Username/password incorrect'])
                ->withInput();
        }

        // Coba login
        $credentials = [
            'email' => $email,
            'password' => $password
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        // Jika kredensial tidak cocok
        return redirect()->back()
            ->withErrors(['error' => 'Username/password incorrect'])
            ->withInput();
    }

    // Menampilkan halaman forgot password
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // Proses forgot password dengan SMTP
    public function forgotPassword(Request $request)
    {
        $email = $request->input('email');

        // Validasi email tidak boleh kosong
        if (empty($email)) {
            return response()->json([
                'success' => false,
                'message' => 'Email tidak boleh kosong'
            ]);
        }

        // Validasi format email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'success' => false,
                'message' => 'Email Anda Salah'
            ]);
        }

        // Cek apakah email terdaftar
        $user = \App\Models\User::where('email', $email)->first();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Email tidak terdaftar'
            ]);
        }

        // Generate OTP (6 digit)
        $otp = rand(100000, 999999);
        
        // Simpan OTP ke session
        session(['reset_otp' => $otp, 'reset_email' => $email, 'otp_time' => time()]);

        try {
            // Kirim email dengan OTP
            \Illuminate\Support\Facades\Mail::raw(
                "Halo {$user->name},\n\n" .
                "Anda menerima email ini karena kami menerima permintaan reset password untuk akun Anda.\n\n" .
                "Kode OTP Anda: {$otp}\n" .
                "Kode ini berlaku selama 15 menit.\n\n" .
                "Masukkan kode OTP di halaman reset password untuk melanjutkan.\n\n" .
                "Jika Anda tidak melakukan permintaan ini, abaikan email ini.\n\n" .
                "Terima kasih,\n" .
                "Tim Sleepy Panda",
                function($message) use ($user) {
                    $message->to($user->email);
                    $message->subject('Kode OTP Reset Password - Sleepy Panda');
                }
            );

            return response()->json([
                'success' => true,
                'message' => 'Kode OTP telah dikirim ke email Anda. Silakan cek inbox.',
                'step' => 'otp'
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Email Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim email. Pastikan konfigurasi SMTP sudah benar.'
            ]);
        }
    }

    // Verifikasi OTP
    public function verifyOtp(Request $request)
    {
        $otp = $request->input('otp');
        $sessionOtp = session('reset_otp');
        $otpTime = session('otp_time');

        // Cek apakah OTP expired (15 menit)
        if (!$otpTime || (time() - $otpTime) > 900) {
            return response()->json([
                'success' => false,
                'message' => 'Kode OTP telah kadaluarsa. Silakan minta kode baru.'
            ]);
        }

        // Validasi OTP
        if ($otp != $sessionOtp) {
            return response()->json([
                'success' => false,
                'message' => 'Kode OTP salah. Silakan coba lagi.'
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kode OTP benar. Silakan masukkan password baru.',
            'step' => 'password'
        ]);
    }

    // Update password baru
    public function updatePassword(Request $request)
    {
        $email = session('reset_email');
        $password = $request->input('password');
        $passwordConfirm = $request->input('password_confirmation');

        // Validasi password
        if (empty($password) || empty($passwordConfirm)) {
            return response()->json([
                'success' => false,
                'message' => 'Password tidak boleh kosong'
            ]);
        }

        if (strlen($password) < 8) {
            return response()->json([
                'success' => false,
                'message' => 'Password minimal 8 karakter'
            ]);
        }

        if ($password !== $passwordConfirm) {
            return response()->json([
                'success' => false,
                'message' => 'Konfirmasi password tidak cocok'
            ]);
        }

        // Update password
        $user = \App\Models\User::where('email', $email)->first();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ]);
        }

        $user->password = \Illuminate\Support\Facades\Hash::make($password);
        $user->save();

        // Hapus session OTP
        session()->forget(['reset_otp', 'reset_email', 'otp_time']);

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah! Silakan login dengan password baru.'
        ]);
    }

    // Menampilkan halaman register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Proses registrasi dengan validasi custom
    public function register(Request $request)
    {
        // Validasi input tidak boleh kosong
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'Email tidak boleh kosong',
            'password.required' => 'Password tidak boleh kosong',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $email = $request->email;
        $password = $request->password;

        // Validasi format email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()
                ->withErrors(['error' => 'Username/password incorrect'])
                ->withInput();
        }

        // Validasi domain email (tidak boleh @ganteng.com atau domain tidak valid)
        $domain = substr(strrchr($email, "@"), 1);
        $invalidDomains = ['ganteng.com', 'test.com'];
        
        if (in_array($domain, $invalidDomains)) {
            return redirect()->back()
                ->withErrors(['error' => 'Username/password incorrect'])
                ->withInput();
        }

        // Validasi panjang password minimal 8 karakter
        if (strlen($password) < 8) {
            return redirect()->back()
                ->withErrors(['error' => 'Password harus minimal 8 karakter'])
                ->withInput();
        }

        // Cek apakah email sudah terdaftar
        if (\App\Models\User::where('email', $email)->exists()) {
            return redirect()->back()
                ->withErrors(['error' => 'Email sudah terdaftar'])
                ->withInput();
        }

        // Buat user baru
        $user = \App\Models\User::create([
            'name' => explode('@', $email)[0], // Ambil nama dari email
            'email' => $email,
            'password' => \Illuminate\Support\Facades\Hash::make($password),
        ]);

        // Auto login setelah registrasi
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil!');
    }

    // Dashboard setelah login
    public function dashboard()
    {
        return view('dashboard.index');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('welcome');
    }
}