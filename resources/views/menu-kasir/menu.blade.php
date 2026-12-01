<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Menu &amp; Kasir — LessungCoffee POS</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-screen overflow-hidden bg-background text-on-surface type-body-md">
    <div class="flex h-screen min-h-0">
        @include('shared.sidebar_lesung', ['activeMenu' => 'menu-kasir'])

        <main class="min-w-0 flex-1 overflow-y-auto p-gutter-md sm:p-gutter-lg">
            <header>
                <h1 class="type-headline-md">Menu &amp; Kasir</h1>
                <p class="mt-gutter-xs type-label-md text-on-surface-variant">Pilih kategori atau cari menu untuk ditambahkan ke pesanan aktif.</p>
            </header>

            <label class="relative mt-gutter-md block max-w-96">
                <span class="sr-only">Cari menu</span>
                <svg aria-hidden="true" viewBox="0 0 24 24" class="pointer-events-none absolute left-gutter-sm top-1/2 size-4 -translate-y-1/2 fill-none stroke-on-surface-variant" stroke-width="1.8">
                    <circle cx="10.8" cy="10.8" r="6.8" />
                    <path stroke-linecap="round" d="m16 16 4 4" />
                </svg>
                <input type="search" data-menu-search placeholder="Cari makanan, minuman, snack..."
                    class="h-10 w-full rounded-md border border-outline-variant bg-surface-container-lowest pl-9 pr-gutter-md type-body-md outline-none transition-state placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/15">
            </label>

            <nav aria-label="Filter kategori menu" class="my-gutter-md flex gap-gutter-xs overflow-x-auto py-gutter-sm">
                <button type="button" data-category-filter="*" aria-pressed="true"
                    class="shrink-0 rounded-full border border-outline-variant bg-surface-container-lowest px-gutter-md py-gutter-xs type-label-md transition-state hover:bg-surface-container-high aria-pressed:border-primary aria-pressed:bg-primary aria-pressed:text-on-primary">
                    Semua
                </button>
                @foreach ($categories as $category)
                    <button type="button" data-category-filter="{{ $category }}" aria-pressed="false"
                        class="shrink-0 rounded-full border border-outline-variant bg-surface-container-lowest px-gutter-md py-gutter-xs type-label-md transition-state hover:bg-surface-container-high aria-pressed:border-primary aria-pressed:bg-primary aria-pressed:text-on-primary">
                        {{ $category }}
                    </button>
                @endforeach
            </nav>

            <section aria-label="Daftar menu" class="mt-gutter-md grid grid-cols-1 gap-gutter-md sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" data-menu-catalog>
                @forelse ($menus as $menu)
                    <article data-menu-card data-menu-name="{{ $menu->nama_menu }}" data-menu-category="{{ $menu->kategori }}"
                        data-menu-id="{{ $menu->id_menu }}" data-menu-price="{{ $menu->harga }}"
                        class="flex min-w-0 flex-col overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
                        <div class="grid aspect-[4/3] place-items-center overflow-hidden bg-surface-container-low">
                            @if ($menu->foto)
                                <img src="{{ asset('storage/'.$menu->foto) }}" alt="{{ $menu->nama_menu }}" loading="lazy" class="size-full object-cover">
                            @else
                                <svg aria-hidden="true" viewBox="0 0 48 48" class="size-10 fill-none stroke-outline-variant" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 17h24v14a8 8 0 0 1-8 8h-8a8 8 0 0 1-8-8V17Zm24 4h3a5 5 0 0 1 0 10h-3M15 10h14m-12 4h14" />
                                </svg>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-gutter-sm">
                            <div class="flex items-start justify-between gap-gutter-xs">
                                <h2 class="min-w-0 type-label-lg">{{ $menu->nama_menu }}</h2>
                                <span class="shrink-0 type-mono-md text-secondary">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                            </div>
                            <p class="mt-gutter-xs h-8 overflow-hidden type-label-md text-on-surface-variant">
                                {{ $menu->deskripsi ?: 'Menu kategori '.$menu->kategori.'.' }}
                            </p>
                            <button type="button" data-cart-add
                                class="mt-gutter-sm inline-flex min-h-9 items-center justify-center gap-gutter-xs rounded-md bg-primary px-gutter-md py-gutter-xs type-label-md text-on-primary transition-state hover:bg-primary-container focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                                    <path stroke-linecap="round" d="M12 5v14m-7-7h14" />
                                </svg>
                                Tambah
                            </button>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full rounded-md border border-dashed border-outline-variant p-gutter-lg text-center type-body-md text-on-surface-variant">
                        Belum ada menu yang tersedia.
                    </p>
                @endforelse
            </section>
            <p data-menu-no-results hidden class="mt-gutter-lg text-center type-body-md text-on-surface-variant">Tidak ada menu yang cocok dengan pencarian.</p>
        </main>

        <aside data-pos-cart aria-label="Keranjang pesanan" class="flex h-screen w-[297px] shrink-0 flex-col border-l border-outline-variant bg-surface-container-low px-gutter-md py-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm">
                <h2 class="type-title-md">Nama</h2>
                <button type="button" data-cart-clear class="type-label-lg text-secondary transition-state hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    Kosongkan
                </button>
            </div>
            <label class="relative mt-gutter-sm block">
                <span class="sr-only">Nama pelanggan</span>
                <input type="text" data-customer-name maxlength="100" autocomplete="off" placeholder="Masukkan nama pelanggan..."
                    class="h-10 w-full rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-sm pr-9 type-body-md outline-none transition-state placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/15">
                <svg aria-hidden="true" viewBox="0 0 24 24" class="pointer-events-none absolute right-gutter-sm top-1/2 size-4 -translate-y-1/2 fill-none stroke-on-surface-variant" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 5 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 15v5Z" />
                </svg>
            </label>

            <div class="my-gutter-sm border-t border-outline-variant"></div>
            <div data-cart-items class="min-h-0 flex-1 overflow-y-auto">
                <p data-cart-empty class="rounded-md border border-dashed border-outline-variant bg-surface-container-lowest px-gutter-sm py-gutter-lg text-center type-body-md text-on-surface-variant">
                    Keranjang masih kosong. Pilih menu di sebelah kiri.
                </p>
                <div data-cart-list class="divide-y divide-outline-variant"></div>
            </div>

            <div class="mt-gutter-md border-t border-outline-variant pt-gutter-md">
                <div class="rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-sm py-gutter-xs">
                    <div class="flex items-center justify-between py-gutter-xs type-body-md text-on-surface-variant">
                        <span>Subtotal</span>
                        <span data-cart-subtotal class="rupiah">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-outline-variant py-gutter-xs type-title-md">
                        <span>Total Bayar</span>
                        <span data-cart-total class="rupiah text-primary">Rp 0</span>
                    </div>
                </div>

                <div role="group" aria-label="Metode pembayaran" class="mt-gutter-sm grid grid-cols-2 gap-gutter-xs">
                    <button type="button" data-payment-choice="Cash" aria-pressed="false"
                        class="inline-flex min-h-9 items-center justify-center gap-gutter-xs rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-xs type-label-lg transition-state hover:bg-surface-container-high aria-pressed:border-primary aria-pressed:bg-primary aria-pressed:text-on-primary">
                        Cash
                    </button>
                    <button type="button" data-payment-choice="QRIS" aria-pressed="true"
                        class="inline-flex min-h-9 items-center justify-center gap-gutter-xs rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-xs type-label-lg transition-state hover:bg-surface-container-high aria-pressed:border-primary aria-pressed:bg-primary aria-pressed:text-on-primary">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2h-2zm4 0h2v6h-2zm-4 4h2v2h-2z" />
                        </svg>
                        QRIS
                    </button>
                </div>

                <div data-cash-details hidden class="mt-gutter-sm">
                    <label class="flex flex-col gap-gutter-xs type-label-md">
                        Uang diterima
                        <input type="text" data-cash-received inputmode="decimal" autocomplete="off" placeholder="Contoh: 50000 atau 50.000"
                            class="h-10 w-full rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-sm type-body-md outline-none transition-state placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/15">
                    </label>
                    <p data-change-amount hidden role="status" class="mt-gutter-xs type-label-md text-on-surface-variant"></p>
                </div>

                <div class="mt-gutter-sm flex flex-col gap-gutter-xs">
                    <span class="type-label-lg">Status Pesanan</span>
                    <div role="group" aria-label="Status pesanan" class="grid w-full grid-cols-2 gap-gutter-xs rounded-full border border-outline-variant bg-surface-container-lowest p-0.5">
                        <button type="button" data-order-status="Diproses" aria-pressed="true"
                            class="min-w-0 rounded-full px-gutter-sm py-gutter-xs type-label-lg transition-state aria-pressed:bg-primary aria-pressed:text-on-primary">
                            Diproses
                        </button>
                        <button type="button" data-order-status="Selesai" aria-pressed="false"
                            class="min-w-0 rounded-full px-gutter-sm py-gutter-xs type-label-lg transition-state aria-pressed:bg-primary aria-pressed:text-on-primary">
                            Selesai
                        </button>
                    </div>
                </div>

                <button type="button" data-process-order data-order-url="{{ route('orders.store') }}" class="mt-gutter-sm inline-flex min-h-10 w-full items-center justify-center gap-gutter-xs rounded-md bg-primary px-gutter-sm py-gutter-sm type-label-lg text-on-primary transition-state hover:bg-primary-container focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    Proses Pesanan (QRIS)
                </button>
                <p data-cart-notice role="status" aria-live="polite" class="mt-gutter-xs min-h-5 type-body-md text-on-surface-variant"></p>
            </div>
        </aside>
    </div>

    <dialog data-receipt-dialog aria-label="Struk pesanan"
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