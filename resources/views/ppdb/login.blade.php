<x-layouts.app title="Masuk PPDB">
    <main class="px-2 grid min-h-dvh place-items-center">
        <div class="w-full max-w-sm">
            {{-- Header --}}
            <div class="flex flex-col items-center text-center">
                <img src="{{ asset('images/alhikam.png') }}" alt="Logo Pondok Pesantren Al-Hikam"
                    class="h-16 w-auto object-contain drop-shadow-md">

                <h1 class="mt-2 text-2xl font-bold tracking-tight">
                    Masuk PPDB
                </h1>
                <p class="mt-1.5 text-sm text-hikam-muted">Gunakan akun PPDB yang diberikan panitia.</p>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('ppdb.login.store') }}" x-data="{ password: '', showPassword: false }"
                x-on:submit="showPassword = false"
                class="mt-4 space-y-4 bg-white rounded-lg border border-hikam-muted/10 shadow-sm shadow-hikam-primary/20  p-6">

                @csrf
                {{-- Phone --}}
                <div>
                    <label for="phone" class="block font-medium text-gray-900">Nomor HP</label>
                    <input value="{{ old('phone') }}" name="phone" id="phone" type="tel" inputmode="numeric"
                        autocomplete="tel" placeholder="0877xxxxxxxx"
                        x-on:input="$el.value = $el.value.replace(/\D/g, '')"
                        class="mt-1 border border-hikam-muted/30 bg-white py-2 px-3 block w-full rounded-lg text-gray-900 shadow-xs shadow-hikam-primary/20 focus:border-hikam-primary focus:ring-1 focus:ring-hikam-primary focus:outline-none" />
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block font-medium text-gray-900">Kata Sandi</label>
                    <div class="relative mt-1">
                        <input x-model="password" x-on:input="if (!password.length) showPassword = false"
                            x-bind:type="showPassword ? 'text' : 'password'" id="password" type="password"
                            name="password" autocomplete="current-password" autocapitalize="none" spellcheck="false"
                            placeholder="Masukkan kata sandi"
                            class="border border-hikam-muted/30 bg-white py-2 px-3 block w-full rounded-lg pe-16 text-gray-900 shadow-xs shadow-hikam-primary/20 focus:border-hikam-primary focus:ring-1 focus:ring-hikam-primary focus:outline-none" />
                        <button x-cloak x-show="password.trim().length > 0" x-on:click="showPassword = !showPassword"
                            x-bind:aria-pressed="showPassword" type="button"
                            class="absolute inset-y-1 inset-e-1 rounded-md px-3 text-sm font-medium text-gray-700 hover:bg-hikam-muted/5 focus-visible:outline-2 focus-visible:outline-hikam-primary">
                            <span x-text="showPassword ? 'Sembunyikan' : 'Lihat'"></span><span class="sr-only">
                                password</span>
                        </button>
                    </div>
                    @if ($errors->has('phone') || $errors->has('password'))
                        <p class="mt-1 text-xs text-red-600">
                            {{ $errors->first('phone') ?: $errors->first('password') }}
                        </p>
                    @endif
                </div>

                {{-- Button --}}
                <button type="submit"
                    class="mt-1.5 w-full rounded-lg bg-hikam-primary py-2 px-3 font-medium text-white transition-colors hover:bg-hikam-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hikam-primary">
                    Masuk
                </button>
            </form>

            {{-- Footer --}}
            <a target="_blank" rel="noopener noreferrer" href="https://alhikam.com"
                class="block mt-4 text-center text-sm text-hikam-muted">
                © {{ date('Y') }} Pondok Pesantren Al Hikam
            </a>
        </div>
    </main>
</x-layouts.app>
