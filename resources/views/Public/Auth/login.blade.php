<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - TuHogar Cerámica</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&family=Roboto:wght@500;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --gold: #D4AF37;
            --orange: #FF6B35;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: url('{{ asset('img/29013.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 1;
        }

        .login-wrapper {
            position: relative;
            z-index: 2;
            max-width: 360px;
            width: 100%;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.4);
        }

        .header-gradient {
            background: linear-gradient(45deg, var(--gold), var(--orange));
            padding: 16px 20px;
            text-align: center;
        }

        .header-gradient h2 {
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            font-size: 1.75rem;
            letter-spacing: 1.8px;
            color: #000;
        }

        .card-body {
            padding: 24px 22px;
        }

        .form-label {
            color: #ffffff !important;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.7);
            font-weight: 700;
            font-size: 0.94rem;
            margin-bottom: 6px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.22);
            border: 1.5px solid rgba(255, 255, 255, 0.4);
            color: #ffffff !important;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 0.95rem;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.85) !important;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.3);
            border-color: var(--orange);
            box-shadow: 0 0 0 0.22rem rgba(255, 107, 53, 0.35);
        }

        .btn-login {
            background: linear-gradient(45deg, var(--gold), var(--orange));
            color: #000;
            font-weight: 700;
            font-size: 1rem;
            padding: 12px;
            border-radius: 50px;
            border: none;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 6px 20px rgba(255, 107, 53, 0.45);
            transition: all 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(255, 107, 53, 0.6);
        }

        .register-text {
            color: #ffffff !important;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.7);
            font-weight: 700;
            font-size: 0.98rem;
            margin-top: 20px;
        }

        .register-text a {
            color: #FF9F1C !important;
            text-decoration: none;
        }

        .register-text a:hover {
            color: #ffffff !important;
            text-decoration: underline;
        }

        /* BOTONES FLOTANTES (igual que en registro) */
        .floating-contact {
            position: fixed;
            right: 18px;
            bottom: 25px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .float-btn {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.55rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);
            transition: all 0.35s ease;
            position: relative;
        }

        .float-btn::after {
            content: attr(data-label);
            position: absolute;
            right: 70px;
            background: #000000;
            color: #ffffff;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 0.95rem;
            font-weight: 700;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.35s ease;
            top: 50%;
            transform: translateY(-50%);
        }

        .float-btn:hover::after {
            opacity: 1;
            visibility: visible;
            right: 75px;
        }

        .float-btn:hover {
            transform: translateY(-6px) scale(1.1);
        }

        .whatsapp {
            background: linear-gradient(135deg, #25D366, #128C7E);
        }

        .instagram {
            background: linear-gradient(135deg, #F56040, #FD1D1D, #C13584);
        }

        .facebook {
            background: linear-gradient(135deg, #1877F2, #1664D8);
        }

        @media (max-width: 576px) {
            .login-wrapper {
                max-width: 340px;
            }

            .card-body {
                padding: 20px 18px;
            }

            .float-btn::after {
                display: none;
            }

            .floating-contact {
                right: 12px;
                bottom: 18px;
                gap: 11px;
            }

            .float-btn {
                width: 52px;
                height: 52px;
                font-size: 1.4rem;
            }
        }
    </style>
</head>

<body>

    <!-- Botones flotantes (igual que en registro) -->
    <div class="floating-contact">
        <a href="https://wa.me/591XXXXXXXXX" target="_blank" class="float-btn whatsapp" data-label="WhatsApp">
            <i class="bi bi-whatsapp"></i>
        </a>
        <a href="https://instagram.com/tuhogar" target="_blank" class="float-btn instagram" data-label="Instagram">
            <i class="bi bi-instagram"></i>
        </a>
        <a href="https://facebook.com/tuhogar" target="_blank" class="float-btn facebook" data-label="Facebook">
            <i class="bi bi-facebook"></i>
        </a>
    </div>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="header-gradient">
                <h2>INICIAR SESIÓN</h2>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('public.login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label"><strong>Nombre</strong></label>
                        <input type="nombre" name="nombre" class="form-control" value="{{ old('nombre') }}" required
                            autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Correo electronico</strong></label>
                        <input type="correo" name="correo" class="form-control" value="{{ old('correo') }}" required
                            autofocus>
                    </div>

                    <button type="submit" class="btn-login mt-3">Ingresar</button>

                    <div class="text-center register-text">
                        ¿No tienes cuenta? <a href="{{ route('public.register') }}">Regístrate aquí</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>
