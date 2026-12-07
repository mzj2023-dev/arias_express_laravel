<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Arias Express</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            min-height: 100vh;
            background-color: #e1dddd;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .login-card {
            width: 100%;
            max-width: 430px;
            background-color: #ffffff;
            border-radius: 14px;
            padding: 36px 32px;
            box-shadow: 0 12px 30px rgba(11, 29, 45, 0.10);
            text-align: center;
        }
        .login-logo {
            width: 150px;
            height: auto;
            margin: 0 auto 14px;
            display: block;
        }
        .login-title {
            margin: 0 0 24px;
            font-size: 1.5rem;
            font-weight: 700;
            color: #0b1d2d;
        }
        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 0.92rem;
            font-weight: 600;
            color: #0b1d2d;
        }
        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.96rem;
            color: #0b1d2d;
            transition: border-color 0.2s ease;
        }
        .form-group input::placeholder {
            color: #94a3b8;
        }
        .form-group input:focus {
            outline: none;
            border-color: #3babd3;
        }
        .btn-ingresar {
            width: 100%;
            margin-top: 8px;
            padding: 13px 16px;
            border: none;
            border-radius: 8px;
            background-color: #3babd3;
            color: #ffffff;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        .btn-ingresar:hover {
            background-color: #2b96bd;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #dc2626;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 18px;
            text-align: left;
            font-size: 0.88rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <img src="{{ asset('images/logo.png') }}" alt="Arias Express" class="login-logo">
        <h1 class="login-title">Iniciar sesión</h1>

        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Ingrese su correo"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Ingrese su contraseña"
                    required
                >
            </div>

            <button type="submit" class="btn-ingresar">Ingresar</button>
        </form>
    </div>
</body>
</html>