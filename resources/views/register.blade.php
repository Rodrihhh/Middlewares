<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
</head>
<body>
    <h1>Registro de Cuenta</h1>
    <p>Formulario ficticio de registro de cuentas.</p>

    <form action="/register" method="POST">
        @csrf
        <label>Nombre:</label>
        <input type="text" name="name" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Edad:</label>
        <input type="number" name="age" min="1" required><br><br>

        <label>Contraseña:</label>
        <input type="password" name="password" required><br><br>

        <button type="submit">Registrarse</button>
    </form>

    <p><a href="/">Volver al inicio</a></p>
</body>
</html>