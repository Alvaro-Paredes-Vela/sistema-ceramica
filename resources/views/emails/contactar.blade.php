<!-- resources/views/emails/contacto.blade.php -->
<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial;
            background: #0F0F0F;
            color: white;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: #1A1A1A;
            padding: 30px;
            border-radius: 15px;
            border: 2px solid #D4AF37;
        }

        h1 {
            color: #D4AF37;
        }

        p {
            font-size: 16px;
        }

        .highlight {
            color: #FF6B35;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Nuevo mensaje de contacto</h1>
        <p><strong>Nombre:</strong> {{ $nombre }}</p>
        <p><strong>Teléfono/WhatsApp:</strong> <span class="highlight">{{ $telefono }}</span></p>
        <p><strong>Email:</strong> {{ $email }}</p>
        <p><strong>Asunto:</strong> {{ $asunto }}</p>
        <p><strong>Mensaje:</strong></p>
        <p style="background:#2A2A2A; padding:15px; border-radius:10px;">{{ $mensaje }}</p>
        <hr>
        <small>Enviado desde el sitio web Tu Hogar Cerámica</small>
    </div>
</body>

</html>
