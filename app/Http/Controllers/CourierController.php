<?php

namespace App\Http\Controllers;

use App\Contracts\DataStore;
use App\Services\OrderService;
use App\Support\Auth;
use DomainException;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    public function __construct(
        private DataStore $db,
        private OrderService $orders
    ) {}

    public function index()
    {
        $uid = Auth::user()['id'];

        $courier = collect($this->db->where('couriers', ['user_id' => $uid]))->first();

        $deliveries = [];
        if ($courier) {
            $deliveries = collect($this->db->where('deliveries', ['courier_id' => $courier['id']]))
                ->sortByDesc('assigned_at')
                ->values()
                ->all();
        }

        $items = [];
        foreach ($deliveries as $d) {
            $order = $this->db->find('orders', $d['order_id']);
            if (! $order) continue;
            $buyer = $this->db->find('users', $order['buyer_id']);
            $store = $this->db->find('stores', $order['store_id']);

            $items[] = [
                'delivery' => $d,
                'order'    => $order,
                'buyer'    => $buyer,
                'store'    => $store,
            ];
        }

        $summary = [
            'total'     => count($items),
            'ditugaskan'=> 0,
            'diterima'  => 0,
            'diantar'   => 0,
            'selesai'   => 0,
        ];
        foreach ($items as $it) {
            $st = $it['delivery']['status'] ?? '';
            if (isset($summary[$st])) $summary[$st]++;
        }

        return view('courier.index', [
            'courier' => $courier,
            'items'   => $items,
            'summary' => $summary,
        ]);
    }

    public function action(Request $r, string $id)
    {
        $delivery = $this->db->find('deliveries', $id);
        abort_unless($delivery, 404);

        $courier = collect($this->db->where('couriers', ['user_id' => Auth::user()['id']]))->first();
        abort_unless($courier && $delivery['courier_id'] === $courier['id'], 403);

        $action = $r->input('action');
        if (! in_array($action, ['terima', 'antar', 'selesai'], true)) {
            return back()->with('error', 'Aksi tidak dikenal.');
        }

        try {
            $this->orders->courierAction($delivery, $action);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('ok', 'Status tugas berhasil diperbarui.');
    }
}