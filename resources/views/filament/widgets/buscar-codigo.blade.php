<x-filament-widgets::widget>
    <x-filament::section>
        <div x-data="escanerQr()" x-on:escanear-otro.window="abrir()">
            <form wire:submit="buscar">
                <label for="codigo" class="text-base font-semibold text-gray-950">
                    Buscar por código
                </label>
                <p class="mt-1 text-sm text-gray-600">
                    Escanea la etiqueta o escribe su código, por ejemplo MUE-0001.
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

            <div class="mt-3 flex flex-wrap gap-3" x-show="! abierto">
                <x-filament::button color="gray" icon="heroicon-m-video-camera" x-on:click="abrir()">
                    Escanear con la cámara
                </x-filament::button>

                <x-filament::button color="gray" icon="heroicon-m-photo" x-on:click="$refs.foto.click()">
                    Foto del QR
                </x-filament::button>

                <input type="file" accept="image/*" capture="environment" class="hidden" aria-label="Foto del QR" x-ref="foto" x-on:change="foto($event)">
            </div>

            <p class="mt-2 text-sm text-danger-600" role="alert" x-show="aviso" x-text="aviso" x-cloak></p>

            {{-- wire:ignore: Livewire no debe tocar el video mientras se usa --}}
            <div class="relative mt-4 max-w-md overflow-hidden rounded-xl bg-black" x-show="abierto" x-cloak wire:ignore>
                <video class="aspect-square w-full object-cover" x-ref="video" muted playsinline></video>
                <button
                    type="button"
                    x-on:click="cerrar()"
                    class="absolute top-3 right-3 z-10 flex size-10 cursor-pointer items-center justify-center rounded-full bg-white text-gray-950"
                    aria-label="Cerrar la cámara"
                >
                    <x-filament::icon icon="heroicon-m-x-mark" class="size-6" />
                </button>
            </div>
        </div>
    </x-filament::section>

    {{-- Aquí se dibuja el cuadro con los datos del bien --}}
    <x-filament-actions::modals />
</x-filament-widgets::widget>
