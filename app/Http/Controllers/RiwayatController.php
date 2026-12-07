<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function complete(Order $order): RedirectResponse
    {
        if (! $order->tandaiSelesai()) {
            return back()->withErrors([
                'order' => 'Status pesanan gagal diperbarui.',
            ]);
        }

        return back()->with('success', 'Pesanan berhasil ditandai selesai.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        if (! $order->delete()) {
            return back()->withErrors([
                'order' => 'Riwayat pesanan gagal dihapus.',
            ]);
        }

        return back()->with('success', 'Riwayat pesanan berhasil dihapus.');
    }

    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'period' => ['nullable', 'in:all,today,week'],
        ]);
        $search = trim($filters['q'] ?? '');
        $period = $filters['period'] ?? 'all';
        $businessTimezone = 'Asia/Jakarta';
        $today = now($businessTimezone);

        $orders = Order::query()
            ->with([
                'user:id_user,nama',
                'orderItems.menu:id_menu,nama_menu',
            ])
            ->when($period !== 'all', function (Builder $query) use ($period, $today): void {
                $startOfDay = $period === 'today'
                    ? $today->copy()->startOfDay()
                    : $today->copy()->startOfWeek(Carbon::MONDAY);

                $query->whereBetween('waktu_order', [
                    $startOfDay->utc(),
                    $today->copy()->endOfDay()->utc(),
                ]);
            })
            ->when($search !== '', function (Builder $query) use ($search, $businessTimezone): void {
                $query->where(function (Builder $searchQuery) use ($search, $businessTimezone): void {
                    $searchQuery
                        ->where('nama_pelanggan', 'like', "%{$search}%")
                        ->orWhere('kode_order', 'like', "%{$search}%");

                    if (ctype_digit($search)) {
                        $searchQuery->orWhere('id_order', (int) $search);
                    }

                    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $search) === 1) {
                        [$year, $month, $day] = array_map('intval', explode('-', $search));

                        if (checkdate($month, $day, $year)) {
                            $date = Carbon::createFromFormat('!Y-m-d', $search, $businessTimezone);
                            $searchQuery->orWhereBetween('waktu_order', [
                                $date->copy()->startOfDay()->utc(),
                                $date->copy()->endOfDay()->utc(),
                            ]);
                        }
                    }

                    if (preg_match('/^\d{1,2}:\d{2}$/', $search) === 1) {
                        [$hour, $minute] = array_map('intval', explode(':', $search));

                        if ($hour < 24 && $minute < 60) {
                            $time = Carbon::createFromFormat(
                                '!H:i',
                                sprintf('%02d:%02d', $hour, $minute),
                                $businessTimezone,
                            );
                            $searchQuery->orWhereTime('waktu_order', $time->utc()->format('H:i:s'));
                        }
                    }
                });
            })
            ->latest('waktu_order')
            ->paginate(8)
            ->withQueryString();

        return view('riwayat.riwaya', [
            'orders' => $orders,
            'search' => $search,
            'period' => $period,
            'businessTimezone' => $businessTimezone,
        ]);
    }
}
