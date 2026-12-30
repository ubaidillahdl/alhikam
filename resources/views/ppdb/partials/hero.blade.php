{{-- Hero section: judul halaman, deskripsi singkat, dan tombol aksi utama --}}
<section class="py-5 mx-auto max-w-5xl text-center px-4">
    {{-- Heading utama --}}
    <h1 class="text-2xl font-bold text-gray-900">
        Pendaftaran Santri Baru
    </h1>

    {{-- Subjudul / deskripsi --}}
    <p class="pt-1 pb-5 text-hikam-muted text-sm">
        Buat pendaftaran baru atau pantau kemajuannya langsung di bawah.
    </p>

    {{-- Grup tombol CTA --}}
    <div class="flex flex-wrap items-center justify-center gap-3">

        {{-- Tombol buat pendaftaran baru (rute/aksi menyusul) --}}
        <button type="button"
            class="text-sm cursor-pointer flex items-center gap-1 rounded-lg bg-hikam-primary py-1.5 ps-1.5 pe-2.5 font-medium text-white transition-colors hover:bg-hikam-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hikam-primary">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="24px" width="24px"
                fill="currentColor" class="size-4.5">
                <path
                    d="M14,22V18.93l5.53-5.5q0.22-0.22 0.5-0.32T20.58,13q0.3,0 0.57,0.11q0.27,0.11 0.5,0.34l0.93,0.93q0.2,0.22 0.31,0.5T23,15.43t-0.1,0.56T22.58,16.5L17.08,22H14Zm7.5-6.58L20.58,14.5l0.92,0.92Zm-6,5.08h0.95l3.03-3.05l-0.45-0.47l-0.48-0.45L15.5,19.55V20.5ZM6,22q-0.82,0-1.41-0.59T4,20V4Q4,3.17 4.59,2.59T6,2h8l6,6v3H18V9H13V4H6V20h6v2H6Zm7-10Zm6.03,4.98l-0.48-0.45l0.93,0.93l-0.45-0.47Z" />
            </svg>
            Isi Formulir
        </button>

        {{-- Link ke halaman panduan pendaftaran --}}
        <a href="#"
            class="rounded-lg  text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hikam-primary border border-hikam-primary/30 bg-white px-2.5 py-1.5 font-medium text-hikam-primary transition-colors hover:bg-hikam-primary/5">
            Baca Panduan
        </a>
    </div>
</section>
