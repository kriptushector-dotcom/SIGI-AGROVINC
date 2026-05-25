@extends('layouts.app')

@section('content')

<div class="mb-6">
    <h1 class="text-3xl font-bold text-white drop-shadow">Cambiar Contraseña</h1>
    <p class="text-green-200">Usuario: {{ $usuario->name }} — {{ $usuario->email }}</p>
</div>

<div class="rounded-xl shadow p-8 max-w-md"
    style="background-color: rgba(0,40,0,0.6); backdrop-filter: blur(6px);">

    @if ($errors->any())
        <div class="border border-red-500 text-red-300 px-4 py-3 rounded-lg mb-4"
            style="background-color: rgba(120,0,0,0.4);">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="/usuarios/{{ $usuario->id }}/password" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium text-green-300 mb-2">Nueva contraseña</label>
            <input type="password" name="password"
                class="w-full rounded-lg px-4 py-2 text-white border border-green-600 focus:ring-2 focus:ring-green-400 focus:outline-none"
                style="background-color: rgba(0,60,0,0.6);">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-green-300 mb-2">Confirmar contraseña</label>
            <input type="password" name="password_confirmation"
                class="w-full rounded-lg px-4 py-2 text-white border border-green-600 focus:ring-2 focus:ring-green-400 focus:outline-none"
                style="background-color: rgba(0,60,0,0.6);">
        </div>

        <div class="flex gap-4">
            <a href="/usuarios"
                class="bg-gray-600 hover:bg-gray-500 text-white px-5 py-2 rounded-lg">
                Cancelar
            </a>
            <button type="submit"
                class="bg-yellow-600 hover:bg-yellow-500 text-white px-5 py-2 rounded-lg">
                🔑 Actualizar contraseña
            </button>
        </div>

    </form>

</div>

@endsection