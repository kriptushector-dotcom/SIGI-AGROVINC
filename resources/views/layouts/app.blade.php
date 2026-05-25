<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SIGI AGROVINC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="min-h-screen" style="
    background-image: linear-gradient(rgba(0,40,0,0.45), rgba(0,40,0,0.45)),
    url('{{ asset('images/fondo.jpg') }}');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 text-white p-6 flex flex-col gap-6" style="background-color: rgba(0,60,0,0.75); backdrop-filter: blur(4px);">

        <!-- LOGO -->
        <a href="/" class="flex flex-col items-center gap-2">
            <img src="{{ asset('images/ddd.png') }}" class="h-16 w-auto object-contain">
        </a>
        
        <!-- MENÚ -->
<nav class="space-y-2">
    <a href="/" class="flex items-center gap-3 p-3 rounded-lg transition-all duration-200
        {{ request()->is('/') || request()->is('') ? 'bg-green-700' : 'hover:bg-green-700' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        Dashboard
    </a>

    <a href="/incidencias" class="flex items-center gap-3 p-3 rounded-lg transition-all duration-200
        {{ request()->is('incidencias*') ? 'bg-green-700' : 'hover:bg-green-700' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
        </svg>
        Incidencias
    </a>

    <a href="/reportes" class="flex items-center gap-3 p-3 rounded-lg transition-all duration-200
        {{ request()->is('reportes*') ? 'bg-green-700' : 'hover:bg-green-700' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        Reportes
    </a>

    <a href="/usuarios" class="flex items-center gap-3 p-3 rounded-lg transition-all duration-200
        {{ request()->is('usuarios*') ? 'bg-green-700' : 'hover:bg-green-700' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        Usuarios
    </a>
</nav>

        <!-- BOTÓN LOGOUT -->
        <form action="/logout" method="POST">
            @csrf
            <button class="w-full bg-red-600 hover:bg-red-700 p-2 rounded">
                Cerrar sesión
            </button>
        </form>

    </aside>

    <!-- CONTENIDO -->
    <div class="flex-1 flex flex-col">

        <!-- TOPBAR con campana -->
        <div class="flex justify-end items-center px-8 py-4">
            <div class="relative">
                <!-- Botón campana -->
                <button onclick="toggleNotificaciones()" class="relative p-2 rounded-full hover:bg-green-800 transition">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <!-- Badge contador -->
                    <span id="badge-campana"
                        class="absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center hidden">
                        0
                    </span>
                </button>

                <!-- Panel de notificaciones -->
                <div id="panel-notificaciones"
                    class="hidden absolute right-0 mt-2 w-72 rounded-xl shadow-xl z-50 p-4"
                    style="background-color: rgba(0,40,0,0.95); backdrop-filter: blur(8px); border: 1px solid rgba(74,222,128,0.3);">

                    <h3 class="text-green-300 font-semibold text-sm mb-3 border-b border-green-700 pb-2">
                        🔔 Resumen de Incidencias
                    </h3>

                    <div class="space-y-2 text-sm" id="contenido-notificaciones">
                        <p class="text-green-300">Cargando...</p>
                    </div>

                    <a href="/incidencias"
                        class="mt-4 block text-center bg-green-600 hover:bg-green-500 text-white py-2 rounded-lg text-sm transition">
                        Ver todas las incidencias
                    </a>
                </div>
            </div>
        </div>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="flex-1 px-8 pb-8 text-white">
            @yield('content')
        </main>

    </div>

</div>

<script>
function toggleNotificaciones() {
    const panel = document.getElementById('panel-notificaciones');
    panel.classList.toggle('hidden');
    if (!panel.classList.contains('hidden')) {
        cargarNotificaciones();
    }
}

function cargarNotificaciones() {
    fetch('/notificaciones/resumen')
        .then(res => res.json())
        .then(data => {
            const badge = document.getElementById('badge-campana');
            const contenido = document.getElementById('contenido-notificaciones');

            badge.textContent = data.total_pendientes;
            if (data.total_pendientes > 0) {
                badge.classList.remove('hidden');
            }

            contenido.innerHTML = `
                <div class="flex justify-between items-center p-2 rounded-lg" style="background-color: rgba(180,0,0,0.3);">
                    <span class="text-red-300">🔴 Abiertas</span>
                    <span class="font-bold text-white">${data.abiertas}</span>
                </div>
                <div class="flex justify-between items-center p-2 rounded-lg" style="background-color: rgba(160,120,0,0.3);">
                    <span class="text-yellow-300">🟡 En proceso</span>
                    <span class="font-bold text-white">${data.en_proceso}</span>
                </div>
                <div class="flex justify-between items-center p-2 rounded-lg" style="background-color: rgba(180,0,0,0.2);">
                    <span class="text-orange-300">⚠️ Alta prioridad</span>
                    <span class="font-bold text-white">${data.altas}</span>
                </div>
                <div class="flex justify-between items-center p-2 rounded-lg mt-1" style="background-color: rgba(0,80,0,0.3);">
                    <span class="text-green-300">📋 Total pendientes</span>
                    <span class="font-bold text-white">${data.total_pendientes}</span>
                </div>
            `;
        });
}

// Cargar badge al entrar a la página
document.addEventListener('DOMContentLoaded', function() {
    fetch('/notificaciones/resumen')
        .then(res => res.json())
        .then(data => {
            const badge = document.getElementById('badge-campana');
            if (data.total_pendientes > 0) {
                badge.textContent = data.total_pendientes;
                badge.classList.remove('hidden');
            }
        });
});

// Cerrar panel al hacer clic fuera
document.addEventListener('click', function(e) {
    const panel = document.getElementById('panel-notificaciones');
    const boton = e.target.closest('button');
    if (!panel.contains(e.target) && !boton) {
        panel.classList.add('hidden');
    }
});
</script>

</body>
</html>