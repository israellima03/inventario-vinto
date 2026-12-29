<x-filament-widgets::widget>
    <x-filament::section>
        <form wire:submit="buscar">
            <label for="codigo" class="text-base font-semibold text-gray-950">
                Buscar por código
            </label>
            <p class="mt-1 text-sm text-gray-600">
                Escribe el código de la etiqueta, por ejemplo MUE-0001.
            </p>

            <div class="mt-4 flex flex-col gap-3 sm:flex-row">
                <x-filament::input.wrapper
                    prefix-icon="heroicon-o-qr-code"
                    :valid="! $errors->has('codigo')"
                    class="flex-1"
                >
                    <x-filament::input
                        id="codigo"
                        type="text"
                        wire:model="codigo"
                        placeholder="MUE-0001"
                        autocomplete="off"
                        autocapitalize="characters"
                    />
                </x-filament::input.wrapper>

                <x-filament::button type="submit" icon="heroicon-m-magnifying-glass">
                    Buscar
                </x-filament::button>
            </div>

            @error('codigo')
                <p class="mt-2 text-sm text-danger-600" role="alert">{{ $message }}</p>
            @enderror
        </form>
    </x-filament::section>
</x-filament-widgets::widget>