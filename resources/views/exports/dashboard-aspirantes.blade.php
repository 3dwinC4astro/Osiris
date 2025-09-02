<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte Aspirantes</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h2>Listado Completo de Aspirantes</h2>
    <table>
        <thead>
            <tr>
                <th>Identificación</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Celular</th>
                <th>Fecha Nacimiento</th>
                <th>Género</th>
                <th>Programa</th>
                <th>Campaña</th>
                <th>Último Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($aspirantes as $a)
                <tr>
                    <td>{{ $a->numero_identificacion }}</td>
                    <td>{{ $a->nombres_aspirante }} {{ $a->apellidos_aspirante }}</td>
                    <td>{{ $a->email_aspirante }}</td>
                    <td>{{ $a->numero_celular }}</td>
                    <td>{{ \Carbon\Carbon::parse($a->fecha_nacimiento)->format('d/m/Y') }}</td>
                    <td>{{ $a->genero->nombre_genero ?? 'Sin género' }}</td>
                    <td>{{ $a->programa->nombre_programa ?? 'Sin programa' }}</td>
                    <td>{{ $a->campania->nombre_campania ?? 'Sin campaña' }}</td>
                    <td>{{ optional($a->seguimientos->sortByDesc('fecha_seguimiento')->first())->estado->nombre ?? 'Sin seguimiento' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
