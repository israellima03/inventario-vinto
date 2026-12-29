{{-- El PDF no entiende Tailwind: por eso lleva CSS simple, con medidas en milímetros --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Etiquetas QR</title>
    <style>
        @page { margin: 0; }
        body { margin: 0; font-family: Helvetica, sans-serif; color: #000; }
        .hoja { position: relative; height: 270mm; }
        .salto { page-break-after: always; }
        .etiqueta { position: absolute; width: 60mm; height: 30mm; border: 0.2mm solid #999; border-radius: 1mm; }
        .qr { position: absolute; left: 1mm; top: 1mm; width: 28mm; height: 28mm; }
        .datos { position: absolute; left: 30mm; top: 4mm; width: 29mm; line-height: 1.15; }
        .chico { font-size: 6.5pt; }
        .codigo { font-size: 12pt; font-weight: bold; margin: 1mm 0; }
        .nombre { font-size: 7.5pt; margin-bottom: 1mm; }
    </style>
</head>
<body>
@foreach ($hojas as $hoja)
    <div class="hoja {{ $loop->last ? '' : 'salto' }}">
        @foreach ($hoja->values() as $i => $bien)
            <div class="etiqueta" style="left: {{ 14 + ($i % 3) * 64 }}mm; top: {{ 12 + intdiv($i, 3) * 32 }}mm;">
                <img class="qr" src="data:image/svg+xml;base64,{{ base64_encode($qr->svg($bien->codigo)) }}" alt="">
                <div class="datos">
                    <div class="chico">{{ config('iglesia.nombre') }}</div>
                    <div class="codigo">{{ $bien->codigo }}</div>
                    <div class="nombre">{{ Str::limit($bien->nombre, 36) }}</div>
                    @if (config('iglesia.telefono'))
                        <div class="chico">Tel. {{ config('iglesia.telefono') }}</div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endforeach
</body>
</html>
