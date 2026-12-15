<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Commander : {{ $package->name }}</h2></x-slot>

    <div class="py-8 max-w-xl mx-auto px-4">
        <form method="POST" action="{{ route('orders.store') }}" class="bg-white shadow-sm rounded-lg p-6 space-y-4">
            @csrf
            <input type="hidden" name="package_id" value="{{ $package->id }}">

            @if ($errors->any())
                <ul class="text-sm text-red-600">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            @endif

            <p class="text-2xl font-bold text-emerald-700">{{ number_format($package->price, 0, ',', ' ') }} DA</p>

            {{-- À COMPLÉTER : écris ici comment le client doit te payer (numéro BaridiMob / CCP, nom du titulaire). --}}
            <p class="text-sm text-gray-600">Effectue le paiement selon les instructions indiquées ici, puis renseigne ta référence de transaction.</p>

            <label class="block">Moyen de paiement
                <select name="payment_method" class="block w-full mt-1 border-gray-300 rounded-md">
                    <option value="baridimob">BaridiMob</option>
                    <option value="ccp">CCP</option>
                    <option value="autre">Autre</option>
                </select>
            </label>

            <label class="block">Référence de la transaction
                <x-text-input name="transaction_reference" class="block w-full mt-1" :value="old('transaction_reference')" required />
            </label>

            <button class="px-4 py-2 bg-emerald-700 text-white rounded-md">Envoyer ma commande</button>
        </form>
    </div>
</x-app-layout>
