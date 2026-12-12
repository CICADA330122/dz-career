@foreach (\App\Models\CvSection::TYPES as $type => $label)
    <section class="mt-6 bg-white shadow-sm rounded-lg p-6">
        <h3 class="font-semibold text-gray-800">{{ $label }}</h3>

        @foreach ($cv->sections->where('section_type', $type) as $section)
            <details class="mt-3 border-b pb-3">
                <summary class="cursor-pointer">{{ $section->title }}</summary>
                <form method="POST" action="{{ route('cvs.sections.update', [$cv, $section]) }}" class="mt-3 space-y-2">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="section_type" value="{{ $type }}">
                    @include('cvs.fields', ['section' => $section])
                    <button class="text-emerald-700 underline">Enregistrer</button>
                </form>
                <form method="POST" action="{{ route('cvs.sections.destroy', [$cv, $section]) }}" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600 underline">Supprimer</button>
                </form>
            </details>
        @endforeach

        <details class="mt-3">
            <summary class="cursor-pointer text-emerald-700">Ajouter</summary>
            <form method="POST" action="{{ route('cvs.sections.store', $cv) }}" class="mt-3 space-y-2">
                @csrf
                <input type="hidden" name="section_type" value="{{ $type }}">
                @include('cvs.fields', ['section' => null])
                <button class="px-4 py-2 bg-emerald-700 text-white rounded-md">Ajouter</button>
            </form>
        </details>
    </section>
@endforeach
