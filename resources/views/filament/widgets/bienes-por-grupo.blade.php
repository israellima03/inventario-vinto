<x-filament-widgets::widget>
    <x-filament::section :heading="$titulo">
        <ul class="-mx-2 -my-2">
            @forelse ($filas as $fila)
                <li>
                    <a href="{{ $fila['url'] }}" class="block rounded-lg px-2 py-2 hover:bg-gray-50">
                        <div class="flex items-baseline justify-between gap-3 text-sm">
                            <span class="min-w-0 truncate font-medium text-gray-950">{{ $fila['nombre'] }}</span>
                            <span class="shrink-0 text-gray-600">
                                <strong class="font-semibold text-gray-950">{{ $fila['bienes'] }}</strong>
                                {{ $fila['bienes'] === 1 ? 'bien' : 'bienes' }}
                                @if ($fila['unidades'] !== $fila['bienes'])
                                    · {{ $fila['unidades'] }} unidades
                                @endif
                            </span>
                        </div>
                        <div class="mt-2 h-2 rounded-sm bg-gray-100" aria-hidden="true">
                            <div class="h-2 rounded-r-sm bg-primary-600" style="width: {{ $fila['porcentaje'] }}%"></div>
                        </div>
                    </a>
                </li>
            @empty
                <li class="px-2 py-2 text-sm text-gray-600">Todavía no hay nada registrado aquí.</li>
            @endforelse
        </ul>
    </x-filament::section>
</x-filament-widgets::widget>