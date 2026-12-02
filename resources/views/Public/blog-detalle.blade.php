<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->titulo }} | Tu Hogar Cerámica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">
    <main class="container py-5">
        <a href="{{ route('public.blog') }}" class="btn btn-outline-warning mb-4">Volver al blog</a>
        <article class="mx-auto" style="max-width: 900px;">
            <h1 class="text-warning mb-3">{{ $post->titulo }}</h1>
            @if (!empty($post->imagen))
                <img src="{{ asset($post->imagen) }}" alt="{{ $post->titulo }}" class="img-fluid rounded mb-4">
            @endif
            @if (!empty($post->created_at))
                <p class="text-secondary">{{ $post->created_at->format('d/m/Y') }}</p>
            @endif
            <div class="fs-5">{!! nl2br(e(strip_tags($post->contenido))) !!}</div>
        </article>
    </main>
</body>

</html>
