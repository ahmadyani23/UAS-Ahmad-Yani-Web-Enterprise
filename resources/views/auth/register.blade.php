@extends('layouts.app')

@section('title', 'Daftar - Sleepy Panda')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endpush

@section('content')
<div class="logo-container">
    <img src="{{ asset('logo-panda.png') }}" alt="Sleepy Panda Logo" class="panda-logo small-logo">
</div>

<p class="register-title">
    Daftar menggunakan email yang belum pernah terdaftar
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

<form action="{{ route('register.post') }}" method="POST" id="registerForm">
    @csrf
    
    <div class="form-group">
        <div class="input-icon">
            <svg width="20" height="20" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%);" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M20 4H4C2.9 4 2.01 4.9 2.01 6L2 18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6C22 4.9 21.1 4 20 4ZM20 8L12 13L4 8V6L12 11L20 6V8Z" fill="rgba(255,255,255,0.4)"/>
            </svg>
            <input 
                type="text" 
                name="email" 
                id="emailInput"
                class="form-control" 
                placeholder="user@domain.com" 
                value="{{ old('email') }}"
                style="padding-left: 45px;"
            >
        </div>
        <div class="validation-message" id="emailError"></div>
    </div>

    <div class="form-group">
        <div class="input-icon">
            <svg width="20" height="20" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%);" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M18 8H17V6C17 3.24 14.76 1 12 1C9.24 1 7 3.24 7 6V8H6C4.9 8 4 8.9 4 10V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V10C20 8.9 19.1 8 18 8ZM12 17C10.9 17 10 16.1 10 15C10 13.9 10.9 13 12 13C13.1 13 14 13.9 14 15C14 16.1 13.1 17 12 17ZM15.1 8H8.9V6C8.9 4.29 10.29 2.9 12 2.9C13.71 2.9 15.1 4.29 15.1 6V8Z" fill="rgba(255,255,255,0.4)"/>
            </svg>
            <input 
                type="password" 
                name="password" 
                id="passwordInput"
                class="form-control" 
                placeholder="Password"
                style="padding-left: 45px;"
            >
        </div>
        <div class="validation-message" id="passwordError"></div>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary" id="submitBtn" disabled>Daftar</button>
    </div>

    <div class="login-link">
        Sudah memiliki akun? <a href="{{ route('login') }}" class="link-text">Masuk sekarang</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const emailInput = document.getElementById('emailInput');
    const passwordInput = document.getElementById('passwordInput');
    const submitBtn = document.getElementById('submitBtn');
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');
    
    // Domain yang tidak diperbolehkan
    const invalidDomains = ['ganteng.com', 'test.com'];
    
    // Fungsi validasi email
    function validateEmail() {
        const email = emailInput.value.trim();
        
        if (email === '') {
            emailError.textContent = '';
            emailError.classList.remove('show');
            emailInput.classList.remove('invalid');
            return false;
        }
        
        // Cek format email
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            emailError.textContent = 'Username/password incorrect';
            emailError.classList.add('show');
            emailInput.classList.add('invalid');
            return false;
        }
        
        // Cek domain
        const domain = email.split('@')[1];
        if (invalidDomains.includes(domain)) {
            emailError.textContent = 'Username/password incorrect';
            emailError.classList.add('show');
            emailInput.classList.add('invalid');
            return false;
        }
        
        emailError.textContent = '';
        emailError.classList.remove('show');
        emailInput.classList.remove('invalid');
        return true;
    }
    
    // Fungsi validasi password
    function validatePassword() {
        const password = passwordInput.value;
        
        if (password === '') {
            passwordError.textContent = '';
            passwordError.classList.remove('show');
            passwordInput.classList.remove('invalid');
            return false;
        }
        
        if (password.length < 8) {
            passwordError.textContent = 'Password harus minimal 8 karakter';
            passwordError.classList.add('show');
            passwordInput.classList.add('invalid');
            return false;
        }
        
        passwordError.textContent = '';
        passwordError.classList.remove('show');
        passwordInput.classList.remove('invalid');
        return true;
    }
    
    // Fungsi untuk mengecek semua validasi
    function checkFormValidity() {
        const emailValid = validateEmail();
        const passwordValid = validatePassword();
        
        // Enable/disable tombol submit
        if (emailValid && passwordValid) {
            submitBtn.disabled = false;
        } else {
            submitBtn.disabled = true;
        }
    }
    
    // Event listener untuk real-time validation
    emailInput.addEventListener('input', checkFormValidity);
    emailInput.addEventListener('blur', checkFormValidity);
    passwordInput.addEventListener('input', checkFormValidity);
    passwordInput.addEventListener('blur', checkFormValidity);
    
    // Validasi saat form submit
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        if (!validateEmail() || !validatePassword()) {
            e.preventDefault();
        }
    });
});
</script>
@endpush