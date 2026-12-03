<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resort - Inicio</title>
</head>
<body>
    <h1>Bienvenido al Resort Digital</h1>
    <p>Zona pública principal del complejo.</p>

    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <nav>
        <a href="/">Inicio</a> |
        <a href="/login">Login</a> |
        <a href="/register">Registro</a> |
        <a href="/panel">Panel Usuario</a> |
        <a href="/casino">Casino</a> |
        <a href="/admin">Admin</a>
    </nav>

    @auth
        <p>Conectado como: {{ auth()->user()->name }} (Edad: {{ auth()->user()->age }} | Admin: {{ auth()->user()->is_admin ? 'Sí' : 'No' }})</p>
        <form action="/logout" method="POST">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    @endauth
</body>
</html>