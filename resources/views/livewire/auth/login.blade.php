<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="container">
    <div class="login-box">
        <h2>¡Te damos la bienvenida!</h2>
        <p class="subtitulo">inicia sesión para continuar en el Portal</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <input 
                type="email" 
                name="email" 
                placeholder="tu correo"
                value="{{ old('email') }}"
                required
            >

            <input 
                type="password" 
                name="password" 
                placeholder="contraseña"
                required
            >

            <button type="submit" class="btn-login">
                Iniciar sesión
            </button>
        </form>

        <p class="continuar">o continua con</p>
        <div class="google">
            <img src="/images/google.png" alt="Google">
        </div>

        <p class="registro">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}">Regístrate aquí</a>
        </p>
    </div>
</div>

</body>
</html>
