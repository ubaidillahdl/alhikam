<x-layouts.app title="FAQ">
    <div x-data="faqPage({ items: @js($faqItems) })" @click.outside="openDropdown = false">

        {{-- Search --}}
        <div class="mx-2 w-auto sm:mx-auto sm:w-[70%] md:w-[60%]">
            <label for="Search" class="mb-2 block text-center text-2xl font-semibold text-gray-700">
                Butuh info apa?
            </label>

            <div class="relative">
                <input type="text" id="Search" x-ref="searchInput" x-model="query" @focus="openDropdown = true"
                    @input="openDropdown = true; activeIndex = -1" @keydown.arrow-down.prevent="move(1)"
                    @keydown.arrow-up.prevent="move(-1)"
                    @keydown.enter.prevent="if (openDropdown && activeIndex >= 0 && filteredItems[activeIndex]) selectItem(filteredItems[activeIndex])"
                    @keydown.escape="openDropdown = false" autofocus autocomplete="off"
                    class="w-full scroll-mt-24 rounded-lg border-gray-300 bg-white py-2 ps-3 pe-16 shadow-sm shadow-hikam-primary/20 focus:border-hikam-primary focus:ring-1 focus:ring-hikam-primary focus:outline-none"
                    placeholder="Cari informasi seputar pesantren..." />

                <div x-cloak x-show="query.length > 0" class="absolute inset-y-0 inset-e-2 flex items-center gap-1">
                    <button type="button" aria-label="Hapus pencarian" @click.stop="clearSearch()"
                        class="flex size-8 cursor-pointer items-center justify-center rounded-full text-gray-700 transition-colors hover:bg-gray-100">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="block size-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Dropdown Saran --}}
                <div x-cloak x-show="openDropdown && query.trim().length > 0" x-transition
                    class="absolute inset-x-0 top-full z-30 mt-2 max-h-80 overflow-y-auto rounded-lg border border-hikam-line bg-white shadow-lg shadow-hikam-primary/20">
                    {{-- List pertanyaan --}}
                    <ul x-cloak x-show="filteredItems.length > 0" x-transition>
                        <template x-for="(item, idx) in filteredItems" :key="item.id">
                            <li>
                                <button type="button" @click.prevent.stop="selectItem(item)"
                                    :class="idx === activeIndex ? 'bg-hikam-primary/5' : ''"
                                    class="flex w-full cursor-pointer items-baseline gap-1.5 px-4 py-2.5 text-left text-sm">
                                    <span class="leading-snug">
                                        <template x-for="(part, pIdx) in highlightParts(item.question)"
                                            :key="pIdx">
                                            <span
                                                :class="part.match ? 'font-semibold text-hikam-primary' :
                                                    'text-hikam-muted'"
                                                x-text="part.text"></span>
                                        </template>
                                    </span>
                                </button>
                            </li>
                        </template>
                    </ul>

                    {{-- Pertanyaan tidak ada --}}
                    <div x-cloak x-show="filteredItems.length === 0" x-transition
                        class="px-4 py-3 text-sm text-gray-500">
                        Tidak ada pertanyaan yang cocok dengan "<span class="font-medium text-gray-700"
                            x-text="query"></span>".

                        <div
                            class="mt-4 flex flex-wrap items-center gap-1 text-sm border-t border-hikam-line bg-gray-50/70 px-4 py-2.5">
                            <span class="text-gray-400">Butuh bantuan langsung?</span>
                            <a href="https://wa.me/6287756202034" target="_blank" rel="noopener"
                                class="font-medium text-hikam-primary hover:underline">
                                Tanya pengurus via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card Hasil Pilihan Pencarian --}}
        <div x-cloak x-show="selectedFaq" x-transition
            class="mx-2 mt-4 rounded-lg border border-hikam-primary/25 border-l-4 border-l-hikam-primary/70 bg-white p-4 shadow-md shadow-hikam-primary/20 sm:px-6 sm:py-5">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <h3 x-text="selectedFaq?.question"
                        class="mt-2 text-lg font-bold tracking-tight text-gray-900 sm:text-xl"></h3>
                </div>

                <button type="button" @click="selectedFaq = null" aria-label="Tutup hasil"
                    class="flex size-8 shrink-0 cursor-pointer items-center justify-center rounded-full text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-800">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor" class="block size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <p x-text="selectedFaq?.answer" class="mt-3 max-w-3xl text-[15px] leading-7 text-pretty text-gray-700">
            </p>
        </div>

        {{-- FAQ --}}
        <div class="mx-2 mt-5 space-y-2" x-cloak x-show="items.length > 0 || items.length === 0" x-transition>
            <div class="rounded-lg border border-hikam-muted/10 bg-white px-3 py-3 shadow-sm shadow-hikam-primary/20">
                {{-- Available data --}}
                <template x-if="items.length > 0">
                    <div class="flex flex-col divide-y divide-gray-200 *:border-gray-200">
                        <template x-for="(faq, index) in visibleItems" :key="faq.id">
                            <details :id="'faq-' + faq.id"
                                :class="highlightedFaqId === faq.id ?
                                    'rounded-lg bg-hikam-primary/5 ring-1 ring-hikam-primary/50 transition-all duration-300' :
                                    'transition-all duration-200'"
                                class="group [&_summary::-webkit-details-marker]:hidden py-1 ">

                                {{-- Question --}}
                                <summary
                                    class="flex items-center justify-between  gap-4 text-gray-700 cursor-pointer rounded-lg hover:bg-hikam-muted/5 px-2 py-2.5">
                                    <span class="font-medium" x-text="faq.question"></span>

                                    <svg aria-hidden="true"
                                        class="text-hikam-muted/50 size-5 shrink-0 transition-transform duration-300 group-open:-rotate-180"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </summary>

                                {{-- Answer --}}
                                <div class="px-2 pb-5">
                                    <p class="text-sm leading-relaxed  text-gray-600" x-text="faq.answer">
                                    </p>
                                </div>
                            </details>
                        </template>
                    </div>
                </template>

                {{-- Empty state --}}
                <template x-if="items.length === 0">
                    <div class="text-center py-4">
                        <span
                            class="mx-auto flex size-12 items-center justify-center rounded-xl bg-hikam-primary/10 text-hikam-primary ring-1 ring-hikam-primary/20"><svg
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg></span>
                        <p class="mt-2 text-pretty text-gray-600">Belum ada data FAQ.</p>
                    </div>
                </template>
            </div>

            {{-- Aksi Bawah Daftar FAQ --}}
            <div x-cloak x-show="listPool.length > initialLimit"
                class="mt-4 flex flex-wrap items-center justify-center gap-2.5">

                {{-- Lainnya --}}
                <button x-cloak x-show="remainingCount > 0" type="button" @click="loadMore()"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-hikam-primary/30 bg-white px-3 py-2 text-sm font-medium text-hikam-primary transition-colors hover:bg-hikam-primary/5">
                    <span>Lihat pertanyaan lainnya</span>
                </button>

                {{-- Ringkas --}}
                <button x-cloak x-show="visibleCount > initialLimit" type="button"@click="collapseList()"
                    class="inline-flex cursor-pointer items-center gap-1.5 px-3 py-2 text-sm text-gray-500 transition-colors hover:text-gray-800">
                    <span>Lebih ringkas</span>
                </button>
            </div>

            {{-- Floating Button --}}
            <div x-cloak x-show="listPool.length > initialLimit && visibleCount > initialLimit"
                class="pointer-events-none sticky bottom-6 z-30 flex justify-end pr-3">
                <button type="button" @click="scrollToSearch()" aria-label="Kembali ke pencarian"
                    class="pointer-events-auto inline-flex cursor-pointer items-center gap-1.5 rounded-full border-none bg-hikam-primary2 px-3 py-3 text-sm font-medium text-white shadow-lg shadow-hikam-primary/15 backdrop-blur-sm transition-colors hover:bg-hikam-muted">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="4" stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</x-layouts.app>
