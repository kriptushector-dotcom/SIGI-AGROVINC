@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6 w-full">

    <h1 class="text-3xl font-bold text-white drop-shadow mb-6">Reportes</h1>

    <!-- Tarjetas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        <div class="rounded-2xl shadow p-6 border-l-4 border-green-400"
            style="background-color: rgba(0,60,0,0.6); backdrop-filter: blur(6px);">
            <h3 class="text-green-300 text-sm">Incidencias Abiertas</h3>
            <p class="text-3xl font-bold text-white mt-1">{{ $abiertas }}</p>
        </div>

        <div class="rounded-2xl shadow p-6 border-l-4 border-yellow-400"
            style="background-color: rgba(0,60,0,0.6); backdrop-filter: blur(6px);">
            <h3 class="text-green-300 text-sm">En Proceso</h3>
            <p class="text-3xl font-bold text-yellow-300 mt-1">{{ $enProceso }}</p>
        </div>

        <div class="rounded-2xl shadow p-6 border-l-4 border-blue-400"
            style="background-color: rgba(0,60,0,0.6); backdrop-filter: blur(6px);">
            <h3 class="text-green-300 text-sm">Resueltas</h3>
            <p class="text-3xl font-bold text-blue-300 mt-1">{{ $resueltas }}</p>
        </div>

        <div class="rounded-2xl shadow p-6 border-l-4 border-gray-400"
            style="background-color: rgba(0,60,0,0.6); backdrop-filter: blur(6px);">
            <h3 class="text-green-300 text-sm">Tasa de Resolución</h3>
            <p class="text-3xl font-bold text-white mt-1">{{ $porcentajeResueltas }}%</p>
        </div>

    </div>

    <!-- Gráfica -->
    <div class="rounded-2xl shadow p-6 w-full"
        style="background-color: rgba(0,40,0,0.6); backdrop-filter: blur(6px);">
        <h2 class="text-xl font-semibold mb-6 text-green-200">
            Distribución de Incidencias
        </h2>
        <div class="relative w-full h-[400px]">
            <canvas id="graficoIncidencias"></canvas>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('graficoIncidencias');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Abiertas', 'En Proceso', 'Resueltas'],
            datasets: [{
                label: 'Cantidad de incidencias',
                data: [
                    {{ $abiertas }},
                    {{ $enProceso }},
                    {{ $resueltas }}
                ],
                backgroundColor: [
                    'rgba(34,197,94,0.8)',
                    'rgba(250,204,21,0.8)',
                    'rgba(59,130,246,0.8)'
                ],
                borderColor: [
                    '#22c55e',
                    '#facc15',
                    '#3b82f6'
                ],
                borderWidth: 2,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            animation: {
                duration: 1500,
                easing: 'easeOutQuart'
            },
            scales: {
                x: {
                    ticks: { color: '#bbf7d0', font: { weight: 'bold' } },
                    grid: { display: false }
                },
                y: {
                    beginAtZero: true,
                    ticks: { color: '#bbf7d0', font: { weight: 'bold' } },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                }
            }
        }
    });
});
</script>
@endsection