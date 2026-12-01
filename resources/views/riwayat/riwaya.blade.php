<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Pesanan — LessungCoffee POS</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background text-on-surface type-body-md">
    <div class="flex min-h-screen">
        @include('shared.sidebar_lesung', ['activeMenu' => 'riwayat'])

        <main data-order-history class="min-w-0 flex-1 p-page-margin">
            <header class="flex flex-col justify-between gap-gutter-md sm:flex-row sm:items-center">
                <div>
                    <h1 class="type-headline-lg">Riwayat Pesanan</h1>
                    <p class="mt-gutter-xs type-body-md text-on-surface-variant">Periksa status transaksi, metode pembayaran, dan cetak ulang struk pelanggan.</p>
                </div>
                <span class="inline-flex min-h-9 shrink-0 items-center justify-center gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-low px-gutter-md py-gutter-xs type-label-md">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h9l4 4v14H6zM14 3v5h5M9 13h7m-7 4h7" />
                    </svg>
                    {{ number_format($orders->total(), 0, ',', '.') }} Transaksi Ditampilkan
                </span>
            </header>

            <div class="mt-gutter-lg flex flex-col gap-gutter-sm lg:flex-row lg:items-center">
                <form data-history-search-form method="GET" action="{{ route('riwayat.index') }}" class="relative min-w-0 flex-1">
                    <label for="order-search" class="sr-only">Cari riwayat pesanan</label>
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="pointer-events-none absolute left-gutter-sm top-1/2 size-4 -translate-y-1/2 fill-none stroke-on-surface-variant" stroke-width="1.8">
                        <circle cx="10.8" cy="10.8" r="6.8" />
                        <path stroke-linecap="round" d="m16 16 4 4" />
                    </svg>
                    <input id="order-search" data-history-search name="q" type="search" maxlength="100" value="{{ $search }}"
                        placeholder="Cari nama pelanggan, tanggal (YYYY-MM-DD), jam, atau ID order..."
                        class="h-10 w-full rounded-md border border-outline-variant bg-surface-container-lowest pl-9 pr-gutter-md type-body-md outline-none transition-state placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/15">
                    <input type="hidden" name="period" value="{{ $period }}">
                </form>

                <nav aria-label="Filter waktu transaksi" class="flex shrink-0 items-center gap-gutter-xs rounded-full border border-outline-variant bg-surface-container-low px-gutter-xs py-gutter-sm">
                    @foreach (['all' => 'Semua', 'today' => 'Hari Ini', 'week' => 'Minggu Ini'] as $periodKey => $periodLabel)
                        <a href="{{ route('riwayat.index', ['q' => $search, 'period' => $periodKey]) }}"
                            @if ($period === $periodKey) aria-current="page" @endif
                            @class([
                                'rounded-full px-gutter-md py-gutter-xs type-label-md transition-state focus-visible:outline-2 focus-visible:outline-primary',
                                'bg-primary text-on-primary' => $period === $periodKey,
                                'text-on-surface-variant hover:bg-surface-container-high' => $period !== $periodKey,
                            ])>
                            {{ $periodLabel }}
                        </a>
                    @endforeach
                </nav>
            </div>

            <p data-history-notice role="status" aria-live="polite" class="mt-gutter-sm min-h-5 type-label-md text-on-surface-variant"></p>

            <section aria-label="Daftar transaksi" class="mt-gutter-md grid gap-gutter-md md:grid-cols-2 xl:grid-cols-3">
                @forelse ($orders as $order)
                    <article data-order-card class="flex min-w-0 flex-col rounded-lg border border-outline-variant bg-surface-container-lowest p-gutter-md">
                        <header class="flex items-start justify-between gap-gutter-sm">
                            <div class="min-w-0">
                                <h2 class="truncate type-title-md">{{ $order->nama_pelanggan ?: ($order->user?->nama ?? 'Pelanggan Umum') }}</h2>
                                <p class="mt-gutter-xs inline-flex items-center gap-gutter-xs type-label-md text-on-surface-variant">
                                    <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                                        <circle cx="12" cy="12" r="9" />
                                        <path stroke-linecap="round" d="M12 7v5l3 2" />
                                    </svg>
                                    {{ $order->waktu_order->copy()->timezone($businessTimezone)->locale('id')->translatedFormat('d M Y · H:i') }} WIB
                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-gutter-xs">
                                @if ($order->status_order === \App\Models\Order::STATUS_SELESAI)
                                    <span class="rounded-full bg-success-container px-gutter-sm py-gutter-xs type-label-md text-on-success-container">Selesai</span>
                                @else
                                    <span class="rounded-full bg-warning-container px-gutter-sm py-gutter-xs type-label-md text-on-warning-container">Diproses</span>
                                @endif
                                <span class="rounded-full bg-surface-container-low px-gutter-sm py-gutter-xs type-mono-md">#{{ $order->kode_order }}</span>
                            </div>
                        </header>

                        <div class="mt-gutter-sm flex-1 space-y-gutter-xs border-t border-outline-variant py-gutter-sm">
                            @forelse ($order->orderItems as $item)
                                <div class="flex items-start justify-between gap-gutter-sm type-body-md">
                                    <span class="min-w-0">{{ $item->qty }}x {{ $item->menu->nama_menu }}</span>
                                    <span class="shrink-0 type-mono-md">Rp {{ number_format($item->subtotal_item, 0, ',', '.') }}</span>
                                </div>
                            @empty
                                <p class="type-label-md text-on-surface-variant">Detail item tidak tersedia.</p>
                            @endforelse
                        </div>

                        <footer class="flex flex-wrap items-end justify-between gap-gutter-sm border-t border-dashed border-outline-variant pt-gutter-sm">
                            <div>
                                <p class="type-label-md text-on-surface-variant">Total · {{ $order->metode_bayar }}</p>
                                <p class="mt-gutter-xs type-title-lg rupiah">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</p>
                            </div>
                            <div class="flex items-center gap-gutter-xs">
                                @if ($order->status_order === \App\Models\Order::STATUS_DIPROSES)
                                    <button type="button" data-order-preview-complete
                                        class="inline-flex min-h-9 items-center justify-center gap-gutter-xs rounded-md bg-primary px-gutter-sm py-gutter-xs type-label-md text-on-primary transition-state hover:bg-primary-container focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                                            <circle cx="12" cy="12" r="9" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m8 12 2.5 2.5L16 9" />
                                        </svg>
                                        Selesaikan
                                    </button>
                                @endif
                                <button type="button" data-receipt-open
                                    class="inline-flex min-h-9 items-center justify-center rounded-md bg-secondary px-gutter-sm py-gutter-xs type-label-md text-on-secondary transition-state hover:bg-secondary-container focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary">
                                    Detail Struk
                                </button>
                            </div>
                        </footer>

                        <template data-receipt-template>
                            <article class="mx-auto max-w-lg bg-white p-gutter-lg text-on-surface">
                                <header class="border-b border-outline-variant pb-gutter-md text-center">
                                    <p class="type-title-md">LessungCoffee</p>
                                    <p class="mt-gutter-xs type-label-md">Struk Pesanan</p>
                                </header>
                                <dl class="space-y-gutter-xs border-b border-outline-variant py-gutter-md type-label-md">
                                    <div class="flex justify-between gap-gutter-sm"><dt>Kode</dt><dd>{{ $order->kode_order }}</dd></div>
                                    <div class="flex justify-between gap-gutter-sm"><dt>Pelanggan</dt><dd>{{ $order->nama_pelanggan ?: ($order->user?->nama ?? 'Pelanggan Umum') }}</dd></div>
                                    <div class="flex justify-between gap-gutter-sm"><dt>Waktu</dt><dd>{{ $order->waktu_order->copy()->timezone($businessTimezone)->format('d/m/Y H:i') }} WIB</dd></div>
                                    <div class="flex justify-between gap-gutter-sm"><dt>Pembayaran</dt><dd>{{ $order->metode_bayar }}</dd></div>
                                </dl>
                                <div class="space-y-gutter-xs border-b border-dashed border-outline-variant py-gutter-md">
                                    @foreach ($order->orderItems as $item)
                                        <div class="flex justify-between gap-gutter-sm type-body-md">
                                            <span>{{ $item->qty }}x {{ $item->menu->nama_menu }}</span>
                                            <span>Rp {{ number_format($item->subtotal_item, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="flex justify-between gap-gutter-sm pt-gutter-md type-title-md">
                                    <span>Total</span>
                                    <span>Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</span>
                                </div>
                            </article>
                        </template>
                    </article>
                @empty
                    <p class="col-span-full rounded-lg border border-dashed border-outline-variant bg-surface-container-lowest p-gutter-xl text-center type-body-md text-on-surface-variant">
                        Tidak ada transaksi yang cocok dengan pencarian.
                    </p>
                @endforelse
            </section>

            @if ($orders->hasPages())
                <div class="mt-gutter-lg">{{ $orders->links() }}</div>
            @endif
        </main>
    </div>

    <dialog data-receipt-dialog aria-label="Detail struk"
        class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-xl overflow-y-auto rounded-xl border border-outline-variant bg-surface-container-lowest p-gutter-lg shadow-xl backdrop:bg-black/55 backdrop:backdrop-blur-sm">
        <div data-receipt-content></div>
        <div data-receipt-actions class="mt-gutter-md flex justify-end gap-gutter-sm border-t border-outline-variant pt-gutter-md">
            <button type="button" data-close-receipt class="rounded-md border border-outline-variant bg-surface-container-low px-gutter-md py-gutter-sm type-label-lg transition-state hover:bg-surface-container-high">
                Tutup
            </button>
            <button type="button" data-print-receipt class="rounded-md bg-primary px-gutter-md py-gutter-sm type-label-lg text-on-primary transition-state hover:bg-primary-container">
                Cetak Struk
            </button>
        </div>
    </dialog>
</body>
</html>