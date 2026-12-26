<x-layouts.app title="FAQ">
    <div x-data="faqPage({ items: @js($faqItems) })" @click.outside="openDropdown = false">
        @include('faq.partials.search')
        @include('faq.partials.selected-card')
        @include('faq.partials.list')
    </div>
</x-layouts.app>
