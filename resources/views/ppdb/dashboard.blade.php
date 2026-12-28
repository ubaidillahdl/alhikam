<x-layouts.app title="Dashboard">
    <x-layouts.app title="Dashboard">
        <form action="{{ route('ppdb.logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="rounded-lg bg-hikam-primary px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-hikam-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hikam-primary">
                Keluar
            </button>
        </form>
    </x-layouts.app>
</x-layouts.app>
