@extends('layouts.app')

@section('content')

<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-white drop-shadow">
        Gestión de Incidencias
    </h1>
    <div class="flex gap-3">
        <a href="/incidencias/imprimir" target="_blank"
            class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg shadow">
            Imprimir
        </a>
        <a href="/incidencias/create"
            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow">
            + Nueva incidencia
        </a>
    </div>
</div>

@if(session('success'))
    <div class="border border-green-400 text-green-200 px-4 py-3 rounded-lg mb-6"
        style="background-color: rgba(0,80,0,0.5);">
        {{ session('success') }}
    </div>
@endif

<!-- BÚSQUEDA -->
<form method="GET" action="/incidencias"
    class="mb-6 p-6 rounded-xl shadow flex flex-wrap gap-4 items-end"
    style="background-color: rgba(0,40,0,0.6); backdrop-filter: blur(6px);">

    <div>
        <label class="block text-sm text-green-200 mb-1">Buscar por título</label>
        <input type="text" name="buscar"
            value="{{ request('buscar') }}"
            class="rounded-lg px-3 py-2 text-white border border-green-600"
            style="background-color: rgba(0,60,0,0.6);">
    </div>

    <div>
        <label class="block text-sm text-green-200 mb-1">Estado</label>
        <select name="estado"
            class="rounded-lg px-3 py-2 text-white border border-green-600"
            style="background-color: rgba(0,60,0,0.6);">
            <option value="">Todos</option>
            <option value="abierta" {{ request('estado') == 'abierta' ? 'selected' : '' }}>Abierta</option>
            <option value="en_proceso" {{ request('estado') == 'en_proceso' ? 'selected' : '' }}>En proceso</option>
            <option value="resuelta" {{ request('estado') == 'resuelta' ? 'selected' : '' }}>Resuelta</option>
        </select>
    </div>

    <div>
        <label class="block text-sm text-green-200 mb-1">Prioridad</label>
        <select name="prioridad"
            class="rounded-lg px-3 py-2 text-white border border-green-600"
            style="background-color: rgba(0,60,0,0.6);">
            <option value="">Todas</option>
            <option value="baja" {{ request('prioridad') == 'baja' ? 'selected' : '' }}>Baja</option>
            <option value="media" {{ request('prioridad') == 'media' ? 'selected' : '' }}>Media</option>
            <option value="alta" {{ request('prioridad') == 'alta' ? 'selected' : '' }}>Alta</option>
        </select>
    </div>

    <div>
        <label class="block text-sm text-green-200 mb-1">Área</label>
        <select name="area_id"
            class="rounded-lg px-3 py-2 text-white border border-green-600"
            style="background-color: rgba(0,60,0,0.6);">
            <option value="">Todas</option>
            @foreach($areas as $area)
                <option value="{{ $area->id }}"
                    {{ request('area_id') == $area->id ? 'selected' : '' }}>
                    {{ $area->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="flex gap-2">
        <button type="submit"
            class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg">
            Filtrar
        </button>
        <a href="/incidencias"
            class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded-lg">
            Limpiar
        </a>
    </div>
</form>

<!-- SECCIONES -->
@php
    $altas   = $incidencias->where('prioridad','alta')->where('estado','!=','resuelta');
    $medias  = $incidencias->where('prioridad','media')->where('estado','!=','resuelta');
    $bajas   = $incidencias->where('prioridad','baja')->where('estado','!=','resuelta');
    $cerradas = $incidencias->where('estado','resuelta');
@endphp

{{-- ALTAS --}}
@if($altas->count() > 0)
    <div class="mb-2 px-4 py-2 rounded-lg font-bold text-red-300"
        style="background-color: rgba(180,0,0,0.25);">
        🔴 Incidencias Altas
    </div>
    <div class="rounded-xl shadow overflow-hidden mb-6"
        style="background-color: rgba(0,40,0,0.6); backdrop-filter: blur(6px);">
        <table class="min-w-full text-sm text-left">
            <thead class="uppercase text-xs text-green-200" style="background-color: rgba(0,80,0,0.7);">
                <tr>
                    <th class="px-6 py-4">Título</th>
                    <th class="px-6 py-4">Área</th>
                    <th class="px-6 py-3">Responsable</th>
                    <th class="px-6 py-4">Prioridad</th>
                    <th class="px-6 py-4">Estado</th>
                    <th class="px-6 py-4 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-green-900">
                @foreach($altas as $incidencia)
                    @include('incidencias.partials.row', ['incidencia' => $incidencia])
                @endforeach
            </tbody>
        </table>
    </div>
@endif

{{-- MEDIAS --}}
@if($medias->count() > 0)
    <div class="mb-2 px-4 py-2 rounded-lg font-bold text-yellow-300"
        style="background-color: rgba(160,120,0,0.25);">
        🟡 Incidencias Medias
    </div>
    <div class="rounded-xl shadow overflow-hidden mb-6"
        style="background-color: rgba(0,40,0,0.6); backdrop-filter: blur(6px);">
        <table class="min-w-full text-sm text-left">
            <thead class="uppercase text-xs text-green-200" style="background-color: rgba(0,80,0,0.7);">
                <tr>
                    <th class="px-6 py-4">Título</th>
                    <th class="px-6 py-4">Área</th>
                    <th class="px-6 py-3">Responsable</th>
                    <th class="px-6 py-4">Prioridad</th>
                    <th class="px-6 py-4">Estado</th>
                    <th class="px-6 py-4 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-green-900">
                @foreach($medias as $incidencia)
                    @include('incidencias.partials.row', ['incidencia' => $incidencia])
                @endforeach
            </tbody>
        </table>
    </div>
@endif

{{-- BAJAS --}}
@if($bajas->count() > 0)
    <div class="mb-2 px-4 py-2 rounded-lg font-bold text-green-300"
        style="background-color: rgba(0,100,0,0.25);">
        🟢 Incidencias Bajas
    </div>
    <div class="rounded-xl shadow overflow-hidden mb-6"
        style="background-color: rgba(0,40,0,0.6); backdrop-filter: blur(6px);">
        <table class="min-w-full text-sm text-left">
            <thead class="uppercase text-xs text-green-200" style="background-color: rgba(0,80,0,0.7);">
                <tr>
                    <th class="px-6 py-4">Título</th>
                    <th class="px-6 py-4">Área</th>
                    <th class="px-6 py-3">Responsable</th>
                    <th class="px-6 py-4">Prioridad</th>
                    <th class="px-6 py-4">Estado</th>
                    <th class="px-6 py-4 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-green-900">
                @foreach($bajas as $incidencia)
                    @include('incidencias.partials.row', ['incidencia' => $incidencia])
                @endforeach
            </tbody>
        </table>
    </div>
@endif

{{-- CERRADAS --}}
@if($cerradas->count() > 0)
    <div class="mb-2 px-4 py-2 rounded-lg font-bold text-gray-300"
        style="background-color: rgba(80,80,80,0.25);">
        ⚫ Incidencias Cerradas
    </div>
    <div class="rounded-xl shadow overflow-hidden mb-6"
        style="background-color: rgba(0,40,0,0.6); backdrop-filter: blur(6px);">
        <table class="min-w-full text-sm text-left">
            <thead class="uppercase text-xs text-green-200" style="background-color: rgba(0,80,0,0.7);">
                <tr>
                    <th class="px-6 py-4">Título</th>
                    <th class="px-6 py-4">Área</th>
                    <th class="px-6 py-3">Responsable</th>
                    <th class="px-6 py-4">Prioridad</th>
                    <th class="px-6 py-4">Estado</th>
                    <th class="px-6 py-4 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-green-900">
                @foreach($cerradas as $incidencia)
                    @include('incidencias.partials.row', ['incidencia' => $incidencia])
                @endforeach
            </tbody>
        </table>
    </div>
@endif

{{-- Sin resultados --}}
@if($altas->count() == 0 && $medias->count() == 0 && $bajas->count() == 0 && $cerradas->count() == 0)
    <div class="text-center text-green-300 py-8 rounded-xl"
        style="background-color: rgba(0,40,0,0.6);">
        No se encontraron incidencias.
    </div>
@endif

<div class="mt-4">
    {{ $incidencias->links() }}
</div>

@endsection