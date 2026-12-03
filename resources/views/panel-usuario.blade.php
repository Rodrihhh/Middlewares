<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Usuario - Resort Digital</title>
</head>
<body>
    <h1>Habitación del Cliente</h1>
    <p>Muestra un mensaje de bienvenida[cite: 3]. ¡Hola, cliente!</p>
    
    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <form action="/logout" method="POST">
        @csrf
        <button type="submit">Cerrar Sesión</button>
    </form>
</body>
</html>