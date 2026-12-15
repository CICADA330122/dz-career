<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $cv->exists ? 'Modifier le CV' : 'Nouveau CV' }}</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto px-4">
        <form method="POST" action="{{ $cv->exists ? route('cvs.update', $cv) : route('cvs.store') }}" class="bg-white shadow-sm rounded-lg p-6 space-y-4">
            @csrf
            @if ($cv->exists)
                @method('PUT')
            @endif

            @if ($errors->any())
                <ul class="text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <label class="block">Titre du CV
                <x-text-input name="title" class="block w-full mt-1" :value="old('title', $cv->title)" required />
            </label>

            <label class="block">Langue
                <select name="language" class="block w-full mt-1 border-gray-300 rounded-md">
                    <option value="fr" @selected(old('language', $cv->language) !== 'en')>Français</option>
                    <option value="en" @selected(old('language', $cv->language) === 'en')>Anglais</option>
                </select>
            </label>

            <label class="block">Modèle
                <select name="template_id" class="block w-full mt-1 border-gray-300 rounded-md">
                    @foreach (\Illuminate\Support\Facades\DB::table('templates')->where('is_active', true)->orderBy('id')->get() as $template)
                        <option value="{{ $template->id }}" @selected(old('template_id', $cv->template_id) == $template->id)>{{ $template->name }}</option>
                    @endforeach
                </select>
            </label>

            @foreach (['full_name' => 'Nom complet', 'email' => 'E-mail', 'phone' => 'Téléphone', 'city' => 'Ville'] as $field => $label)
                <label class="block">{{ $label }}
                    <x-text-input name="personal_info[{{ $field }}]" class="block w-full mt-1" :value="old('personal_info.'.$field, $cv->personal_info[$field] ?? '')" />
                </label>
            @endforeach

            <label class="block">Profil (résumé)
                <textarea name="summary" rows="5" class="block w-full mt-1 border-gray-300 rounded-md">{{ old('summary', $cv->summary) }}</textarea>
            </label>

            <div class="flex items-center gap-4">
                <button class="px-4 py-2 bg-emerald-700 text-white rounded-md">Enregistrer le CV</button>
                <a href="{{ route('cvs.index') }}" class="text-gray-600 underline">Annuler</a>
            </div>
        </form>

        @if (session('status'))
            <p class="mt-4 text-emerald-700">{{ session('status') }}</p>
        @endif

        @if ($cv->exists)
            <p class="mt-4 flex gap-4">
                <a href="{{ route('cvs.preview', $cv) }}" class="underline">Aperçu</a>
                <a href="{{ route('cvs.pdf', $cv) }}" class="underline">Télécharger en PDF</a>
            </p>
        @endif

        @includeWhen($cv->exists, 'cvs.sections')
    </div>
</x-app-layout>
