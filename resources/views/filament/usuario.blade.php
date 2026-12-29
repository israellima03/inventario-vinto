<div class="flex items-center gap-3">
    {{-- El nombre abre el perfil, donde cada uno cambia su contraseña --}}
    <a href="{{ filament()->getProfileUrl() }}" class="text-right leading-tight hover:underline">
        <span class="block text-sm font-medium text-gray-950">{{ filament()->getUserName(filament()->auth()->user()) }}</span>
        <span class="block text-xs text-gray-600">{{ filament()->auth()->user()->rol?->getLabel() }}</span>
    </a>

    <form method="POST" action="{{ filament()->getLogoutUrl() }}">
        @csrf
        <x-filament::button
            type="submit"
            color="gray"
            size="sm"
            icon="heroicon-m-arrow-right-start-on-rectangle"
        >
            Salir
        </x-filament::button>
    </form>
</div>