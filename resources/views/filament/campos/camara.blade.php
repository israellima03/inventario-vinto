<div x-data="camaraFoto()" wire:ignore class="w-full">
    <div x-show="! abierta">
        <x-filament::button color="gray" size="sm" icon="heroicon-m-camera" x-on:click="abrir()">
            Tomar foto
        </x-filament::button>
    </div>

    <input type="file" accept="image/*" capture="environment" class="hidden" aria-label="Tomar foto" x-ref="captura" x-on:change="capturada($event)">

    <p class="mt-2 text-sm text-danger-600" role="alert" x-show="aviso" x-text="aviso" x-cloak></p>

    <div class="relative max-w-md overflow-hidden rounded-xl bg-black" x-show="abierta" x-cloak>
        <video class="aspect-[4/3] w-full object-contain" x-ref="video" muted playsinline></video>

        <button
            type="button"
            x-on:click="cerrar()"
            class="absolute top-3 right-3 flex size-10 cursor-pointer items-center justify-center rounded-full bg-white text-gray-950"
            aria-label="Cerrar la cámara"
        >
            <x-filament::icon icon="heroicon-m-x-mark" class="size-6" />
        </button>

        <div class="flex justify-center p-3">
            <x-filament::button icon="heroicon-m-camera" x-on:click="tomar()" x-bind:disabled="! lista">
                Capturar
            </x-filament::button>
        </div>
    </div>
</div>
