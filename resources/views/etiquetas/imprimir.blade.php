<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Etiquetas QR</title>
    @vite('resources/css/app.css')
    <style>
        @page { margin: 10mm; }
    </style>
</head>
<body class="bg-gray-100 text-black print:bg-white">
    {{-- Barra que se ve en pantalla, pero no se imprime --}}
    <header class="sticky top-0 flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 bg-white px-4 py-3 print:hidden">
        <div>
            <h1 class="text-lg font-bold">Etiquetas QR</h1>
            <p class="text-sm text-gray-600">
                {{ $total }} {{ $total === 1 ? 'etiqueta' : 'etiquetas' }}.
                Imprime al 100 %, sin ajustar a la página.
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ url()->previous(url('/admin/bienes')) }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium hover:bg-gray-50">
                Volver
            </a>
            @if ($total)
                <a href="{{ $enlacePdf }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium hover:bg-gray-50">
                    Descargar PDF
                </a>
                <button type="button" onclick="window.print()" class="cursor-pointer rounded-lg bg-idp-azul px-4 py-2 text-sm font-medium text-white">
                    Imprimir
                </button>
            @endif
        </div>
    </header>

    <main class="overflow-x-auto p-4 print:overflow-visible print:p-0">
        @forelse ($hojas as $hoja)
            <section class="mx-auto mb-6 grid w-[188mm] grid-cols-[repeat(3,60mm)] gap-x-[4mm] gap-y-[2mm] bg-white print:mb-0 {{ $loop->last ? '' : 'break-after-page' }}">
                @foreach ($hoja as $bien)
                    <article class="flex h-[30mm] w-[60mm] items-center gap-[1mm] overflow-hidden rounded-[1mm] border border-gray-400 pr-[2mm]">
                        <div class="w-[28mm] shrink-0 [&>svg]:block [&>svg]:w-full">
                            {!! $qr->svg($bien->codigo) !!}
                        </div>
                        <div class="min-w-0 flex-1 leading-tight">
                            <p class="text-[6.5pt]">{{ config('iglesia.nombre') }}</p>
                            <p class="mt-[1mm] text-[12pt] font-bold whitespace-nowrap">{{ $bien->codigo }}</p>
                            <p class="mt-[0.5mm] line-clamp-2 text-[7.5pt]">{{ $bien->nombre }}</p>
                            @if (config('iglesia.telefono'))
                                <p class="mt-[1mm] text-[6.5pt]">Tel. {{ config('iglesia.telefono') }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </section>
        @empty
            <p class="mx-auto max-w-md rounded-lg bg-white p-6 text-center text-gray-600">
                No hay bienes para imprimir. Los que están dados de baja no llevan etiqueta.
            </p>
        @endforelse
    </main>
</body>
</html>
