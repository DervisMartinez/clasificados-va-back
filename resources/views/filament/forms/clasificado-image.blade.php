@if ($getRecord() && $getRecord()->photos->isNotEmpty())
    <div
        x-data="{ currentIndex: 0, photos: {{ $getRecord()->photos->pluck('url') }} }"
        class="relative w-full max-w-xl mx-auto"
    >
        <!-- Imagen actual -->
        <img
            :src="photos[currentIndex]"
            alt="Foto del clasificado"
            class="w-full h-64 object-cover rounded shadow"
        >

        <!-- Indicadores -->
        <div class="absolute bottom-2 left-1/2 -translate-x-1/2 flex space-x-2">
            <template x-for="(photo, index) in photos" :key="index">
                <button
                    @click="currentIndex = index"
                    :class="currentIndex === index ? 'bg-white' : 'bg-gray-400'"
                    class="w-3 h-3 rounded-full"
                ></button>
            </template>
        </div>
    </div>
@else
    <p class="text-gray-500">Sin fotos</p>
@endif
