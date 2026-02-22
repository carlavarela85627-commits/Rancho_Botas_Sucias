<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rancho Botas Sucias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Playfair+Display:ital,wght@0,700;1,700&family=Paprika&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body class="bg-rancho-beige">

    <nav class="navbar navbar-expand-lg navbar-light p-4">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="/img/logo.png" alt="Logo" class="h-20" style="height: 80px;">
            </a>
            <div class="ms-auto space-x-6">
                <a href="{{ route('home') }}" class="nav-link-custom">Home</a>
                <a href="{{ route('registro') }}" class="nav-link-custom">Regístrate</a>
                <a href="{{ route('actividades') }}" class="nav-link-custom">Actividades</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

<footer class="py-5 mt-5" style="background-color: #3d2314; color: white;">
    <div class="container text-center">
        <img src="{{ asset('img/logo.png') }}" style="height: 100px;" class="mb-4">
        <div class="row">
            <div class="col-md-4">
                <p>📍 Ubicación: Casas Grandes, Chihuahua</p>
            </div>
            <div class="col-md-4">
                <p>📞 Teléfono: +52 636-124-5674</p>
            </div>
            <div class="col-md-4">
                <p>⏰ Horarios: Lun-Vie 9:00am - 6:00pm</p>
            </div>
        </div>
        <p class="mt-4 small">© 2026 Rancho Botas Sucias. Todos los derechos reservados.</p>
    </div>
</footer>

</body>
</html>