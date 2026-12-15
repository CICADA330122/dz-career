<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Mes CV</h2>
            <span class="text-sm flex gap-4">
                <a href="{{ route('pricing') }}" class="underline">Tarifs</a>
                <a href="{{ route('orders.index') }}" class="underline">Mes commandes</a>
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.orders') }}" class="underline">Admin</a>
                @endif
            </span>
            <a href="{{ route('cvs.create') }}" class="px-4 py-2 bg-emerald-700 text-white rounded-md text-sm">Créer un CV</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto px-4">
        @if (session('status'))
            <p class="mb-4 text-emerald-700">{{ session('status') }}</p>
        @endif

        <ul class="bg-white shadow-sm rounded-lg divide-y">
            @forelse ($cvs as $cv)
                <li class="p-4 flex items-center justify-between gap-4">
                    <div>
                        <p class="font-medium text-gray-900">{{ $cv->title }}</p>
                        <p class="text-sm text-gray-500">{{ $cv->language === 'en' ? 'Anglais' : 'Français' }}, modifié {{ $cv->updated_at->locale('fr')->diffForHumans() }}</p>
                    </div>
                    <div class="flex items-center gap-4 text-sm">
                        <a href="{{ route('cvs.preview', $cv) }}" class="underline">Aperçu</a>
                        <a href="{{ route('cvs.pdf', $cv) }}" class="underline">PDF</a>
                        <a href="{{ route('cvs.edit', $cv) }}" class="text-emerald-700 underline">Modifier</a>
                        <form method="POST" action="{{ route('cvs.destroy', $cv) }}" onsubmit="return confirm('Supprimer ce CV ?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 underline">Supprimer</button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="p-6 text-gray-600">Aucun CV pour le moment. Clique sur « Créer un CV » pour commencer.</li>
            @endforelse
        </ul>
    </div>
</x-app-layout>
