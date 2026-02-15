@extends('layouts.app')

@section('style-page')
<style>

/* Fullscreen background */
body {
    background: linear-gradient(135deg, #667eea, #764ba2);
}

/* Center container */
.login-wrapper {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Glass Card */
.login-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    border-radius: 25px;
    padding: 40px;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    color: rgb(201, 71, 177);
}

/* Title */
.login-title {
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
.btn-login {
    width: 100%;
    border-radius: 50px;
    padding: 12px;
    border: none;
    background: rgb(88, 69, 121);
    color: rgb(201, 71, 177);
    font-weight: 600;
    transition: 0.3s ease;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}

/* Remember */
.form-check-label {
    color: white;
}

/* Link */
.login-link {
    color: white;
    font-size: 14px;
}

.login-link:hover {
    text-decoration: underline;
}

</style>
@endsection


@section('content')

<div class="login-wrapper">

    <div class="login-card">

        <h3 class="login-title">🔐 Login Sistem</h3>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <input id="email" type="email"
                class="form-control form-control-modern @error('email') is-invalid @enderror"
                name="email"
                value="{{ old('email') }}"
                placeholder="Email Address"
                required autofocus>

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


            <div class="form-check mb-3 mt-2">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">
                    Remember Me
                </label>
            </div>

            <button type="submit" class="btn-login">
                Login
            </button>

            @if (Route::has('password.request'))
                <div class="text-center mt-3">
                    <a class="login-link" href="{{ route('password.request') }}">
                        Forgot Your Password?
                    </a>
                </div>
            @endif

        </form>

    </div>

</div>

@endsection
