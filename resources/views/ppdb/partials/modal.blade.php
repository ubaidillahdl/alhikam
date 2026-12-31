{{-- Input file tunggal untuk alur modal -> file picker -> uploadPhoto --}}
<input type="file" class="sr-only" x-ref="photoInput" accept="image/jpeg,image/png,image/webp"
    @change="uploadPhoto($event, pendingUploadStudent)" />

<dialog x-ref="photoGuideModal" x-init="$watch('photoGuideOpen', val => val ? $el.showModal() : $el.close())" @close="photoGuideOpen = false" closedby="any"
    aria-labelledby="modalTitle" aria-describedby="modalDescription"
    class="m-auto  max-w-sm backdrop:bg-black/50 space-y-2 rounded-lg border border-hikam-muted/10 bg-white px-3 py-3 shadow-sm shadow-hikam-primary/20">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <h2 id="modalTitle" class="text-lg font-semibold text-gray-900">Ketentuan Foto</h2>

        <button type="button" @click="closePhotoGuideModal()"
            class="cursor-pointer rounded-full p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-900 focus-visible:outline-2 focus-visible:outline-hikam-primary">
            <span class="sr-only">Tutup</span>
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div class="">
        <div class="flex rounded-xl overflow-hidden border border-hikam-muted/20">
            <div class="relative ">
                <img class="object-cover h-35 aspect-3/4"
                    :src="pendingUploadStudent?.gender === 'P' ?
                        '{{ asset('images/contohpi.png') }}' :
                        '{{ asset('images/contohpa.png') }}'"
                    alt="">

                <span
                    class="absolute bottom-1.5 left-1.5 rounded-full bg-hikam-ink/60 px-2 py-0.5 text-xs font-medium tracking-wide text-white backdrop-blur-xs">
                    Contoh
                </span>
            </div>


            <div class="text-xs p-2">
                <ul class="space-y-1.5 text-hikam-muted marker:text-hikam-primary">
                    <li
                        x-text="['p', 'perempuan', 'putri', 'f', 'female'].includes(String(pendingUploadStudent?.gender ?? '').trim().toLowerCase())
            ? '● Kerudung putih & kemeja putih'
            : '● Peci hitam & kemeja putih'">
                    </li>
                    <li>● Latar belakang merah polos</li>
                    <li>● Wajah menghadap depan & terlihat jelas</li>
                    <li>● JPG, PNG, atau WEBP · Maks. 2 MB</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="flex justify-end gap-3 pt-3">
        <x-ui.button type="button" @click="closePhotoGuideModal()" variant="secondary">
            Batal
        </x-ui.button>

        <x-ui.button type="button" @click="confirmPhotoGuideAndPick($refs.photoInput)">
            Lanjutkan
        </x-ui.button>
    </div>
</dialog>
