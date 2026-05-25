@extends('layouts.app')

@section('content')

<div class="text-white">

    <h1 class="text-2xl font-bold mb-6 drop-shadow">Sistema de Incidencias – AGROVINC</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

        <!-- Tarjetas -->
        <div class="p-6 rounded-xl shadow" style="background-color: rgba(0,60,0,0.55); backdrop-filter: blur(6px);">
            <h3 class="text-green-200 font-semibold text-sm uppercase tracking-wide">Total de incidencias</h3>
            <p class="text-5xl font-bold text-white mt-2">{{ $total }}</p>
        </div>

        <div class="p-6 rounded-xl shadow" style="background-color: rgba(0,80,0,0.55); backdrop-filter: blur(6px);">
            <h3 class="text-green-200 font-semibold text-sm uppercase tracking-wide">Abiertas</h3>
            <p class="text-5xl font-bold text-white mt-2">{{ $abiertas }}</p>
        </div>

        <div class="p-6 rounded-xl shadow" style="background-color: rgba(0,100,0,0.55); backdrop-filter: blur(6px);">
            <h3 class="text-green-200 font-semibold text-sm uppercase tracking-wide">En proceso</h3>
            <p class="text-5xl font-bold text-white mt-2">{{ $enProceso }}</p>
        </div>

        <div class="p-6 rounded-xl shadow" style="background-color: rgba(21,128,61,0.7); backdrop-filter: blur(6px);">
            <h3 class="text-green-200 font-semibold text-sm uppercase tracking-wide">Resueltas</h3>
            <p class="text-5xl font-bold text-white mt-2">{{ $resueltas }}</p>
        </div>

        <!-- Gráfica -->
        <div class="mt-2 md:col-span-4 p-6 rounded-xl shadow" style="background-color: rgba(0,40,0,0.6); backdrop-filter: blur(6px);">
            <h3 class="text-lg font-semibold mb-4 text-green-200">Estado de incidencias</h3>
            <div class="h-64">
                <canvas id="incidenciasChart"></canvas>
            </div>
        </div>

    </div>

</div>

<script>
    const incidenciasData = {
        abiertas: {{ $abiertas }},
        enProceso: {{ $enProceso }},
        resueltas: {{ $resueltas }},
    };
</script>

<script>
    const ctx = document.getElementById('incidenciasChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Abiertas', 'En proceso', 'Resueltas'],
            datasets: [{
                label: 'Incidencias',
                data: [
                    incidenciasData.abiertas,
                    incidenciasData.enProceso,
                    incidenciasData.resueltas
                ],
                backgroundColor: [
                    'rgba(134,239,172,0.8)',
                    'rgba(74,222,128,0.8)',
                    'rgba(34,197,94,0.8)'
                ],
                borderColor: [
                    '#86efac',
                    '#4ade80',
                    '#22c55e'
                ],
                borderWidth: 2,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    ticks: { color: '#bbf7d0', font: { weight: 'bold' } },
                    grid: { display: false }
                },
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, color: '#bbf7d0', font: { weight: 'bold' } },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>

@endsection