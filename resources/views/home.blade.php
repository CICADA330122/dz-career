<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DZ Career, crée ton CV professionnel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
    <header class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
        <span class="font-bold text-emerald-700 text-xl">DZ Career</span>
        <nav class="flex gap-4 text-sm">
            <a href="{{ route('pricing') }}" class="underline">Tarifs</a>
            @auth
                <a href="{{ route('cvs.index') }}" class="underline">Mes CV</a>
            @else
                <a href="{{ route('login') }}" class="underline">Connexion</a>
            @endauth
        </nav>
    </header>

    <main class="max-w-3xl mx-auto px-4 py-16 text-center">
        <h1 class="text-4xl font-bold">Crée ton CV professionnel en quelques minutes</h1>
        <p class="mt-4 text-lg text-gray-600">Pour les étudiants et jeunes diplômés. Modèles adaptés aux ATS, en français et en anglais, export PDF.</p>
        <div class="mt-8 flex justify-center gap-4">
            <a href="{{ auth()->check() ? route('cvs.create') : route('register') }}" class="px-6 py-3 bg-emerald-700 text-white rounded-md">Créer mon CV</a>
            <a href="{{ route('pricing') }}" class="px-6 py-3 border border-emerald-700 text-emerald-700 rounded-md">Voir les tarifs</a>
        </div>
    </main>
</body>
</html>
