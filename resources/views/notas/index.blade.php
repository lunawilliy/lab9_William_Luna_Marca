<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mis Notas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6">

                @can('crear-notas')
                <a href="{{ route('notas.create') }}" class="inline-block mb-4 px-4 py-2 bg-indigo-600 text-white rounded">
                    {{ __('Nueva nota') }}
                </a>
                @endcan

                <table class="w-full text-left">
                    <thead>
                        <tr>
                            <th>{{ __('Título') }}</th>
                            <th>{{ __('Autor') }}</th>
                            <th>{{ __('Acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($notas as $nota)
                        <tr>
                            <td>{{ $nota->titulo }}</td>
                            <td>{{ $nota->user->name ?? '—' }}</td>
                            <td>
                                <a href="{{ route('notas.show', $nota) }}">{{ __('Ver') }}</a>

                                @can('editar-notas')
                                | <a href="{{ route('notas.edit', $nota) }}">{{ __('Editar') }}</a>
                                @endcan

                                @can('eliminar-notas')
                                |
                                <form action="{{ route('notas.destroy', $nota) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">{{ __('Eliminar') }}</button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>