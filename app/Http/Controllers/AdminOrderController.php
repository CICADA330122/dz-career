<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $this->checkAdmin($request);

        $orders = DB::table('orders')
            ->join('users', 'users.id', '=', 'orders.user_id')
            ->leftJoin('payments', 'payments.order_id', '=', 'orders.id')
            ->select('orders.*', 'users.name', 'users.email', 'payments.payment_method', 'payments.transaction_reference')
            ->orderByRaw("orders.status = 'pending' DESC")
            ->orderByDesc('orders.id')
            ->get();

        return view('admin.orders', compact('orders'));
    }

    public function verify(Request $request, int $id)
    {
        $this->checkAdmin($request);

        DB::transaction(function () use ($id) {
            $order = DB::table('orders')->where('id', $id)->lockForUpdate()->first();
            abort_unless($order && $order->status === 'pending', 409);

            $now = now();
            DB::table('payments')->where('order_id', $id)->update(['status' => 'verified', 'verified_at' => $now, 'updated_at' => $now]);
            DB::table('orders')->where('id', $id)->update(['status' => 'paid', 'updated_at' => $now]);

            // Chaque fonctionnalité du pack acheté devient un droit d'accès.
            foreach (DB::table('order_items')->where('order_id', $id)->get() as $item) {
                $features = json_decode(DB::table('packages')->where('id', $item->package_id)->value('features') ?? '[]', true);
                foreach ($features as $feature) {
                    DB::table('entitlements')->insert([
                        'user_id' => $order->user_id, 'order_item_id' => $item->id,
                        'feature_key' => $feature, 'granted_at' => $now,
                    ]);
                }
            }
        });

        return back()->with('status', 'Paiement validé, droits activés.');
    }

    public function reject(Request $request, int $id)
    {
        $this->checkAdmin($request);

        $changed = DB::table('orders')->where('id', $id)->where('status', 'pending')->update(['status' => 'rejected', 'updated_at' => now()]);
        abort_unless($changed, 409);
        DB::table('payments')->where('order_id', $id)->update(['status' => 'rejected', 'updated_at' => now()]);

        return back()->with('status', 'Commande refusée.');
    }

    private function checkAdmin(Request $request): void
    {
        abort_unless($request->user()->is_admin, 403);
    }
}
