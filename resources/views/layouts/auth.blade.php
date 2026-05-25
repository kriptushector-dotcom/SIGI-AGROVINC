<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SIGI AGROVINC</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center" style="
    background-image: linear-gradient(rgba(0,40,0,0.55), rgba(0,40,0,0.55)),
    url('{{ asset('images/fondo.jpg') }}');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
">

<div class="w-full max-w-md mx-4 rounded-2xl shadow-2xl p-10"
    style="background-color: rgba(0,40,0,0.65); backdrop-filter: blur(8px); border: 1px solid rgba(74,222,128,0.2);">

    <!-- Logo -->
    <div class="flex justify-center mb-4">
        <img src="{{ asset('images/ddd.png') }}" class="h-16 w-auto object-contain">
    </div>

    <h1 class="text-3xl font-bold text-center text-white mb-1">
        SIGI AGROVINC
    </h1>
    <p class="text-center text-green-300 mb-8">
        Sistema de Gestión de Incidencias
    </p>

    @yield('content')

</div>

</body>
</html>