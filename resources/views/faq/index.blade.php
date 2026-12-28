<x-layouts.app title="FAQ">
    <div class="px-2 mx-auto max-w-5xl py-8 sm:py-10 md:py-12">
        <div x-data="faqPage({ items: @js($faqItems) })" @click.outside="openDropdown = false">
            @include('faq.partials.search')
            @include('faq.partials.selected-card')
            @include('faq.partials.list')
        </div>
    </div>
</x-layouts.app>
