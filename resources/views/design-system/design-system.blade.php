<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Design System — Lessung Coffee POS</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface type-body-md">
    <div class="flex min-h-screen">
        <aside class="hidden w-64 shrink-0 flex-col gap-gutter-sm bg-surface-container-low p-gutter-lg lg:flex">
            <p class="type-headline-md text-primary">Lessung Coffee</p>
            <p class="type-label-md text-on-surface-variant">Shift Pagi Aktif</p>
            <nav class="mt-gutter-lg flex flex-col gap-gutter-xs">
                <a href="#" class="rounded-md bg-primary px-gutter-md py-gutter-sm type-label-lg text-on-primary">Kasir</a>
                <a href="#" class="rounded-md px-gutter-md py-gutter-sm type-label-lg text-on-surface-variant transition-state hover:bg-surface-container-high">Riwayat Pesanan</a>
                <a href="#" class="rounded-md px-gutter-md py-gutter-sm type-label-lg text-on-surface-variant transition-state hover:bg-surface-container-high">Kelola Menu</a>
            </nav>
        </aside>

        <main class="flex-1 space-y-section p-page-margin">
            <header class="flex items-center justify-between gap-gutter-md">
                <h1 class="type-display-lg">Design System</h1>
                <button type="button" onclick="document.documentElement.classList.toggle('dark')"
                    class="rounded-md border border-outline-variant px-gutter-md py-gutter-sm type-label-lg transition-state hover:bg-surface-container-high">
                    Mode Terang / Gelap
                </button>
            </header>

            <section class="space-y-gutter-md">
                <h2 class="type-headline-lg">Warna</h2>
                <div class="grid grid-cols-2 gap-gutter-md sm:grid-cols-4">
                    <div class="rounded-lg bg-primary p-gutter-md text-on-primary">primary</div>
                    <div class="rounded-lg bg-primary-container p-gutter-md text-on-primary-container">primary-container</div>
                    <div class="rounded-lg bg-secondary p-gutter-md text-on-secondary">secondary</div>
                    <div class="rounded-lg bg-secondary-container p-gutter-md text-on-secondary-container">secondary-container</div>
                    <div class="rounded-lg bg-tertiary p-gutter-md text-on-tertiary">tertiary</div>
                    <div class="rounded-lg bg-tertiary-container p-gutter-md text-on-tertiary-container">tertiary-container</div>
                    <div class="rounded-lg bg-crema p-gutter-md text-crema-deep">crema</div>
                    <div class="rounded-lg bg-error p-gutter-md text-on-error">error</div>
                    <div class="rounded-lg border border-outline-variant bg-surface-container-lowest p-gutter-md">surface-container-lowest</div>
                    <div class="rounded-lg bg-surface-container-low p-gutter-md">surface-container-low</div>
                    <div class="rounded-lg bg-surface-container p-gutter-md">surface-container</div>
                    <div class="rounded-lg bg-surface-container-highest p-gutter-md">surface-container-highest</div>
                </div>
            </section>

            <section class="space-y-gutter-sm">
                <h2 class="type-headline-lg">Tipografi</h2>
                <p class="type-headline-md">Headline MD — Alata</p>
                <p class="type-title-lg">Title LG — Instrument Sans</p>
                <p class="type-body-lg">Body LG — Tambah ke Pesanan</p>
                <p class="type-label-md text-on-surface-variant">Label MD — helper text</p>
                <p class="type-mono-md">#LSG-261130143005-A7K2 • 30 Nov 2026 • 14:30 WIB</p>
            </section>

            <section class="space-y-gutter-md">
                <h2 class="type-headline-lg">Komponen</h2>
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <button type="button" class="rounded-md bg-primary px-gutter-lg py-gutter-sm type-label-lg text-on-primary transition-state hover:bg-primary-container active:scale-95">Proses Pembayaran</button>
                    <button type="button" class="rounded-md bg-secondary-container px-gutter-lg py-gutter-sm type-label-lg text-on-secondary-container transition-state active:scale-95">Detail Struk</button>
                    <span class="rounded-full bg-primary px-gutter-md py-gutter-xs type-label-md text-on-primary">Kopi</span>
                    <span class="rounded-full border border-outline-variant px-gutter-md py-gutter-xs type-label-md">Milk Based</span>
                    <span class="rounded-full bg-warning-container px-gutter-md py-gutter-xs type-label-md text-on-warning-container">Diproses</span>
                    <span class="rounded-full bg-success-container px-gutter-md py-gutter-xs type-label-md text-on-success-container">Selesai</span>
                </div>

                <div class="grid gap-gutter-md sm:grid-cols-3">
                    <div class="rounded-lg border border-outline-variant bg-surface-container-lowest p-gutter-md">
                        <p class="type-title-md">Kopi Brown Sugar</p>
                        <p class="type-label-md text-on-surface-variant">Kopi</p>
                        <p class="mt-gutter-sm type-title-lg text-secondary rupiah">Rp 20.000</p>
                    </div>
                    <div class="rounded-lg border border-outline-variant bg-surface-container-lowest p-gutter-md">
                        <p class="type-label-md text-on-surface-variant">Total Penjualan Hari Ini</p>
                        <p class="type-headline-lg rupiah">Rp 1.250.000</p>
                    </div>
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="type-label-lg">Uang Bayar</span>
                        <input type="text" placeholder="Rp 0"
                            class="rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-md py-gutter-sm outline-none transition-state focus:border-primary">
                        <span class="type-label-md text-error">Uang bayar kurang dari total bayar.</span>
                    </label>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
