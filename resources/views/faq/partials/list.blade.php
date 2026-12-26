      <div class="mx-2 mt-5 space-y-2" x-cloak x-show="items.length > 0 || items.length === 0" x-transition>
          <div class="rounded-lg border border-hikam-muted/10 bg-white px-3 py-3 shadow-sm shadow-hikam-primary/20">
              {{-- Available data --}}
              <template x-if="items.length > 0">
                  <div class="flex flex-col divide-y divide-gray-200 *:border-gray-200">
                      <template x-for="(faq, index) in visibleItems" :key="faq.id">
                          <details :id="'faq-' + faq.id" @toggle="if ($event.target.open) trackView(faq.id)"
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
                              aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                              stroke-width="1.5" stroke="currentColor" class="size-6">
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
              <button x-cloak x-show="visibleCount > initialLimit" type="button" @click="collapseList()"
                  class="inline-flex cursor-pointer items-center gap-1.5 px-3 py-2 text-sm text-gray-500 transition-colors hover:text-gray-800">
                  <span>Lebih ringkas</span>
              </button>
          </div>

          {{-- Floating Button --}}
          <div x-cloak x-show="listPool.length > initialLimit && visibleCount >= initialLimit * 2"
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
