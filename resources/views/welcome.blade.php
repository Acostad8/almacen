<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- Cargar Bootstrap y scripts compilados con Vite --}}
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            background-color: #F5E3E3 !important;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            padding: 2rem;
            background: #fff;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }

        .card h1 {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
        }

        .card p {
            color: #555;
            font-size: 1.1rem;
        }

        .btn {
            border-radius: 30px;
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease-in-out;
        }

        .btn-primary {
            background-color: #9E4E60;
            border: none;
        }

        .btn-primary:hover {
            background-color: #DB9DA7;
            transform: translateY(-2px);
        }

        .btn-outline-secondary:hover {
            background-color: #636e72;
            color: #fff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header text-center">
                <img src="{{ asset('backend/dist/img/Elegance Prive Logo - circulo.png') }}" 
                    alt="Logo" width="150" height="150">
        </div>
        
        <!-- <h1>{{ config('app.name', 'Laravel') }}</h1> -->
        <p class="mb-4 mt-4">Bienvenido a tu aplicación de moda y estilo de confianza, donde encontraras las mejores prendas con las mejores orfertas para ti.</p>
        <div>
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="btn btn-primary me-2">Iniciar Sesión</a>
            @endif
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn btn-outline-secondary">Registrarse</a>
            @endif
        </div>
    </div>
</body>
</html>