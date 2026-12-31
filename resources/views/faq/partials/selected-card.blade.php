    <div x-cloak x-show="selectedFaq" x-transition
        class="mx-2 mt-4 rounded-lg border border-hikam-primary/25 border-l-4 border-l-hikam-primary/70 bg-white p-4 shadow-md shadow-hikam-primary/20 sm:px-6 sm:py-5">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <h3 x-text="selectedFaq?.question" class="mt-2 text-lg font-bold tracking-tight text-gray-900 sm:text-xl">
                </h3>
            </div>

            <button type="button" @click="selectedFaq = null" aria-label="Tutup hasil"
                class="flex size-8 shrink-0 cursor-pointer items-center justify-center rounded-full text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-800 focus-visible:outline-2 focus-visible:outline-hikam-primary">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor" class="block size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <p x-text="selectedFaq?.answer" class="mt-3 max-w-3xl text-[15px] leading-7 text-pretty text-gray-700">
        </p>
    </div>
