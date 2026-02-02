<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Blog System')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Blog System HOA</h1>
        <p><a href="{{ route('blog.index') }}">Inicio</a></p>
        <hr>
        @yield('content')
        <hr>
        <p>&copy; 2026 Blog System HOA</p>
    </div>
</body>
</html>
