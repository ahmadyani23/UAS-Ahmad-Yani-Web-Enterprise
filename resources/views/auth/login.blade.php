@extends('layouts.app')

@section('title', 'Login - Sleepy Panda')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endpush

@section('content')
<div class="main-content" id="mainContent">
    <div class="logo-container">
        <img src="{{ asset('logo-panda.png') }}" alt="Sleepy Panda Logo" class="panda-logo" style="width: 110px;">
    </div>

    <p class="welcome-text">
        Masuk menggunakan akun yang<br>sudah kamu daftarkan
    </p>

    @if($errors->has('error'))
        <div class="alert alert-danger">
            {{ $errors->first('error') }}
        </div>
    @endif

    @if($errors->any() && !$errors->has('error'))
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <div class="input-icon">
                <svg width="20" height="20" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%);" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 4H4C2.9 4 2.01 4.9 2.01 6L2 18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6C22 4.9 21.1 4 20 4ZM20 8L12 13L4 8V6L12 11L20 6V8Z" fill="rgba(255,255,255,0.4)"/>
                </svg>
                <input 
                    type="text" 
                    name="email" 
                    class="form-control" 
                    placeholder="Email" 
                    value="{{ old('email') }}"
                    style="padding-left: 45px;"
                >
            </div>
        </div>

        <div class="form-group">
            <div class="input-icon">
                <svg width="20" height="20" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%);" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18 8H17V6C17 3.24 14.76 1 12 1C9.24 1 7 3.24 7 6V8H6C4.9 8 4 8.9 4 10V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V10C20 8.9 19.1 8 18 8ZM12 17C10.9 17 10 16.1 10 15C10 13.9 10.9 13 12 13C13.1 13 14 13.9 14 15C14 16.1 13.1 17 12 17ZM15.1 8H8.9V6C8.9 4.29 10.29 2.9 12 2.9C13.71 2.9 15.1 4.29 15.1 6V8Z" fill="rgba(255,255,255,0.4)"/>
                </svg>
                <input 
                    type="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="Password"
                    style="padding-left: 45px;"
                >
            </div>
        </div>

        <div class="forgot-password-link">
            <a class="link-text" onclick="openForgotPasswordModal()">Lupa password?</a>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Masuk</button>
        </div>

        <div class="register-link">
            Belum memiliki akun? <a href="{{ route('register') }}" class="link-text">Daftar sekarang</a>
        </div>
    </form>
</div>

<!-- Modal Forgot Password Inside Auth Card -->
<div class="forgot-password-modal" id="forgotPasswordModal">
    <button class="modal-close" onclick="closeForgotPasswordModal()">&times;</button>
    
    <!-- Step 1: Input Email -->
    <div id="stepEmail" style="display: block;">
        <div class="modal-header">
            <h3 class="modal-title">Lupa password?</h3>
        </div>
        
        <p class="modal-description">
            Masukan email untuk menerima reset password dan<br>OTP dari email kami, gunakan email yang kami, gunakan email untuk<br>pendaftaran
        </p>

        <div id="modalAlertContainer"></div>

        <form id="forgotPasswordForm">
            @csrf
            <div class="form-group">
                <div class="input-icon">
                    <svg width="20" height="20" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%);" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 4H4C2.9 4 2.01 4.9 2.01 6L2 18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6C22 4.9 21.1 4 20 4ZM20 8L12 13L4 8V6L12 11L20 6V8Z" fill="#666666"/>
                    </svg>
                    <input 
                        type="text" 
                        name="reset_email" 
                        id="resetEmail"
                        class="form-control" 
                        placeholder="Email"
                        style="padding-left: 45px;"
                    >
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Reset Password</button>
            </div>
        </form>
    </div>

    <!-- Step 2: Input OTP -->
    <div id="stepOtp" style="display: none;">
        <div class="modal-header">
            <h3 class="modal-title">Masukkan Kode OTP</h3>
        </div>
        
        <p class="modal-description">
            Kami telah mengirimkan kode OTP 6 digit ke email Anda.<br>Masukkan kode tersebut untuk melanjutkan.
        </p>

        <div id="otpAlertContainer"></div>

        <form id="verifyOtpForm">
            @csrf
            <div class="form-group">
                <input 
                    type="text" 
                    name="otp" 
                    id="otpInput"
                    class="form-control" 
                    placeholder="Masukkan 6 digit OTP"
                    maxlength="6"
                    style="text-align: center; font-size: 18px; letter-spacing: 5px; background: #ffffff; color: #333333;"
                >
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Verifikasi OTP</button>
            </div>
        </form>
    </div>

    <!-- Step 3: Input Password Baru -->
    <div id="stepPassword" style="display: none;">
        <div class="modal-header">
            <h3 class="modal-title">Buat Password Baru</h3>
        </div>
        
        <p class="modal-description">
            Masukkan password baru Anda.<br>Password minimal 8 karakter.
        </p>

        <div id="passwordAlertContainer"></div>

        <form id="updatePasswordForm">
            @csrf
            <div class="form-group">
                <div class="input-icon">
                    <svg width="20" height="20" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%);" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 8H17V6C17 3.24 14.76 1 12 1C9.24 1 7 3.24 7 6V8H6C4.9 8 4 8.9 4 10V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V10C20 8.9 19.1 8 18 8ZM12 17C10.9 17 10 16.1 10 15C10 13.9 10.9 13 12 13C13.1 13 14 13.9 14 15C14 16.1 13.1 17 12 17ZM15.1 8H8.9V6C8.9 4.29 10.29 2.9 12 2.9C13.71 2.9 15.1 4.29 15.1 6V8Z" fill="#666666"/>
                    </svg>
                    <input 
                        type="password" 
                        name="password" 
                        id="newPassword"
                        class="form-control" 
                        placeholder="Password Baru"
                        style="padding-left: 45px;"
                    >
                </div>
            </div>

            <div class="form-group">
                <div class="input-icon">
                    <svg width="20" height="20" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%);" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 8H17V6C17 3.24 14.76 1 12 1C9.24 1 7 3.24 7 6V8H6C4.9 8 4 8.9 4 10V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V10C20 8.9 19.1 8 18 8ZM12 17C10.9 17 10 16.1 10 15C10 13.9 10.9 13 12 13C13.1 13 14 13.9 14 15C14 16.1 13.1 17 12 17ZM15.1 8H8.9V6C8.9 4.29 10.29 2.9 12 2.9C13.71 2.9 15.1 4.29 15.1 6V8Z" fill="#666666"/>
                    </svg>
                    <input 
                        type="password" 
                        name="password_confirmation" 
                        id="confirmPassword"
                        class="form-control" 
                        placeholder="Konfirmasi Password"
                        style="padding-left: 45px;"
                    >
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Ubah Password</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentStep = 'email';

function openForgotPasswordModal() {
    document.getElementById('forgotPasswordModal').classList.add('show');
    document.getElementById('mainContent').classList.add('blur');
    resetModal();
}

function closeForgotPasswordModal() {
    document.getElementById('forgotPasswordModal').classList.remove('show');
    document.getElementById('mainContent').classList.remove('blur');
    resetModal();
}

function resetModal() {
    // Reset ke step email
    document.getElementById('stepEmail').style.display = 'block';
    document.getElementById('stepOtp').style.display = 'none';
    document.getElementById('stepPassword').style.display = 'none';
    
    // Clear inputs
    document.getElementById('resetEmail').value = '';
    document.getElementById('otpInput').value = '';
    document.getElementById('newPassword').value = '';
    document.getElementById('confirmPassword').value = '';
    
    // Clear alerts
    document.getElementById('modalAlertContainer').innerHTML = '';
    document.getElementById('otpAlertContainer').innerHTML = '';
    document.getElementById('passwordAlertContainer').innerHTML = '';
}

// Step 1: Kirim Email OTP
document.getElementById('forgotPasswordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const email = document.getElementById('resetEmail').value.trim();
    const alertContainer = document.getElementById('modalAlertContainer');
    
    alertContainer.innerHTML = '';
    
    if (email === '') {
        alertContainer.innerHTML = '<div class="alert alert-danger">Email tidak boleh kosong</div>';
        return;
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alertContainer.innerHTML = '<div class="alert alert-danger">Email Anda Salah</div>';
        return;
    }
    
    fetch('{{ route("forgot.password.post") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ email: email })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alertContainer.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
            setTimeout(() => {
                // Pindah ke step OTP
                document.getElementById('stepEmail').style.display = 'none';
                document.getElementById('stepOtp').style.display = 'block';
            }, 1500);
        } else {
            alertContainer.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
        }
    })
    .catch(error => {
        alertContainer.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan. Silakan coba lagi.</div>';
    });
});

// Step 2: Verifikasi OTP
document.getElementById('verifyOtpForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const otp = document.getElementById('otpInput').value.trim();
    const alertContainer = document.getElementById('otpAlertContainer');
    
    alertContainer.innerHTML = '';
    
    if (otp === '' || otp.length !== 6) {
        alertContainer.innerHTML = '<div class="alert alert-danger">Masukkan 6 digit kode OTP</div>';
        return;
    }
    
    fetch('{{ route("verify.otp") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ otp: otp })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alertContainer.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
            setTimeout(() => {
                // Pindah ke step password
                document.getElementById('stepOtp').style.display = 'none';
                document.getElementById('stepPassword').style.display = 'block';
            }, 1500);
        } else {
            alertContainer.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
        }
    })
    .catch(error => {
        alertContainer.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan. Silakan coba lagi.</div>';
    });
});

// Step 3: Update Password
document.getElementById('updatePasswordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const password = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const alertContainer = document.getElementById('passwordAlertContainer');
    
    alertContainer.innerHTML = '';
    
    if (password === '' || confirmPassword === '') {
        alertContainer.innerHTML = '<div class="alert alert-danger">Password tidak boleh kosong</div>';
        return;
    }
    
    if (password.length < 8) {
        alertContainer.innerHTML = '<div class="alert alert-danger">Password minimal 8 karakter</div>';
        return;
    }
    
    if (password !== confirmPassword) {
        alertContainer.innerHTML = '<div class="alert alert-danger">Konfirmasi password tidak cocok</div>';
        return;
    }
    
    fetch('{{ route("update.password") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ 
            password: password,
            password_confirmation: confirmPassword
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alertContainer.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
            setTimeout(() => {
                closeForgotPasswordModal();
                // Reload halaman untuk menampilkan notifikasi
                window.location.reload();
            }, 2000);
        } else {
            alertContainer.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
        }
    })
    .catch(error => {
        alertContainer.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan. Silakan coba lagi.</div>';
    });
});
</script>
@endpush