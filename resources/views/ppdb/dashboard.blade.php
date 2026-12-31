    <x-layouts.app title="Beranda PPDB">
        <div class="min-h-dvh" x-data="dashboardPage(@js($dashboardData))">
            @include('ppdb.partials.navbar')
            <main>
                @include('ppdb.partials.hero')
                <div class="px-4 py-2 mx-auto max-w-5xl space-y-4">
                    <template x-for="student in dashboardData" :key="student.id">
                        @include('ppdb.partials.student-card')
                    </template>
                    @include('ppdb.partials.modal')
                </div>
            </main>
        </div>
    </x-layouts.app>
