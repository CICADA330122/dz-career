<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Admin : commandes</h2></x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        @if (session('status'))
            <p class="mb-4 text-emerald-700">{{ session('status') }}</p>
        @endif

        <ul class="bg-white shadow-sm rounded-lg divide-y">
            @forelse ($orders as $order)
                <li class="p-4 flex items-center justify-between gap-4">
                    <div class="text-sm">
                        <p class="font-medium">{{ $order->order_number }}, {{ number_format($order->total_amount, 0, ',', ' ') }} DA</p>
                        <p>{{ $order->name }} ({{ $order->email }})</p>
                        <p class="text-gray-500">{{ $order->payment_method }} : {{ $order->transaction_reference }}</p>
                    </div>
                    @if ($order->status === 'pending')
                        <div class="flex gap-3 text-sm">
                            <form method="POST" action="{{ route('admin.orders.verify', $order->id) }}">@csrf<button class="px-3 py-1 bg-emerald-700 text-white rounded-md">Valider</button></form>
                            <form method="POST" action="{{ route('admin.orders.reject', $order->id) }}" onsubmit="return confirm('Refuser cette commande ?')">@csrf<button class="px-3 py-1 border border-red-600 text-red-600 rounded-md">Refuser</button></form>
                        </div>
                    @else
                        <span class="text-sm">{{ $order->status === 'paid' ? 'Payée' : 'Refusée' }}</span>
                    @endif
                </li>
            @empty
                <li class="p-6 text-gray-600">Aucune commande.</li>
            @endforelse
        </ul>
    </div>
</x-app-layout>
