@extends('layouts.app')

@section('content')

<div class="mb-6">
    <h1 class="text-3xl font-bold text-white drop-shadow mb-2">
        Detalle de la Incidencia
    </h1>
    <p class="text-green-200">
        Información completa del registro seleccionado.
    </p>
</div>

<div class="rounded-xl shadow p-8 max-w-3xl"
    style="background-color: rgba(0,40,0,0.6); backdrop-filter: blur(6px);">

    <div class="mb-6 border-b border-green-700 pb-4">
        <h2 class="text-2xl font-semibold text-white">
            {{ $incidencia->titulo }}
        </h2>
    </div>

    <div class="grid grid-cols-2 gap-6 mb-6">

        <div>
            <p class="text-sm text-green-300">Área</p>
            <p class="font-medium text-white">
                {{ $incidencia->area->nombre }}
            </p>
        </div>

        <div>
            <p class="text-sm text-green-300">Responsable</p>
            <p class="font-medium text-white">
                {{ $incidencia->responsable ?? 'Sin asignar' }}
            </p>
        </div>

        <div>
            <p class="text-sm text-green-300 mb-1">Prioridad</p>
            <span class="px-3 py-1 rounded-full text-xs font-semibold
                @if($incidencia->prioridad == 'alta') bg-red-900 text-red-300 border border-red-500
                @elseif($incidencia->prioridad == 'media') bg-yellow-900 text-yellow-300 border border-yellow-500
                @else bg-green-900 text-green-300 border border-green-500
                @endif">
                {{ ucfirst($incidencia->prioridad) }}
            </span>
        </div>

        <div>
            <p class="text-sm text-green-300 mb-1">Estado</p>
            <span class="px-3 py-1 rounded-full text-xs font-semibold
                @if($incidencia->estado == 'abierta') bg-red-900 text-red-300 border border-red-500
                @elseif($incidencia->estado == 'en_proceso') bg-yellow-900 text-yellow-300 border border-yellow-500
                @else bg-green-900 text-green-300 border border-green-500
                @endif">
                {{ ucfirst(str_replace('_', ' ', $incidencia->estado)) }}
            </span>
        </div>

        <div>
            <p class="text-sm text-green-300">Fecha de creación</p>
            <p class="font-medium text-white">
                {{ $incidencia->created_at->format('d/m/Y') }}
            </p>
        </div>

    </div>

    <div class="mb-8">
        <p class="text-sm text-green-300 mb-2">Descripción</p>
        <div class="p-4 rounded-lg text-green-100"
            style="background-color: rgba(0,60,0,0.5); border: 1px solid rgba(74,222,128,0.3);">
            {{ $incidencia->descripcion }}
        </div>
    </div>

    <div class="flex space-x-4">
        <a href="/incidencias"
            class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded-lg">
            Volver
        </a>
        <a href="/incidencias/{{ $incidencia->id }}/edit"
            class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg">
            Editar incidencia
        </a>
    </div>

</div>

@endsection