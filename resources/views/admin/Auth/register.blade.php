<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>R A K E - Registro Empleado</title>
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
            --glow-shadow: 0 0 15px rgba(212, 175, 55, 0.3);
            /* Sombra brillante reducida */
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
            line-height: 1.4;
            /* Reducido para compactar */
            background-color: var(--dark-bg);
            color: var(--text-light) !important;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .register-container {
            background: linear-gradient(135deg, var(--dark-card), var(--dark-surface));
            border: 1px solid var(--primary-color);
            /* Borde más fino */
            border-radius: 15px;
            /* Radio de borde reducido */
            padding: 1.5rem;
            /* Padding reducido */
            box-shadow: var(--glow-shadow);
            width: 100%;
            max-width: 550px;
            /* Reducido ligeramente */
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: fadeIn 1.2s ease-in;
            /* Duración de animación reducida */
        }

        .register-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            /* Barra superior más fina */
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        }

        .register-container h2 {
            color: var(--text-light) !important;
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            font-size: 1.8rem;
            /* Reducido */
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
            margin-bottom: 1.5rem;
            /* Margen reducido */
        }

        .form-label {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            /* Reducido */
            color: var(--primary-color) !important;
            text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.8);
            /* Sombra más ligera */
            text-align: left;
            margin-bottom: 0.2rem;
            /* Margen reducido */
        }

        .form-control {
            background-color: var(--dark-surface);
            border: 1px solid var(--primary-color);
            color: var(--text-light) !important;
            border-radius: 8px;
            /* Radio de borde reducido */
            padding: 0.5rem;
            /* Padding reducido */
            margin-bottom: 1rem;
            /* Margen reducido */
            box-shadow: inset 0 0 3px rgba(0, 0, 0, 0.3);
            /* Sombra más ligera */
            transition: all 0.2s ease;
            /* Transición más rápida */
            font-size: 0.9rem;
            /* Fuente más pequeña */
            height: 2.5rem;
            /* Altura fija reducida */
        }

        .form-control:focus {
            background-color: var(--dark-surface);
            border-color: var(--accent-color);
            box-shadow: 0 0 8px rgba(255, 107, 53, 0.4);
            /* Sombra de foco más ligera */
            color: var(--text-light) !important;
        }

        .btn-register {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            border: none;
            border-radius: 20px;
            /* Radio de borde reducido */
            padding: 0.6rem 1.8rem;
            /* Padding reducido */
            font-weight: 600;
            color: #000 !important;
            font-size: 1rem;
            /* Fuente reducida */
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            /* Transición más rápida */
            box-shadow: var(--glow-shadow);
            width: 100%;
            text-transform: uppercase;
        }

        .btn-register:hover {
            transform: translateY(-6px) scale(1.03);
            /* Efecto de hover reducido */
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.5);
            /* Sombra más ligera */
            color: #000 !important;
        }

        .btn-register:active {
            transform: translateY(-8px) scale(0.97);
            /* Efecto de clic reducido */
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
            /* Sombra más ligera */
            transition: all 0.1s ease;
        }

        .login-link {
            color: var(--primary-color) !important;
            font-size: 0.8rem;
            /* Fuente reducida */
            text-decoration: none;
            margin-top: 0.8rem;
            /* Margen reducido */
            display: block;
            text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.8);
            /* Sombra más ligera */
        }

        .login-link:hover {
            color: var(--accent-color) !important;
            text-shadow: 0 0 6px var(--accent-color);
            /* Sombra de hover más ligera */
        }

        .error-message {
            color: #FF6B35 !important;
            font-size: 0.8rem;
            /* Fuente reducida */
            text-align: center;
            margin-top: 0.3rem;
            /* Margen reducido */
            text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.8);
            /* Sombra más ligera */
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
                /* Desplazamiento reducido */
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 576px) {
            .register-container {
                padding: 1rem;
                max-width: 90%;
            }

            .register-container h2 {
                font-size: 1.5rem;
            }

            .form-label {
                font-size: 0.8rem;
            }

            .btn-register {
                padding: 0.5rem 1.5rem;
                font-size: 0.9rem;
            }

            .row-cols-2>* {
                flex: 0 0 100%;
                /* Una columna en pantallas pequeñas */
            }
        }
    </style>
</head>

<body class="brick-rectangular">
    <div class="register-container">
        <h2>Registro - R A K E</h2>
        <form method="POST" action="{{ route('admin.register') }}">
            @csrf
            <div class="row row-cols-2 g-2"> <!-- Espaciado entre columnas reducido -->
                <div class="col">
                    <div class="mb-2"> <!-- Margen inferior reducido -->
                        <label for="login" class="form-label">Login</label>
                        <input type="text" class="form-control" id="login" name="login"
                            placeholder="Ingrese su login" value="{{ old('login') }}" required>
                        @if ($errors->has('login'))
                            <div class="error-message">{{ $errors->first('login') }}</div>
                        @endif
                    </div>
                    <div class="mb-2">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Ingrese su contraseña" required>
                        @if ($errors->has('password'))
                            <div class="error-message">{{ $errors->first('password') }}</div>
                        @endif
                    </div>
                    <div class="mb-2">
                        <label for="password_confirmation" class="form-label">Confirmar Password</label>
                        <input type="password" class="form-control" id="password_confirmation"
                            name="password_confirmation" placeholder="Confirme su contraseña" required>
                    </div>
                    <div class="mb-2">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre"
                            placeholder="Ingrese su nombre" value="{{ old('nombre') }}" required>
                        @if ($errors->has('nombre'))
                            <div class="error-message">{{ $errors->first('nombre') }}</div>
                        @endif
                    </div>
                    <div class="mb-2">
                        <label for="paterno" class="form-label">Apellido Paterno</label>
                        <input type="text" class="form-control" id="paterno" name="paterno"
                            placeholder="Ingrese su apellido paterno" value="{{ old('paterno') }}" required>
                        @if ($errors->has('paterno'))
                            <div class="error-message">{{ $errors->first('paterno') }}</div>
                        @endif
                    </div>
                    <div class="mb-2">
                        <label for="materno" class="form-label">Apellido Materno</label>
                        <input type="text" class="form-control" id="materno" name="materno"
                            placeholder="Ingrese su apellido materno" value="{{ old('materno') }}" required>
                        @if ($errors->has('materno'))
                            <div class="error-message">{{ $errors->first('materno') }}</div>
                        @endif
                    </div>
                </div>
                <div class="col">
                    <div class="mb-2">
                        <label for="sueldo" class="form-label">Sueldo</label>
                        <input type="number" step="0.01" class="form-control" id="sueldo" name="sueldo"
                            placeholder="Ingrese su sueldo" value="{{ old('sueldo') }}" required>
                        @if ($errors->has('sueldo'))
                            <div class="error-message">{{ $errors->first('sueldo') }}</div>
                        @endif
                    </div>
                    <div class="mb-2">
                        <label for="fechaIngreso" class="form-label">Fecha de Ingreso</label>
                        <input type="date" class="form-control" id="fechaIngreso" name="fechaIngreso"
                            value="{{ old('fechaIngreso') }}" required>
                        @if ($errors->has('fechaIngreso'))
                            <div class="error-message">{{ $errors->first('fechaIngreso') }}</div>
                        @endif
                    </div>
                    <div class="mb-2">
                        <label for="fechaNacimiento" class="form-label">Fecha de Nacimiento</label>
                        <input type="date" class="form-control" id="fechaNacimiento" name="fechaNacimiento"
                            value="{{ old('fechaNacimiento') }}" required>
                        @if ($errors->has('fechaNacimiento'))
                            <div class="error-message">{{ $errors->first('fechaNacimiento') }}</div>
                        @endif
                    </div>
                    <div class="mb-2">
                        <label for="sexo" class="form-label">Sexo</label>
                        <select class="form-control" id="sexo" name="sexo" required>
                            <option value="M" {{ old('sexo') == 'M' ? 'selected' : '' }}>Masculino</option>
                            <option value="F" {{ old('sexo') == 'F' ? 'selected' : '' }}>Femenino</option>
                            <option value="Otro" {{ old('sexo') == 'Otro' ? 'selected' : '' }}>Otro</option>
                        </select>
                        @if ($errors->has('sexo'))
                            <div class="error-message">{{ $errors->first('sexo') }}</div>
                        @endif
                    </div>
                    <div class="mb-2">
                        <label for="cargo" class="form-label">Cargo</label>
                        <select class="form-control bg-dark text-white border-warning" id="cargo" name="cargo"
                            style="height: 2.5rem; border-radius: 8px;" required>
                            <option value="" disabled {{ old('cargo') ? '' : 'selected' }} class="bg-dark">
                                Seleccione un cargo
                            </option>
                            <option value="Gerente" {{ old('cargo') == 'Gerente' ? 'selected' : '' }}
                                class="bg-dark text-warning fw-bold">
                                Gerente
                            </option>
                            <option value="Encargado de Ventas"
                                {{ old('cargo') == 'Encargado de Ventas' ? 'selected' : '' }}
                                class="bg-dark text-warning fw-bold">
                                Encargado de Ventas
                            </option>
                        </select>
                        @if ($errors->has('cargo'))
                            <div class="error-message">{{ $errors->first('cargo') }}</div>
                        @endif
                    </div>
                </div>
            </div>
            <button type="submit" class="btn-register">Registrarse</button>
            <div class="mt-1"> <!-- Margen superior reducido -->
                ¿Ya tienes cuenta? <a href="{{ route('admin.login') }}" class="login-link">Inicia Sesión</a>
            </div>
        </form>
    </div>
</body>

</html>
