<x-filament::page>
    {{ $this->form }}

    <div class="mt-4">
        <x-filament::button wire:click="sendEmails">
            Enviar
        </x-filament::button>
    </div>
</x-filament::page>
