<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>R A K E - Login Empleado</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts para Montserrat -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
    <style>
        :root {
            --primary-color: #D4AF37;
            /* Dorado */
            --secondary-color: #B8860B;
            /* Dorado oscuro */
            --accent-color: #FF6B35;
            /* Naranja */
            --dark-bg: #0F0F0F;
            /* Fondo oscuro */
            --dark-card: #1A1A1A;
            /* Fondo de tarjeta */
            --dark-surface: #2A2A2A;
            /* Superficie oscura */
            --text-light: #FFFFFF;
            /* Texto claro */
            --text-muted: #E5E5E5;
            /* Texto atenuado */
            --text-strong: #F5F5F5;
            /* Texto fuerte */
            --background-gradient: linear-gradient(135deg, #0F0F0F 0%, #1A1A1A 50%, #2A2A2A 100%);
            --text-shadow: 0 0 0 rgba(0, 0, 0, 0);
            --glow-shadow: 0 0 20px rgba(212, 175, 55, 0.4);
            /* Sombra brillante */
        }

        .brick-rectangular {
            background-image:
                linear-gradient(to right, #000000 1px, transparent 1px),
                linear-gradient(to right, #000000 1px, transparent 1px),
                linear-gradient(to right, transparent 39px, #000000 1px, transparent 1px),
                linear-gradient(to bottom, #000000 1px, transparent 1px),
                linear-gradient(to bottom, #000000 1px, transparent 1px),
                linear-gradient(135deg, #CD853F 0%, #D2691E 50%, #B8860B 100%);
            background-size:
                80px 100%, 80px 100%, 80px 100%, 100% 30px, 100% 30px, 100% 100%;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            background-color: var(--dark-bg);
            color: var(--text-light) !important;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .login-container {
            background: linear-gradient(135deg, var(--dark-card), var(--dark-surface));
            border: 2px solid var(--primary-color);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: var(--glow-shadow);
            width: 100%;
            max-width: 450px;
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: fadeIn 1.5s ease-in;
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        }

        .login-container h2 {
            color: var(--text-light) !important;
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            font-size: 2.2rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
            margin-bottom: 2rem;
        }

        .form-label {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--primary-color) !important;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
            text-align: left;
            margin-bottom: 0.3rem;
        }

        .form-control {
            background-color: var(--dark-surface);
            border: 1px solid var(--primary-color);
            color: var(--text-light) !important;
            border-radius: 10px;
            padding: 0.75rem;
            margin-bottom: 1.5rem;
            box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .form-control:focus {
            background-color: var(--dark-surface);
            border-color: var(--accent-color);
            box-shadow: 0 0 10px rgba(255, 107, 53, 0.5);
            color: var(--text-light) !important;
        }

        .btn-login {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            border: none;
            border-radius: 30px;
            padding: 0.9rem 2.5rem;
            font-weight: 600;
            color: #000 !important;
            font-size: 1.2rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--glow-shadow);
            width: 100%;
            text-transform: uppercase;
        }

        .btn-login:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 15px 35px rgba(212, 175, 55, 0.6);
            color: #000 !important;
        }

        .btn-login:active {
            transform: translateY(-10px) scale(0.98);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
            transition: all 0.1s ease;
        }

        .register-link {
            color: var(--primary-color) !important;
            font-size: 0.9rem;
            text-decoration: none;
            margin-top: 1rem;
            display: block;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
        }

        .register-link:hover {
            color: var(--accent-color) !important;
            text-shadow: 0 0 8px var(--accent-color);
        }

        .error-message {
            color: #FF6B35 !important;
            font-size: 0.9rem;
            text-align: center;
            margin-top: 0.5rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 576px) {
            .login-container {
                padding: 1.5rem;
                max-width: 90%;
            }

            .login-container h2 {
                font-size: 1.7rem;
            }

            .form-label {
                font-size: 1rem;
            }

            .btn-login {
                padding: 0.7rem 2rem;
                font-size: 1rem;
            }
        }
    </style>
</head>

<body class="brick-rectangular">
    <div class="login-container">
        <h2>Login - R A K E</h2>
        <form method="POST" action="{{ route('admin.login') }}">
            @csrf
            <div class="mb-3">
                <label for="login" class="form-label">Login</label>
                <input type="text" class="form-control" id="login" name="login" placeholder="Ingrese su login"
                    value="{{ old('login') }}" required>
                @if ($errors->has('login'))
                    <div class="error-message">{{ $errors->first('login') }}</div>
                @endif
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password"
                    placeholder="Ingrese su contraseña" required>
                @if ($errors->has('password'))
                    <div class="error-message">{{ $errors->first('password') }}</div>
                @endif
            </div>
            <button type="submit" class="btn-login">Iniciar Sesión</button>
            <div class="mt-2">
                ¿No tienes cuenta? <a href="{{ route('admin.register') }}" class="register-link">Regístrese</a>
            </div>
        </form>
    </div>
</body>

</html>
