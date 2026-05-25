<tr class="transition border-b border-green-900" style="background-color: rgba(0,50,0,0.3);" onmouseover="this.style.backgroundColor='rgba(0,80,0,0.45)'" onmouseout="this.style.backgroundColor='rgba(0,50,0,0.3)'">

    <td class="px-6 py-4 font-medium text-white">
        {{ $incidencia->titulo }}
    </td>

    <td class="px-6 py-4 text-green-200">
        {{ $incidencia->area->nombre ?? 'Sin área' }}
    </td>

    <td class="px-6 py-4 text-green-200">
        {{ $incidencia->responsable }}
    </td>

    <!-- PRIORIDAD -->
    <td class="px-6 py-4">
        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold
            @if($incidencia->prioridad == 'alta') bg-red-900 text-red-300 border border-red-500
            @elseif($incidencia->prioridad == 'media') bg-yellow-900 text-yellow-300 border border-yellow-500
            @else bg-green-900 text-green-300 border border-green-500
            @endif">
            {{ ucfirst($incidencia->prioridad) }}
        </span>
    </td>

    <!-- ESTADO -->
    <td class="px-6 py-4">
        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold
            @if($incidencia->estado == 'abierta') bg-red-900 text-red-300 border border-red-500
            @elseif($incidencia->estado == 'en_proceso') bg-yellow-900 text-yellow-300 border border-yellow-500
            @else bg-green-900 text-green-300 border border-green-500
            @endif">
            {{ ucfirst(str_replace('_', ' ', $incidencia->estado)) }}
        </span>
    </td>

    <!-- ACCIONES -->
    <td class="px-6 py-4 text-center space-x-2">
        <a href="/incidencias/{{ $incidencia->id }}"
            class="bg-gray-600 hover:bg-gray-500 text-white px-3 py-1 rounded text-xs">
            Ver
        </a>
        <a href="/incidencias/{{ $incidencia->id }}/edit"
            class="bg-blue-600 hover:bg-blue-500 text-white px-3 py-1 rounded text-xs">
            Editar
        </a>
        <form action="/incidencias/{{ $incidencia->id }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button class="bg-red-700 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                Eliminar
            </button>
        </form>
    </td>

</tr>