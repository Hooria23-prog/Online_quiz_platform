@extends('layouts.app')

@section('content')
<style>
    body {
        background: url('{{ asset('images/education-bg.jpg') }}') no-repeat center center fixed;
        background-size: cover;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    body::before {
        content: "";
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
        z-index: -1;
    }

    .login-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 15px;
        padding: 40px 35px;
        width: 100%;
        max-width: 420px;
        color: #ffffff;
        text-align: center;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }

    .login-card h3 {
        margin-bottom: 25px;
        font-weight: 700;
        color: #fff;
        text-shadow: 0 2px 5px rgba(0, 0, 0, 0.4);
    }

    .form-control {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #fff;
        border-radius: 10px;
        padding: 10px 15px;
    }

    .form-control::placeholder {
        color: #ddd;
    }

    .btn-login {
        background-color: #007bff;
        border: none;
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        font-weight: bold;
        color: #fff;
        margin-top: 10px;
        transition: all 0.3s ease;
    }

    .btn-login:hover {
        background-color: #2e59d9;
        box-shadow: 0 0 12px #4e73df;
    }

    a {
        color: #f6c23e;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }

    label {
        float: left;
        font-weight: 500;
        color: #ddd;
        margin-bottom: 5px;
    }
</style>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="login-card">
        <h3><i class="fas fa-user-circle"></i> Login to QuizMaster</h3>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group mb-3">
                <label for="email">Email Address</label>
                <input id="email" type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    name="email" value="{{ old('email') }}" required autofocus
                    placeholder="Enter your email">
                @error('email')
                    <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="password">Password</label>
                <input id="password" type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    name="password" required
                    placeholder="Enter your password">
                @error('password')
                    <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-check mb-3 text-start">
                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                    {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">Remember Me</label>
            </div>

            <button type="submit" class="btn-login">Login</button>

            <div class="text-center mt-3">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Forgot Your Password?</a>
                @endif
            </div>

            <div class="text-center mt-2">
                <span>Don't have an account?</span>
                <a href="{{ route('register') }}">Register Now</a>
            </div>
        </form>
    </div>
</div>
@endsection
