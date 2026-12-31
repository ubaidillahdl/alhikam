<x-layouts.app title="Masuk PPDB">
    <main class="px-2 grid min-h-dvh place-items-center">
        <div class="w-full max-w-xs">


            {{-- Header --}}
            <div class="flex flex-col items-center text-center">
                <img src="{{ asset('images/alhikam.png') }}" alt="Logo Pondok Pesantren Al-Hikam"
                    class="h-15 w-auto object-contain drop-shadow-md">

                <h1 class="mt-2 text-2xl font-bold tracking-tight">
                    Masuk PPDB
                </h1>
                <p class="mt-1.5 text-sm text-hikam-muted">Gunakan akun PPDB yang diberikan panitia.</p>
            </div>

            {{-- Form --}}
            <x-ui.card class="mt-3" padding="normal">
                <form method="POST" action="{{ route('ppdb.login.store') }}" x-data="{ password: '', showPassword: false }"
                    x-on:submit="showPassword = false" class="space-y-3">

                    @csrf
                    {{-- Phone --}}
                    <div>
                        <label for="phone" class="text-sm block font-medium text-gray-900">Nomor HP</label>
                        <input value="{{ old('phone') }}" name="phone" id="phone" type="tel"
                            inputmode="numeric" autocomplete="tel" placeholder="0877xxxxxxxx"
                            x-on:input="$el.value = $el.value.replace(/\D/g, '')"
                            class="text-sm mt-1 border border-hikam-muted/30 bg-white py-1.5 px-2.5 block w-full rounded-lg text-gray-900 shadow-xs shadow-hikam-primary/20 focus:border-hikam-primary focus:ring-1 focus:ring-hikam-primary focus:outline-none" />
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block font-medium text-gray-900 text-sm">Kata Sandi</label>
                        <div class="relative mt-1">
                            <input x-model="password" x-on:input="if (!password.length) showPassword = false"
                                x-bind:type="showPassword ? 'text' : 'password'" id="password" type="password"
                                name="password" autocomplete="current-password" autocapitalize="none" spellcheck="false"
                                placeholder="Masukkan kata sandi"
                                class="text-sm border border-hikam-muted/30 bg-white py-1.5 px-2.5 block w-full rounded-lg pe-16 text-gray-900 shadow-xs shadow-hikam-primary/20 focus:border-hikam-primary focus:ring-1 focus:ring-hikam-primary focus:outline-none" />
                            <button x-cloak x-show="password.trim().length > 0"
                                x-on:click="showPassword = !showPassword" x-bind:aria-pressed="showPassword"
                                type="button"
                                class="text-xs absolute inset-y-1 inset-e-1 rounded-md px-2.5 font-medium text-gray-700 hover:bg-hikam-muted/5 focus-visible:outline-2 focus-visible:outline-hikam-primary">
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
                    <x-ui.button type="submit" class="w-full mt-1.5">
                        Masuk
                    </x-ui.button>
                </form>
            </x-ui.card>


            {{-- Footer --}}
            <a target="_blank" rel="noopener noreferrer" href="https://alhikam.com"
                class="block mt-2.5 text-center text-xs text-hikam-muted">
                © {{ date('Y') }} Pondok Pesantren Al Hikam
            </a>
        </div>
    </main>
</x-layouts.app>
