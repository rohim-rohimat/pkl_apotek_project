@extends('layouts.app')

@section('content')
<style>
    body {
        background: #fdf1f5;
    }
    .login-container {
        min-height: 90vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-card {
        display: flex;
        width: 900px;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }
    .login-form {
        flex: 1;
        padding: 40px;
    }
    .login-form h2 {
        font-weight: bold;
        margin-bottom: 30px;
        color: #d63384;
    }
    .login-form .btn-pink {
        background-color: #d63384;
        border-color: #d63384;
        color: white;
    }
    .login-form .btn-pink:hover {
        background-color: #c12875;
        border-color: #c12875;
    }
    .login-image {
        flex: 1;
        background: #fce4ec;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-image img {
        width: 80%;
    }
    .form-label {
        font-weight: 500;
    }
    .link-custom {
        color: #d63384;
        text-decoration: none;
    }
    .link-custom:hover {
        text-decoration: underline;
    }
    /* cursor pointer di ikon */
    #togglePassword {
        cursor: pointer;
    }
</style>

<div class="container login-container">
    <div class="login-card">
        <div class="login-form">
            <h2><strong>ApotekKu</strong><br>Login</h2>

            {{-- Pesan sukses/error --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                        name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                {{-- Input Password dengan ikon toggle --}}
                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <div class="input-group">
                        <input id="password" type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            name="password" required autocomplete="current-password">
                        <span class="input-group-text" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    @error('password')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3 form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                        {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">
                        {{ __('Remember Me') }}
                    </label>
                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-pink w-100">
                        {{ __('Login') }}
                    </button>
                </div>

                <div class="mb-2 text-center">
                    @if (Route::has('password.request'))
                        <a class="link-custom" href="{{ route('password.request') }}">
                            {{ __('Forgot Your Password?') }}
                        </a>
                    @endif
                </div>

                <div class="text-center">
                    <span>{{ __("Don't have an account?") }}</span>
                    <a href="{{ route('register') }}" class="link-custom">{{ __('Register') }}</a>
                </div>
            </form>
        </div>
        <div class="login-image">
            <img src="{{ asset('images/login.png') }}" alt="Gambar Login">
        </div>
    </div>
</div>

{{-- Script untuk toggle show/hide password --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const togglePassword = document.querySelector("#togglePassword");
        const passwordInput = document.querySelector("#password");

        togglePassword.addEventListener("click", function () {
            const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
            passwordInput.setAttribute("type", type);

            this.querySelector("i").classList.toggle("fa-eye");
            this.querySelector("i").classList.toggle("fa-eye-slash");
        });
    });
</script>

{{-- FontAwesome untuk ikon mata --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection
