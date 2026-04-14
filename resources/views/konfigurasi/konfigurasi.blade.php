<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <div class="flex gap-5 items-center">
                <i class="fa-solid fa-wrench text-4xl"></i>
                {{ __('Konfigurasi') }}
            </div>
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="mt-10">
                @livewire('anggota-management')
            </div>
        </div>
    </div>
</x-app-layout>
