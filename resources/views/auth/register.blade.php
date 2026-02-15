@extends('layouts.app')

@section('style-page')
<style>

/* Fullscreen background */
body {
    background: linear-gradient(135deg, #11998e, #38ef7d);
}

/* Center wrapper */
.register-wrapper {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Glass Card */
.register-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    border-radius: 25px;
    padding: 40px;
    width: 100%;
    max-width: 450px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    color: rgb(201, 71, 177);
}

/* Title */
.register-title {
    font-weight: 600;
    margin-bottom: 30px;
    text-align: center;
}

/* Input */
.form-control-modern {
    border-radius: 50px;
    padding: 12px 20px;
    border: none;
    margin-bottom: 15px;
}

.form-control-modern:focus {
    box-shadow: 0 0 0 3px rgba(255,255,255,0.4);
}

/* Button */
.btn-register {
    width: 100%;
    border-radius: 50px;
    padding: 12px;
    border: none;
    background: rgb(201, 71, 177);
    color: #eaebeb;
    font-weight: 600;
    transition: 0.3s ease;
}

.btn-register:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}

/* Link */
.auth-link {
    color: rgb(201, 71, 177);
    font-size: 14px;
}

.auth-link:hover {
    text-decoration: underline;
}

</style>
@endsection


@section('content')

<div class="register-wrapper">

    <div class="register-card">

        <h3 class="register-title">📝 Buat Akun Baru</h3>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <input id="name" type="text"
                class="form-control form-control-modern @error('name') is-invalid @enderror"
                name="name"
                value="{{ old('name') }}"
                placeholder="Nama Lengkap"
                required autofocus>

            @error('name')
                <small class="text-warning">{{ $message }}</small>
            @enderror


            <input id="email" type="email"
                class="form-control form-control-modern @error('email') is-invalid @enderror"
                name="email"
                value="{{ old('email') }}"
                placeholder="Email Address"
                required>

            @error('email')
                <small class="text-warning">{{ $message }}</small>
            @enderror


            <input id="password" type="password"
                class="form-control form-control-modern @error('password') is-invalid @enderror"
                name="password"
                placeholder="Password"
                required>

            @error('password')
                <small class="text-warning">{{ $message }}</small>
            @enderror


            <input id="password-confirm" type="password"
                class="form-control form-control-modern"
                name="password_confirmation"
                placeholder="Konfirmasi Password"
                required>


            <button type="submit" class="btn-register mt-3">
                Register
            </button>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="auth-link">
                    Sudah punya akun? Login
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
