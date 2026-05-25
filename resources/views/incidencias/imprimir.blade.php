<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">

<style>
@page {
    margin: 1cm;
}

@media print {
    body {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}

body {
    font-family: Arial, sans-serif;
}

h1 {
    text-align: center;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: left;
}

th {
    background: #16a34a;
    color: white;
}
</style>

</head>
<body>

<h1>Reporte de Incidencias</h1>

<table>
    <thead>
        <tr>
            <th>Título</th>
            <th>Área</th>
            <th>Responsable</th>
            <th>Prioridad</th>
            <th>Estado</th>
        </tr>
    </thead>

    <tbody>
        @foreach($incidencias as $incidencia)
        <tr>
            <td>{{ $incidencia->titulo }}</td>
            <td>{{ $incidencia->area->nombre ?? 'Sin área' }}</td>
            <td>{{ $incidencia->responsable }}</td>
            <td>{{ ucfirst($incidencia->prioridad) }}</td>
            <td>{{ ucfirst(str_replace('_',' ', $incidencia->estado)) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<script>
    window.onload = function() {
        window.print();
    }
</script>

</body>
</html>