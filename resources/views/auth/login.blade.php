@extends('layouts.auth')

@section('content')

@if ($errors->any())
    <div class="border border-red-500 text-red-300 px-4 py-3 rounded-lg mb-4"
        style="background-color: rgba(120,0,0,0.4);">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('login') }}" class="space-y-5">
    @csrf

    <div>
        <label class="block text-sm font-medium text-green-300 mb-1">
            Correo electrónico
        </label>
        <input type="email" name="email" required autofocus
            class="w-full rounded-lg px-4 py-2 text-white border border-green-600 focus:ring-2 focus:ring-green-400 focus:outline-none"
            style="background-color: rgba(0,60,0,0.6);">
    </div>

    <div>
        <label class="block text-sm font-medium text-green-300 mb-1">
            Contraseña
        </label>
        <input type="password" name="password" required
            class="w-full rounded-lg px-4 py-2 text-white border border-green-600 focus:ring-2 focus:ring-green-400 focus:outline-none"
            style="background-color: rgba(0,60,0,0.6);">
    </div>

    <div class="flex items-center">
        <input type="checkbox" name="remember" class="mr-2 accent-green-500">
        <label class="text-sm text-green-300">Recordarme</label>
    </div>

    <button type="submit"
        class="w-full bg-green-600 hover:bg-green-500 text-white font-semibold py-3 rounded-lg transition shadow-lg">
        Iniciar sesión
    </button>

</form>

@endsection