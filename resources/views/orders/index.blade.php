<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Mes commandes</h2></x-slot>

    <div class="py-8 max-w-4xl mx-auto px-4">
        @if (session('status'))
            <p class="mb-4 text-emerald-700">{{ session('status') }}</p>
        @endif

        <ul class="bg-white shadow-sm rounded-lg divide-y">
            @forelse ($orders as $order)
                <li class="p-4 flex items-center justify-between">
                    <div>
                        <p class="font-medium">{{ $order->order_number }}</p>
                        <p class="text-sm text-gray-500">{{ $items[$order->id]->pluck('package_name')->join(', ') }}, {{ number_format($order->total_amount, 0, ',', ' ') }} DA</p>
                    </div>
                    <span class="text-sm">{{ ['pending' => 'En attente de vérification', 'paid' => 'Payée', 'rejected' => 'Refusée'][$order->status] ?? $order->status }}</span>
                </li>
            @empty
                <li class="p-6 text-gray-600">Aucune commande pour le moment.</li>
            @endforelse
        </ul>
    </div>
</x-app-layout>
