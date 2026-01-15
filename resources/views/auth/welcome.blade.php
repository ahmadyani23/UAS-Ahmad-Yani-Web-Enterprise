@extends('layouts.app')

@section('title', 'Welcome - Sleepy Panda')

@section('content')
<div class="logo-container">
    <img src="{{ asset('logo-panda.png') }}" alt="Sleepy Panda Logo" class="panda-logo">
    <h1 class="logo-text">Sleepy Panda</h1>
</div>

<p class="welcome-text">
    Mulai dengan masuk atau mendaftar untuk melihat aneka tidur mu
</p>

<div class="form-group">
    <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
</div>

<div class="form-group">
    <a href="{{ route('register') }}" class="btn btn-outline">Daftar</a>
</div>
@endsection