<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ver nota') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold">{{ $nota->titulo }}</h3>
                <p class="mt-2">{{ $nota->contenido }}</p>
                <p class="mt-4 text-sm text-gray-500">{{ __('Autor') }}: {{ $nota->user->name ?? '—' }}</p>

                <a href="{{ route('notas.index') }}" class="inline-block mt-4 underline">{{ __('Volver') }}</a>
            </div>
        </div>
    </div>
</x-app-layout>