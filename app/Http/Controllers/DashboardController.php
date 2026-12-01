<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $businessTimezone = 'Asia/Jakarta';
        $today = now($businessTimezone);
        $startOfDay = $today->copy()->startOfDay()->utc();
        $endOfDay = $today->copy()->endOfDay()->utc();

        $paymentSummaries = Order::query()
            ->whereBetween('waktu_order', [$startOfDay, $endOfDay])
            ->selectRaw('metode_bayar, COUNT(*) AS transaction_count, SUM(total_bayar) AS revenue')
            ->groupBy('metode_bayar')
            ->get()
            ->keyBy('metode_bayar');

        $cashSummary = $paymentSummaries->get(Order::BAYAR_CASH);
        $qrisSummary = $paymentSummaries->get(Order::BAYAR_QRIS);

        $latestOrders = Order::query()
            ->whereBetween('waktu_order', [$startOfDay, $endOfDay])
            ->withCount('orderItems')
            ->latest('waktu_order')
            ->limit(4)
            ->get([
                'id_order',
                'kode_order',
                'nama_pelanggan',
                'waktu_order',
                'metode_bayar',
                'total_bayar',
                'status_order',
            ]);

        return view('dashboard.dashboard', [
            'businessTimezone' => $businessTimezone,
            'dateLabel' => $today->copy()->locale('id')->translatedFormat('l, d M Y'),
            'totalRevenue' => (int) $paymentSummaries->sum('revenue'),
            'totalTransactions' => (int) $paymentSummaries->sum('transaction_count'),
            'cashRevenue' => (int) ($cashSummary?->revenue ?? 0),
            'cashTransactions' => (int) ($cashSummary?->transaction_count ?? 0),
            'qrisRevenue' => (int) ($qrisSummary?->revenue ?? 0),
            'qrisTransactions' => (int) ($qrisSummary?->transaction_count ?? 0),
            'latestOrders' => $latestOrders,
        ]);
    }
}
