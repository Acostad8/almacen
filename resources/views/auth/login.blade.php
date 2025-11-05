@extends('layouts.app_authentication')

@section('title', 'Login')

@section('content')
    <style>
        /* 🎨 Paleta personalizada */
        body {
            background-color: #F5E3E3 !important;
        }
        .card-primary.card-outline {
            border-top: 3px solid #9D4C5C; 
        }
        .card-header {
            background-color: #F1CFCF; 
        }
        .login-box-msg {
            color: #9D4C5C;
            font-weight: bold;
        }
        .btn-primary {
            background-color: #9D4C5C;
            border-color: #9D4C5C;
        }
        .btn-primary:hover {
            background-color: #C67C8B;
            border-color: #C67C8B;
        }
        .btn-success {
            background-color: #DDA1B3;
            border-color: #DDA1B3;
        }
        .btn-success:hover {
            background-color: #C67C8B;
            border-color: #C67C8B;
        }
        a {
            color: #9D4C5C;
        }
        a:hover {
            color: #C67C8B;
        }
    </style>

    <div class="login-box">
        <div class="card card-outline card-primary shadow-lg rounded-lg">
            <div class="card-header text-center">
                <img src="{{ asset('backend/dist/img/Elegance Prive Logo - circulo.png') }}" 
                    alt="Logo" width="150" height="150">
            </div>
            <div class="card-body">
                <p class="login-box-msg">{{ __('Log In') }}</p>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="input-group mb-3">
                        <input id="email" type="email" 
                            class="form-control @error('email') is-invalid @enderror"
                            name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                            placeholder="Correo">
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <div class="input-group-append">
                            <div class="input-group-text" style="background-color:#F1CFCF; color:#9D4C5C;">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input id="password" type="password" 
                            class="form-control @error('password') is-invalid @enderror"
                            name="password" required autocomplete="current-password" placeholder="Contraseña">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <div class="input-group-append">
                            <div class="input-group-text" style="background-color:#F1CFCF; color:#9D4C5C;">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <button type="submit" class="btn btn-primary btn-block">{{ __('Login') }}</button>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('register') }}" class="btn btn-success btn-block">{{ __('Register') }}</a>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-12 text-center">
                            <p class="mb-1">
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
                                @endif
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
