 
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — LessungCoffee POS</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background text-on-surface type-body-md">
    <div class="flex min-h-screen">
        @include('shared.sidebar_lesung', ['activeMenu' => 'home'])

        <main class="min-w-0 flex-1 p-page-margin">
            <header class="flex flex-col justify-between gap-gutter-md sm:flex-row sm:items-center">
                <div>
                    <h1 class="type-headline-lg">Ringkasan Transaksi</h1>
                    <p class="mt-gutter-xs inline-flex items-center gap-gutter-xs type-label-md text-on-surface-variant">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                            <rect x="4" y="6" width="16" height="15" rx="2" />
                            <path stroke-linecap="round" d="M8 3v6m8-6v6M4 11h16" />
                        </svg>
                        {{ $dateLabel }} · LessungCoffee
                    </p>
                </div>

                <a href="{{ route('menu.index') }}" class="inline-flex min-h-10 shrink-0 items-center justify-center gap-gutter-sm rounded-md bg-primary px-gutter-md py-gutter-sm type-label-md text-on-primary transition-state hover:bg-primary-container focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" d="M12 8v8m-4-4h8" />
                    </svg>
                    Pesanan Baru
                </a>
            </header>

            <section aria-label="Ringkasan pendapatan" class="mt-gutter-lg grid gap-gutter-md md:grid-cols-2 xl:grid-cols-4">
                <article class="min-w-0 rounded-lg border border-outline-variant bg-surface-container-lowest p-gutter-md">
                    <div class="flex items-start justify-between gap-gutter-sm">
                        <p class="type-label-lg text-on-surface-variant">Total Pendapatan Hari Ini</p>
                        <span class="grid size-8 shrink-0 place-items-center rounded-md bg-success-container text-on-success-container">
                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                                <rect x="3" y="6" width="18" height="14" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 6V4h10v2m-5 4v6m-3-3h6" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-gutter-xs type-title-lg rupiah">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                    <p class="mt-gutter-xs type-label-md text-on-surface-variant">{{ $totalTransactions }} transaksi tercatat hari ini</p>
                </article>

                <article class="min-w-0 rounded-lg border border-outline-variant bg-surface-container-lowest p-gutter-md">
                    <div class="flex items-start justify-between gap-gutter-sm">
                        <p class="type-label-lg text-on-surface-variant">Pembayaran Tunai (Cash)</p>
                        <span class="grid size-8 shrink-0 place-items-center rounded-md bg-secondary-container text-on-secondary-container">
                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                                <rect x="4" y="5" width="16" height="14" rx="2" />
                                <circle cx="12" cy="12" r="3" />
                                <path stroke-linecap="round" d="M7 8h.01M17 16h.01" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-gutter-xs type-title-lg rupiah">Rp {{ number_format($cashRevenue, 0, ',', '.') }}</p>
                    <p class="mt-gutter-xs type-label-md text-on-surface-variant">{{ $cashTransactions }} pesanan tunai</p>
                </article>

                <article class="min-w-0 rounded-lg border border-outline-variant bg-surface-container-lowest p-gutter-md">
                    <div class="flex items-start justify-between gap-gutter-sm">
                        <p class="type-label-lg text-on-surface-variant">Pembayaran QRIS</p>
                        <span class="grid size-8 shrink-0 place-items-center rounded-md bg-tertiary-container text-on-tertiary-container">
                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2h-2zm4 0h2v6h-2zm-4 4h2v2h-2z" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-gutter-xs type-title-lg rupiah">Rp {{ number_format($qrisRevenue, 0, ',', '.') }}</p>
                    <p class="mt-gutter-xs type-label-md text-on-surface-variant">{{ $qrisTransactions }} transaksi QRIS</p>
                </article>

                <article class="min-w-0 rounded-lg border border-outline-variant bg-surface-container-lowest p-gutter-md">
                    <div class="flex items-start justify-between gap-gutter-sm">
                        <p class="type-label-lg text-on-surface-variant">Pendapatan Bulan Ini</p>
                        <span class="grid size-8 shrink-0 place-items-center rounded-md bg-primary-container text-on-primary-container">
                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M7 15l4-4 3 2 5-6m0 0h-3m3 0v3" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-gutter-xs type-title-lg rupiah">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                    <p class="mt-gutter-xs type-label-md text-on-surface-variant">{{ $monthLabel }} · {{ $monthlyTransactions }} transaksi</p>
                </article>
            </section>

            <section aria-labelledby="latest-orders-title" class="mt-gutter-lg rounded-lg border border-outline-variant bg-surface-container-lowest p-gutter-md sm:p-gutter-lg">
                <div class="flex flex-col justify-between gap-gutter-sm sm:flex-row sm:items-center">
                    <div>
                        <h2 id="latest-orders-title" class="type-title-md">Laporan Transaksi Terbaru</h2>
                        <p class="mt-gutter-xs type-label-md text-on-surface-variant">Daftar pesanan terbaru yang diproses oleh kasir.</p>
                    </div>
                    <a href="#" class="shrink-0 type-label-md text-primary transition-state hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        Lihat Semua Riwayat
                    </a>
                </div>

                <div class="mt-gutter-md divide-y divide-outline-variant">
                    @forelse ($latestOrders as $order)
                        <div class="flex flex-col gap-gutter-sm py-gutter-md first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex min-w-0 items-center gap-gutter-sm">
                                <span class="shrink-0 rounded-sm bg-surface-container-low px-gutter-sm py-gutter-xs type-mono-md text-on-surface-variant">
                                    #{{ $order->kode_order }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate type-label-lg">{{ $order->nama_pelanggan ?: 'Pelanggan Umum' }}</p>
                                    <p class="mt-gutter-xs type-label-md text-on-surface-variant">
                                        {{ $order->waktu_order->copy()->timezone($businessTimezone)->format('H:i') }} WIB
                                        · {{ $order->order_items_count }} item
                                        · {{ $order->metode_bayar }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center justify-between gap-gutter-md sm:justify-end">
                                <span @class([
                                    'rounded-full px-gutter-sm py-gutter-xs type-label-md',
                                    'bg-success-container text-on-success-container' => $order->status_order === \App\Models\Order::STATUS_SELESAI,
                                    'bg-warning-container text-on-warning-container' => $order->status_order === \App\Models\Order::STATUS_DIPROSES,
                                ])>
                                    {{ $order->status_order }}
                                </span>
                                <span class="min-w-24 text-right type-label-md rupiah">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="py-gutter-xl text-center type-body-md text-on-surface-variant">Belum ada transaksi hari ini.</p>
                    @endforelse
                </div>
            </section>
        </main>
    </div>
</body>
</html>