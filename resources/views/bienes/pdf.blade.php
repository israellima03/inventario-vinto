<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Inventario de bienes</title>
    <style>
        @page { margin: 36mm 12mm 15mm; }
        body { font-family: Helvetica, sans-serif; font-size: 9pt; color: #000; }
        h1 { margin: 0; font-size: 15pt; color: #232079; }
        p { margin: 1mm 0 4mm; color: #444; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th { background: #232079; color: #fff; text-align: left; }
        th, td { padding: 1.5mm 2mm; vertical-align: top; word-wrap: break-word; }
        td { border-bottom: 0.2mm solid #ccc; }
        tr { page-break-inside: avoid; }
        .numero { text-align: right; }
        /* "fixed" repite el encabezado y el número de página en todas las hojas */
        .encabezado { position: fixed; top: -25mm; left: 0; right: 0; }
        .pie { position: fixed; bottom: -9mm; left: 0; right: 0; font-size: 8pt; color: #666; text-align: right; }
        .pie:after { content: "Página " counter(page); }
    </style>
</head>
<body>
    @php($anchos = ['10%', '26%', '14%', '15%', '16%', '8%', '11%'])

    <div class="encabezado">
        <h1>Inventario de bienes</h1>
        <p>
            {{ config('iglesia.nombre') }}. {{ now()->format('d/m/Y') }}.
            {{ $bienes->count() }} {{ $bienes->count() === 1 ? 'bien' : 'bienes' }},
            {{ $unidades }} {{ $unidades === 1 ? 'unidad' : 'unidades' }}.
        </p>
        <table>
            <tr>
                @foreach (['Código', 'Nombre', 'Categoría', 'Ambiente', 'Ministerio', 'Cant.', 'Estado'] as $i => $titulo)
                    <th style="width: {{ $anchos[$i] }}" class="{{ $i === 5 ? 'numero' : '' }}">{{ $titulo }}</th>
                @endforeach
            </tr>
        </table>
    </div>

    <div class="pie"></div>

    {{-- Una tabla por cada 25 bienes: así un PDF grande se crea más rápido --}}
    @forelse ($bienes->chunk(25) as $grupo)
        <table>
            @foreach ($grupo as $bien)
                <tr>
                    <td style="width: {{ $anchos[0] }}"><strong>{{ $bien->codigo }}</strong></td>
                    <td style="width: {{ $anchos[1] }}">{{ $bien->nombre }}</td>
                    <td style="width: {{ $anchos[2] }}">{{ $bien->categoria->nombre }}</td>
                    <td style="width: {{ $anchos[3] }}">{{ $bien->ambiente->nombre }}</td>
                    <td style="width: {{ $anchos[4] }}">{{ $bien->ministerio->nombre }}</td>
                    <td style="width: {{ $anchos[5] }}" class="numero">{{ $bien->cantidad }}</td>
                    <td style="width: {{ $anchos[6] }}">{{ $bien->estado->getLabel() }}</td>
                </tr>
            @endforeach
        </table>
    @empty
        <p>No hay bienes con esos filtros.</p>
    @endforelse
</body>
</html>
