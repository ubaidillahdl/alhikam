<x-layouts.app title="FAQ">
    <div x-data="{
        query: '',
        openDropdown: false,
        activeIndex: -1,
        activeFaqId: null,
        items: @js($faqItems),
    
        normalize(str) {
            return (str || '').toLowerCase().trim();
        },
    
        get filteredItems() {
            const q = this.normalize(this.query);
            if (!q) return [];
    
            return this.items
                .filter((item) =>
                    this.normalize(item.question).includes(q) ||
                    this.normalize(item.category_name).includes(q) ||
                    this.normalize(item.answer).includes(q)
                )
                .slice(0, 12);
        },
    
        highlightParts(text) {
            const q = this.query.trim();
            if (!q) return [{ text, match: false }];
    
            const escaped = q.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            const regex = new RegExp(`(${escaped})`, 'ig');
            const parts = [];
            let lastIndex = 0;
    
            for (const match of text.matchAll(regex)) {
                const idx = match.index ?? 0;
                if (idx > lastIndex) {
                    parts.push({ text: text.slice(lastIndex, idx), match: false });
                }
                parts.push({ text: match[0], match: true });
                lastIndex = idx + match[0].length;
            }
    
            if (lastIndex < text.length) {
                parts.push({ text: text.slice(lastIndex), match: false });
            }
    
            return parts.length ? parts : [{ text, match: false }];
        },
    
        selectItem(item) {
            this.query = item.question;
            this.openDropdown = false;
            this.activeIndex = -1;
            this.activeFaqId = item.id;
    
            this.$nextTick(() => {
                const details = document.getElementById(`faq-${item.id}`);
                if (!details) return;
                details.open = true;
                details.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        },
    
        move(delta) {
            const len = this.filteredItems.length;
            if (!len) return;
            this.openDropdown = true;
            this.activeIndex = (this.activeIndex + delta + len) % len;
        },
    }" @click.outside="openDropdown = false">

        {{-- Search --}}
        <div class="mx-2 w-auto sm:mx-auto sm:w-[70%] md:w-[60%]">
            <label for="Search" class="block">
                <span class="text-2xl font-semibold text-gray-700 block text-center mb-2"> Butuh info apa? </span>

                <div class="relative">
                    <input type="text" id="Search" x-model="query" @focus="openDropdown = true"
                        @input="openDropdown = true; activeIndex = -1" @keydown.arrow-down.prevent="move(1)"
                        @keydown.arrow-up.prevent="move(-1)"
                        @keydown.enter.prevent="if (openDropdown && activeIndex >= 0 && filteredItems[activeIndex]) selectItem(filteredItems[activeIndex])"
                        @keydown.escape="openDropdown = false" autofocus autocomplete="off"
                        class="w-full py-2 px-3 pe-16 rounded-lg border-gray-300 shadow-sm text-md bg-white focus:border-hikam-primary focus:ring-1 focus:ring-hikam-primary focus:outline-none"
                        placeholder="Cari informasi seputar pesantren..." />

                    {{-- Tombol clear + icon search --}}
                    <div class="absolute inset-y-0 inset-e-2 flex items-center gap-1">
                        <button type="button" aria-label="Hapus pencarian" x-show="query.length > 0" x-cloak
                            @click="query = ''; openDropdown = false; activeIndex = -1; activeFaqId = null; $nextTick(() => document.getElementById('Search')?.focus())"
                            class="flex size-8 items-center justify-center rounded-full text-gray-700 transition-colors hover:bg-gray-100">
                            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="block size-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Dropdown Saran --}}
                    <div x-show="openDropdown && query.trim().length > 0" x-cloak
                        class="absolute inset-x-0 top-full z-30 mt-1 max-h-80 overflow-y-auto rounded-lg border border-hikam-line bg-white py-1.5 shadow-lg">
                        <template x-if="filteredItems.length > 0">
                            <ul>
                                <template x-for="(item, idx) in filteredItems" :key="item.id">
                                    <li>
                                        <button type="button" @click="selectItem(item)" @mouseenter="activeIndex = idx"
                                            :class="activeIndex === idx ? 'bg-hikam-primary/10' : 'hover:bg-gray-50'"
                                            class="flex w-full items-baseline gap-1.5 px-4 py-2.5 text-left text-sm text-gray-800 transition-colors">
                                            <span class="shrink-0 font-medium text-gray-500"
                                                x-text="`[${item.category_name}]`"></span>
                                            <span class="leading-snug">
                                                <template x-for="(part, pIdx) in highlightParts(item.question)"
                                                    :key="pIdx">
                                                    <span
                                                        :class="part.match ? 'font-semibold text-hikam-primary' :
                                                            'text-gray-800'"
                                                        x-text="part.text"></span>
                                                </template>
                                            </span>
                                        </button>
                                    </li>
                                </template>
                            </ul>
                        </template>

                        <div x-show="filteredItems.length === 0" class="px-4 py-3 text-sm text-gray-500">
                            Tidak ada pertanyaan yang cocok dengan "<span class="font-medium text-gray-700"
                                x-text="query"></span>".
                        </div>
                    </div>
                </div>
            </label>
        </div>

        {{-- Faq --}}
        <div class="space-y-2 mt-5 mx-2 ">
            @forelse ($categories as $category)
                <div class="group/outer rounded-lg border border-hikam-muted/10 bg-white">
                    <div
                        class="flex items-center justify-between gap-4 rounded-t-lg px-4 py-3 font-medium text-gray-900 bg-hikam-primary/20">
                        <span class="flex items-center gap-3"><span>{{ $category->name }}</span></span>
                    </div>
                    <div class="px-4 pb-4">
                        <div class="space-y-1">
                            @foreach ($category->publishedFaqs as $faq)
                                <details id="faq-{{ $faq->id }}"
                                    :class="activeFaqId === {{ $faq->id }} ?
                                        'rounded-md ring-1 ring-hikam-primary/40 bg-hikam-primary/5' : ''"
                                    class="group/inner scroll-mt-24 [&_summary::-webkit-details-marker]:hidden"
                                    @if ($loop->parent->first && $loop->first) open @endif>
                                    <summary
                                        class="flex cursor-pointer items-center justify-between gap-4 rounded-md px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                        <span class="flex items-center gap-3"><span>{{ $faq->question }}</span></span>
                                        <svg aria-hidden="true"
                                            class="size-5 shrink-0 transition-transform duration-300 group-open/inner:-rotate-180"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </summary>
                                    <div class="px-3 pb-3">
                                        <p class="text-sm text-pretty text-gray-600">
                                            {{ $faq->answer }}
                                        </p>
                                    </div>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </div>
            @empty
                <p>Belum ada data FAQ.</p>
            @endforelse
        </div>
    </div>
</x-layouts.app>
