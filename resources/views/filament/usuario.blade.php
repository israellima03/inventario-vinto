<div class="flex items-center gap-3">
    <span class="text-right text-sm font-medium leading-tight text-gray-950">
        {{ filament()->getUserName(filament()->auth()->user()) }}
    </span>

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