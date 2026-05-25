<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incidencia;
use App\Models\Area;

class IncidenciaController extends Controller
{
    //Mostrar
public function index(Request $request)
{
    $query = Incidencia::with('area');

    if ($request->filled('buscar')) {
        $query->where('titulo', 'like', '%' . $request->buscar . '%');
    }

    if ($request->filled('estado')) {
        $query->where('estado', $request->estado);
    }

    if ($request->filled('prioridad')) {
        $query->where('prioridad', $request->prioridad);
    }

    if ($request->filled('area_id')) {
    $query->where('area_id', $request->area_id);
}

        $query->orderByRaw("
        CASE 
            WHEN prioridad = 'alta' THEN 1
            WHEN prioridad = 'media' THEN 2
            WHEN prioridad = 'baja' THEN 3
        END

        ")->orderByRaw("
    CASE 
        WHEN estado = 'abierta' THEN 1
        WHEN estado = 'en_proceso' THEN 2
        WHEN estado = 'resuelta' THEN 3
    END
            ")->orderBy('created_at', 'desc');

    $incidencias = $query->paginate(5)->withQueryString();
    $areas=Area::all();

    return view('incidencias.index', compact('incidencias', 'areas'));
}

        //Crear
    public function create()
{
    $areas = Area::all();
    return view('incidencias.create', compact('areas'));
}


    //Añadir nueva incidencia
    public function store(Request $request)
{
    $request->validate([
    'titulo' => 'required|string|max:255',
    'descripcion' => 'required|string',
    'area_id' => 'required|exists:areas,id',
    'prioridad' => 'required|in:baja,media,alta',
]);

    Incidencia::create([
    'titulo' => $request->titulo,
    'descripcion' => $request->descripcion,
    'area_id' => $request->area_id,
    'prioridad' => $request->prioridad,
    'estado' => $request->estado,
    'responsable' => $request->responsable
]);

    return redirect('/incidencias')
        ->with('success', 'Incidencia registrada correctamente.');
}



    //Actualizar estado
    public function updateEstado(Request $request, $id)
{
    $incidencia = Incidencia::findOrFail($id);
    $incidencia->estado = $request->estado;
    $incidencia->save();

    return redirect('/incidencias');
}

//Mostrar incidencias
public function show($id)
{
    $incidencia = Incidencia::findOrFail($id);
    return view('incidencias.show', compact('incidencia'));
}

//Editar incidencias
public function edit($id)
{
    $incidencia = Incidencia::findOrFail($id);
    $areas = Area::all();
    return view('incidencias.edit', compact('incidencia', 'areas'));
}

public function imprimir()
{
    $incidencias = Incidencia::with('area')->get();

    return view('incidencias.imprimir', compact('incidencias'));
}

//Actualizar incidencias
public function update(Request $request, $id)
{
    $request->validate([
        'titulo' => 'required|string|max:255',
        'descripcion' => 'required|string',
        'area_id' => 'required|string|max:255',
        'prioridad' => 'required|in:baja,media,alta',
        'estado' => 'required|in:abierta,en_proceso,resuelta',
        'responsable' => 'required|string',
    ]);

    $incidencia = Incidencia::findOrFail($id);

    $incidencia->update([
        'titulo' => $request->titulo,
        'descripcion' => $request->descripcion,
        'area_id' => $request->area_id,
        'prioridad' => $request->prioridad,
        'estado' => $request->estado,
        'responsable' => $request->responsable,
    ]);

    return redirect('/incidencias')
        ->with('success', 'Incidencia actualizada correctamente.');
}


//Eliminar incidencia
public function destroy($id)
{
    $incidencia = Incidencia::findOrFail($id);
    $incidencia->delete();

    return redirect('/incidencias');
}

public function reportes()
{
    $abiertas = Incidencia::where('estado', 'abierta')->count();
    $enProceso = Incidencia::where('estado', 'en_proceso')->count();
    $resueltas = Incidencia::where('estado', 'resuelta')->count();

    $total = Incidencia::count();

    $porcentajeResueltas = $total > 0 
        ? round(($resueltas / $total) * 100, 1)
        : 0;

    return view('reportes.index', compact(
        'abiertas',
        'enProceso',
        'resueltas',
        'total',
        'porcentajeResueltas'
    ));
}
}
