           {{-- Card santri (di-render per item oleh Alpine x-for) --}}
           <div
               class="rounded-lg border border-hikam-muted/10 bg-white px-3 py-3 shadow-sm shadow-hikam-primary/20 grid grid-cols-1 gap-4 md:gap-8 md:grid-cols-[1fr_1.3fr]">

               {{-- Col 1: identitas & aksi edit --}}
               <div>

                   {{-- Biodata santri --}}
                   <div class="flex gap-4">

                       {{-- Foto santri (masih placeholder) --}}
                       <img :alt="student.name" :src="student.photo_url || fallbackUrl"
                           x-on:error="handlePhotoError($event, student)"
                           class="size-27 md:size-31 rounded-lg object-cover">

                       <dl class="grow grid grid-cols-[max-content_1fr] gap-x-5 gap-y-0.5 text-sm">
                           <dt class="text-hikam-muted">Nama</dt>
                           <dd class="font-bold text-hikam-ink" x-text="student.name"></dd>

                           <dt class="text-hikam-muted">Nomor</dt>
                           <dd class="font-medium text-hikam-ink/80" x-text="student.registration_number">
                           </dd>

                           <dt class="text-hikam-muted">Status</dt>
                           <dd class="font-medium text-hikam-ink/80"
                               x-text="student.is_mondok ? 'Mondok' : 'Tidak Mondok'"></dd>

                           <dt class="text-hikam-muted">Sekolah</dt>
                           <dd class="font-medium text-hikam-ink/80" x-text="student.school_level">
                           </dd>

                           {{-- Blok disamarkan jika tidak mondok --}}
                           <dt class="text-hikam-muted" :class="student.is_mondok ? '' : 'text-white'">Blok
                           </dt>
                           <dd class="font-medium text-hikam-ink/80" x-text="student.dorm_block"></dd>
                       </dl>
                   </div>

                   {{-- Tombol upload foto dan edit data --}}
                   <div class="grid grid-cols-2 gap-2 mt-4">
                       {{-- Upload --}}
                       <div>
                           <label :for="`photo-file-${student.id}`"
                               class="rounded-lg text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hikam-primary border px-2.5 py-1.5 font-medium transition-colors w-full block text-center"
                               :class="uploadingId === student.id ?
                                   'border-gray-300 bg-gray-50 text-gray-400 opacity-60 cursor-not-allowed pointer-events-none' :
                                   (!student.is_fully_paid ?
                                       'border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed pointer-events-none' :
                                       'border-hikam-primary/30 bg-white text-hikam-primary hover:bg-hikam-primary/5 cursor-pointer'
                                   )"
                               x-text="uploadingId === student.id ? 'Mengunggah...' : (student.has_photo ? 'Ganti Foto' : 'Upload Foto')">
                           </label>

                           <input :id="`photo-file-${student.id}`" class="sr-only" type="file"
                               accept="image/jpeg,image/png,image/webp" :disabled="uploadingId === student.id"
                               @change="uploadPhoto($event, student)" />
                       </div>

                       {{-- Edit --}}
                       <a href="#"
                           class="rounded-lg  text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hikam-primary border border-hikam-primary/30 bg-white px-2.5 py-1.5 font-medium text-hikam-primary transition-colors hover:bg-hikam-primary/5 w-full block text-center ">
                           Edit Data
                       </a>
                   </div>

                   <p x-show="uploadErrors[student.id]" x-text="uploadErrors[student.id]"
                       class="mt-1.5 text-xs text-red-700"></p>
               </div>

               {{-- Col 2: progres & status pembayaran --}}
               <div class="space-y-5 border-t-2  md:border-0 border-hikam-muted/10 py-5 md:py-0 md:flex flex-col"
                   :class="student.is_mondok && student.registration_payments.school ? 'justify-between' : ''">

                   {{-- Progres bar pendaftaran --}}
                   <div role="progressbar" :aria-valuenow="student.progress" aria-valuemin="0" aria-valuemax="100"
                       aria-labelledby="UpdatingLabel">
                       <div class="flex justify-between gap-4">
                           <span id="UpdatingLabel" class="text-sm font-medium text-gray-900">Kemajuan
                               Pendaftaran</span>
                           <span class="text-sm font-medium text-hikam-muted" x-text="`${student.progress}%`"></span>
                       </div>

                       <div class="mt-2 h-2 w-full rounded-full bg-hikam-muted/15">
                           <div class="h-full rounded-full bg-hikam-secondary" :style="`width: ${student.progress}%`">
                           </div>
                       </div>

                       <span class="text-sm text-hikam-muted/80" x-text="`Tahap: ${student.stage_text}`"></span>

                   </div>

                   {{-- Rincian biaya --}}
                   <div class="p-3 rounded-lg  text-sm border-dashed  border border-hikam-muted/30 font-medium ">

                       {{-- Biaya sekolah (selalu tampil) --}}
                       <div class="flex justify-between items-center"
                           :class="student.is_mondok && student.registration_payments.school ? 'pb-2' : ''">
                           <a href="#">Rincian Biaya Sekolah</a>

                           {{-- Badge lunas sekolah --}}
                           <template x-if="student.registration_payments.school">
                               <span
                                   class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-emerald-700">
                                   <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                       viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                       class="-ms-1 me-1.5 size-4">
                                       <path stroke-linecap="round" stroke-linejoin="round"
                                           d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                   </svg>
                                   <span class="whitespace-nowrap">Lunas</span>
                               </span>
                           </template>

                           {{-- Badge belum lunas sekolah --}}
                           <template x-if="!student.registration_payments.school">
                               <span
                                   class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-red-700">
                                   <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                       viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                       class="-ms-1 me-1.5 size-4">
                                       <path stroke-linecap="round" stroke-linejoin="round"
                                           d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                   </svg>
                                   <span class="whitespace-nowrap">Belum Lunas</span>
                               </span>
                           </template>
                       </div>

                       {{-- Biaya pondok (muncul jika mondok & sekolah lunas) --}}
                       <template x-if="student.is_mondok && student.registration_payments.school">
                           <div class="flex justify-between items-center border-t border-hikam-muted/10 pt-2">
                               <a href="#">Rincian Biaya Pondok</a>

                               {{-- Badge lunas pondok --}}
                               <template x-if="student.registration_payments.pondok">
                                   <span
                                       class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-emerald-700">
                                       <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                           viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                           class="-ms-1 me-1.5 size-4">
                                           <path stroke-linecap="round" stroke-linejoin="round"
                                               d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                       </svg>
                                       <span class="whitespace-nowrap">Lunas</span>
                                   </span>
                               </template>

                               {{-- Badge belum lunas pondok --}}
                               <template x-if="!student.registration_payments.pondok">
                                   <span
                                       class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-red-700">
                                       <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                           viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                           class="-ms-1 me-1.5 size-4">
                                           <path stroke-linecap="round" stroke-linejoin="round"
                                               d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                       </svg>
                                       <span class="whitespace-nowrap">Belum Lunas</span>
                                   </span>
                               </template>
                           </div>
                       </template>
                   </div>
               </div>
           </div>
