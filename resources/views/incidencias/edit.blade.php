@extends('layouts.app')

@section('content')

<div class="mb-6">
    <h1 class="text-3xl font-bold text-white drop-shadow">
        Editar Incidencia
    </h1>
    <p class="text-green-200">
        Modifica la información de la incidencia seleccionada.
    </p>
</div>

<div class="rounded-xl shadow p-8 max-w-3xl"
    style="background-color: rgba(0,40,0,0.6); backdrop-filter: blur(6px);">

    @if ($errors->any())
        <div class="border border-red-500 text-red-300 px-4 py-3 rounded-lg mb-6"
            style="background-color: rgba(120,0,0,0.4);">
            <strong>Ups...</strong> Hay algunos errores en el formulario:
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/incidencias/{{ $incidencia->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6">

            <!-- Título -->
            <div>
                <label class="block text-sm font-medium text-green-300 mb-2">Título</label>
                <input type="text" name="titulo"
                    value="{{ $incidencia->titulo }}"
                    class="w-full rounded-lg px-4 py-2 text-white border border-green-600 focus:ring-2 focus:ring-green-400 focus:outline-none"
                    style="background-color: rgba(0,60,0,0.6);">
            </div>

            <!-- Área -->
            <div>
                <label class="block text-sm font-medium text-green-300 mb-2">Área</label>
                <select name="area_id"
                    class="w-full rounded-lg px-4 py-2 text-white border border-green-600 focus:ring-2 focus:ring-green-400 focus:outline-none"
                    style="background-color: rgba(0,60,0,0.6);">
                    @foreach($areas as $area)
                        <option value="{{ $area->id }}"
                            {{ $incidencia->area_id == $area->id ? 'selected' : '' }}
                            style="background-color: #064e3b;">
                            {{ $area->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Responsable -->
            <div>
                <label class="block text-sm font-medium text-green-300 mb-2">Responsable</label>
                <input type="text" name="responsable"
                    value="{{ $incidencia->responsable }}"
                    class="w-full rounded-lg px-4 py-2 text-white border border-green-600 focus:ring-2 focus:ring-green-400 focus:outline-none"
                    style="background-color: rgba(0,60,0,0.6);">
            </div>

            <!-- Prioridad -->
            <div>
                <label class="block text-sm font-medium text-green-300 mb-2">Prioridad</label>
                <select name="prioridad"
                    class="w-full rounded-lg px-4 py-2 text-white border border-green-600 focus:ring-2 focus:ring-green-400 focus:outline-none"
                    style="background-color: rgba(0,60,0,0.6);">
                    <option value="baja" {{ $incidencia->prioridad == 'baja' ? 'selected' : '' }} style="background-color: #064e3b;">Baja</option>
                    <option value="media" {{ $incidencia->prioridad == 'media' ? 'selected' : '' }} style="background-color: #064e3b;">Media</option>
                    <option value="alta" {{ $incidencia->prioridad == 'alta' ? 'selected' : '' }} style="background-color: #064e3b;">Alta</option>
                </select>
            </div>

            <!-- Estado -->
            <div>
                <label class="block text-sm font-medium text-green-300 mb-2">Estado</label>
                <select name="estado"
                    class="w-full rounded-lg px-4 py-2 text-white border border-green-600 focus:ring-2 focus:ring-green-400 focus:outline-none"
                    style="background-color: rgba(0,60,0,0.6);">
                    <option value="abierta" {{ $incidencia->estado == 'abierta' ? 'selected' : '' }} style="background-color: #064e3b;">Abierta</option>
                    <option value="en_proceso" {{ $incidencia->estado == 'en_proceso' ? 'selected' : '' }} style="background-color: #064e3b;">En proceso</option>
                    <option value="resuelta" {{ $incidencia->estado == 'resuelta' ? 'selected' : '' }} style="background-color: #064e3b;">Resuelta</option>
                </select>
            </div>

            <!-- Descripción -->
            <div>
                <label class="block text-sm font-medium text-green-300 mb-2">Descripción</label>
                <textarea name="descripcion" rows="4"
                    class="w-full rounded-lg px-4 py-2 text-white border border-green-600 focus:ring-2 focus:ring-green-400 focus:outline-none"
                    style="background-color: rgba(0,60,0,0.6);">{{ $incidencia->descripcion }}</textarea>
            </div>

        </div>

        <!-- Botones -->
        <div class="flex justify-end space-x-4 mt-8">
            <a href="/incidencias"
                class="bg-gray-600 hover:bg-gray-500 text-white px-5 py-2 rounded-lg">
                Cancelar
            </a>
            <button type="submit"
                class="bg-green-600 hover:bg-green-500 text-white px-5 py-2 rounded-lg shadow">
                Guardar cambios
            </button>
        </div>

    </form>

</div>

@endsection