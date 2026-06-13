<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar nota') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <form method="POST" action="{{ route('notas.update', $nota) }}">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="titulo" :value="__('Título')" />
                        <x-text-input id="titulo" name="titulo" class="block mt-1 w-full" :value="old('titulo', $nota->titulo)" required />
                        <x-input-error :messages="$errors->get('titulo')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="contenido" :value="__('Contenido')" />
                        <textarea id="contenido" name="contenido" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('contenido', $nota->contenido) }}</textarea>
                        <x-input-error :messages="$errors->get('contenido')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-primary-button>{{ __('Actualizar') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>