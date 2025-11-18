<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>

<body>

    <!-- Topbar -->
    <header class="topbar">
        <h1 class="logo">🐾 Portal Mascotas</h1>

        <div class="user-info">
            <span>{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout">Salir</button>
            </form>
        </div>
    </header>

    <!-- Contenido principal -->
    <main class="content">

        <section class="card">
            <h2>Bienvenida {{ Auth::user()->name }} 👋</h2>
            <p>Este es tu panel principal del portal.</p>
        </section>

        <div class="grid">

            <div class="card item">
                <h3>🐶 Mis Mascotas</h3>
                <p>Gestiona tus mascotas registradas.</p>
            </div>

            <div class="card item">
                <h3>📅 Turnos</h3>
                <p>Agenda o revisa tus turnos.</p>
            </div>

            <div class="card item">
                <h3>⚙ Configuración</h3>
                <p>Actualiza tu perfil y preferencias.</p>
            </div>

        </div>
    </main>

</body>
</html>
