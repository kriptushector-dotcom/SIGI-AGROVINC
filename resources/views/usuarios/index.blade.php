@extends('layouts.app')

@section('content')

<div class="p-6 rounded-lg shadow" style="background-color: rgba(0,40,0,0.6); backdrop-filter: blur(6px);">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-white">Usuarios</h2>
    </div>

    @if(session('success'))
        <div class="border border-green-400 text-green-200 px-4 py-3 rounded-lg mb-4"
            style="background-color: rgba(0,80,0,0.5);">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full">
        <thead>
            <tr style="background-color: rgba(0,0,0,0.3);" class="text-green-200">
                <th class="p-3 text-left">Nombre</th>
                <th class="p-3 text-left">Correo</th>
                <th class="p-3 text-left">Rol</th>
                <th class="p-3 text-left">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $usuario)
            <tr class="border-t border-green-700 hover:bg-green-900 hover:bg-opacity-40 text-white">
                <td class="p-3">{{ $usuario->name }}</td>
                <td class="p-3">{{ $usuario->email }}</td>
                <td class="p-3">
                    <span class="bg-green-500 text-white px-2 py-1 rounded text-sm">
                        Directora
                    </span>
                </td>
                <td class="p-3">
                    <a href="/usuarios/{{ $usuario->id }}/password"
                        class="bg-yellow-600 hover:bg-yellow-500 text-white px-3 py-1 rounded text-sm">
                        🔑 Cambiar contraseña
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection