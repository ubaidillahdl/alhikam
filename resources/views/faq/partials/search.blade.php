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
                 class="w-full scroll-mt-24 rounded-lg border border-hikam-muted/10 bg-white py-2 ps-3 pe-16 shadow-sm shadow-hikam-primary/20 focus:border-hikam-primary focus:ring-1 focus:ring-hikam-primary focus:outline-none"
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
                 <div x-cloak x-show="filteredItems.length === 0" x-transition class="text-sm text-gray-500">
                     <p class="px-4 py-3 "> Tidak ada pertanyaan yang cocok dengan "<span
                             class="font-medium text-red-600" x-text="query"></span>".</p>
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
