<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tarifs, DZ Career</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
    @php
        $labels = [
            'cv_builder' => 'Créateur de CV', 'template_classique' => 'Modèle Classique', 'preview' => 'Aperçu du CV',
            'premium_templates' => 'Modèles premium', 'pdf_export' => 'Export PDF', 'cover_letter' => 'Lettre de motivation',
            'multi_language' => 'Plusieurs langues', 'ats_analysis' => 'Analyse ATS', 'job_matching' => 'Comparaison avec une offre',
        ];
    @endphp
    <main class="max-w-5xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold text-center">Choisis ton pack</h1>
        <p class="text-center text-gray-600 mt-2">Paiement unique, sans abonnement.</p>
        @if (session('status'))
            <p class="text-center text-emerald-700 mt-4">{{ session('status') }}</p>
        @endif

        <div class="grid gap-6 mt-10 md:grid-cols-3">
            @foreach ($packages as $package)
                <section class="bg-white rounded-lg shadow-sm p-6 flex flex-col">
                    <h2 class="text-xl font-semibold">{{ $package->name }}</h2>
                    <p class="text-3xl font-bold text-emerald-700 mt-2">{{ $package->price > 0 ? number_format($package->price, 0, ',', ' ').' DA' : 'Gratuit' }}</p>
                    <p class="text-sm text-gray-600 mt-2">{{ $package->description }}</p>
                    <ul class="mt-4 space-y-1 text-sm grow">
                        @foreach (json_decode($package->features, true) ?? [] as $feature)
                            <li>✓ {{ $labels[$feature] ?? $feature }}</li>
                        @endforeach
                    </ul>
                    @if ($package->price > 0)
                        <a href="{{ route('orders.create', $package->slug) }}" class="mt-6 text-center px-4 py-2 bg-emerald-700 text-white rounded-md">Commander</a>
                    @else
                        <a href="{{ route('cvs.index') }}" class="mt-6 text-center px-4 py-2 border border-emerald-700 text-emerald-700 rounded-md">Commencer</a>
                    @endif
                </section>
            @endforeach
        </div>
    </main>
</body>
</html>
