       {{-- Navbar utama dashboard PPDB --}}
       <header class="bg-white border-b border-hikam-muted/10 shadow-md shadow-hikam-primary/10">
           <div class="mx-auto max-w-5xl px-4 flex py-2 items-center justify-between">

               {{-- Link brand kembali ke dashboard --}}
               <a href="{{ route('ppdb.dashboard') }}"
                   class="flex items-center gap-2 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hikam-primary">

                   {{-- Logo --}}
                   <img src="{{ asset('images/alhikam.png') }}" alt="Logo Pondok Pesantren Al-Hikam"
                       class="h-8 w-auto shrink-0" />

                   {{-- Heading (muncul mulai breakpoint sm) --}}
                   <span class="hidden text-2xl sm:block font-bold tracking-tight text-hikam-muted">
                       alhikam
                   </span>
               </a>

               {{-- Right: info akun aktif & aksi keluar --}}
               <div class="flex items-center gap-2.5">

                   {{-- Phone wali yang sedang login --}}
                   <span class="font-medium text-sm text-hikam-muted tabular-nums">
                       {{ auth()->user()->phone }}
                   </span>

                   {{-- Logout: POST + CSRF agar sesi berakhir aman --}}
                   <form action="{{ route('ppdb.logout') }}" method="POST" class="shrink-0">
                       @csrf
                       <button type="submit"
                           class="cursor-pointer rounded-lg  bg-hikam-muted/10 hover:bg-hikam-primary/5  text-hikam-primary text-sm py-1.5 px-2.5  font-medium transition-colors focus-visible:outline-2 focus-visible:outline-hikam-primary ">
                           Keluar
                       </button>
                   </form>
               </div>
           </div>
       </header>
