<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create(string $slug)
    {
        $package = DB::table('packages')->where('slug', $slug)->where('is_active', true)->first();
        abort_unless($package, 404);

        if ($package->price <= 0) {
            return redirect()->route('cvs.index');
        }

        return view('orders.create', compact('package'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'package_id' => ['required', 'integer'],
            'payment_method' => ['required', 'in:baridimob,ccp,autre'],
            'transaction_reference' => ['required', 'string', 'max:150'],
        ]);

        $package = DB::table('packages')->where('id', $data['package_id'])->where('is_active', true)->first();
        abort_unless($package && $package->price > 0, 404);

        DB::transaction(function () use ($request, $data, $package) {
            $now = now();
            $orderId = DB::table('orders')->insertGetId([
                'user_id' => $request->user()->id,
                'order_number' => 'DZ-'.$now->format('ymd').'-'.strtoupper(Str::random(5)),
                'total_amount' => $package->price,
                'currency' => $package->currency,
                'status' => 'pending',
                'created_at' => $now, 'updated_at' => $now,
            ]);
            // On garde le nom et le prix du pack au moment de l'achat.
            DB::table('order_items')->insert([
                'order_id' => $orderId, 'package_id' => $package->id, 'package_name' => $package->name,
                'unit_price' => $package->price, 'quantity' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
            DB::table('payments')->insert([
                'order_id' => $orderId, 'payment_method' => $data['payment_method'],
                'transaction_reference' => $data['transaction_reference'], 'amount' => $package->price,
                'status' => 'pending', 'created_at' => $now, 'updated_at' => $now,
            ]);
        });

        return redirect()->route('orders.index')->with('status', 'Commande envoyée. Elle sera activée après vérification du paiement.');
    }

    public function index(Request $request)
    {
        $orders = DB::table('orders')->where('user_id', $request->user()->id)->orderByDesc('id')->get();
        $items = DB::table('order_items')->whereIn('order_id', $orders->pluck('id'))->get()->groupBy('order_id');

        return view('orders.index', compact('orders', 'items'));
    }
}
