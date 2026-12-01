<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold leading-tight text-ink">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl border border-line bg-white shadow-sm">
                <div class="p-6 text-ink">
                    {{ __("Anda sudah masuk!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
