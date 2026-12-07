<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Menu — LessungCoffee POS</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-screen overflow-hidden bg-background text-on-surface type-body-md">
    <div class="flex h-screen min-h-0">
        @include('shared.sidebar_lesung', ['activeMenu' => 'kelola-menu'])

        <main data-menu-management class="min-h-0 min-w-0 flex-1 overflow-y-auto p-page-margin">
            <header class="flex flex-col justify-between gap-gutter-md sm:flex-row sm:items-center">
                <div>
                    <h1 class="type-headline-lg">Kelola Data Menu</h1>
                    <p class="mt-gutter-xs type-body-md text-on-surface-variant">Tambah, lihat, ubah, dan hapus menu beserta harga, kategori, dan deskripsi.</p>
                </div>
                <button type="button" data-menu-action="add"
                    class="inline-flex min-h-10 shrink-0 items-center justify-center gap-gutter-sm rounded-md bg-primary px-gutter-md py-gutter-sm type-label-lg text-on-primary transition-state hover:bg-primary-container focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" d="M12 8v8m-4-4h8" />
                    </svg>
                    Tambah Menu
                </button>
            </header>

            <div class="mt-gutter-lg flex flex-col gap-gutter-sm xl:flex-row xl:items-center">
                <label class="relative block w-full max-w-96">
                    <span class="sr-only">Cari menu</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="pointer-events-none absolute left-gutter-sm top-1/2 size-4 -translate-y-1/2 fill-none stroke-on-surface-variant" stroke-width="1.8">
                        <circle cx="10.8" cy="10.8" r="6.8" />
                        <path stroke-linecap="round" d="m16 16 4 4" />
                    </svg>
                    <input type="search" data-manage-search placeholder="Cari nama menu atau deskripsi..."
                        class="h-10 w-full rounded-md border border-outline-variant bg-surface-container-lowest pl-9 pr-gutter-md type-body-md outline-none transition-state placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/15">
                </label>

                <nav aria-label="Filter kategori menu" class="my-gutter-md flex gap-gutter-xs overflow-x-auto py-gutter-sm">
                    <button type="button" data-manage-category="*" aria-pressed="true"
                        class="shrink-0 rounded-full border border-outline-variant bg-surface-container-lowest px-gutter-md py-gutter-xs type-label-md transition-state hover:bg-surface-container-high aria-pressed:border-primary aria-pressed:bg-primary aria-pressed:text-on-primary">
                        Semua
                    </button>
                    @foreach ($categories as $category)
                        <button type="button" data-manage-category="{{ $category }}" aria-pressed="false"
                            class="shrink-0 rounded-full border border-outline-variant bg-surface-container-lowest px-gutter-md py-gutter-xs type-label-md transition-state hover:bg-surface-container-high aria-pressed:border-primary aria-pressed:bg-primary aria-pressed:text-on-primary">
                            {{ $category }}
                        </button>
                    @endforeach
                </nav>
            </div>

            <p data-menu-management-notice role="status" aria-live="polite" class="mt-gutter-sm min-h-5 type-label-md text-on-surface-variant">{{ session('success') ?? $errors->first() }}</p>

            <div class="mt-gutter-md overflow-x-auto rounded-lg border border-outline-variant bg-surface-container-lowest">
                <table class="w-full min-w-[700px] border-collapse text-left">
                    <thead class="bg-surface-container-low">
                        <tr class="type-label-md text-on-surface-variant">
                            <th scope="col" class="w-[20%] px-gutter-md py-gutter-sm">Menu</th>
                            <th scope="col" class="w-[17%] px-gutter-sm py-gutter-sm">Kategori</th>
                            <th scope="col" class="w-[26%] px-gutter-sm py-gutter-sm">Deskripsi</th>
                            <th scope="col" class="w-[12%] px-gutter-sm py-gutter-sm text-right">Harga</th>
                            <th scope="col" class="w-[11%] px-gutter-sm py-gutter-sm text-center">Status</th>
                            <th scope="col" class="w-[14%] px-gutter-md py-gutter-sm text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($menus as $menu)
                            <tr data-manage-menu-row data-menu-name="{{ $menu->nama_menu }}" data-menu-category="{{ $menu->kategori }}"
                                data-menu-description="{{ $menu->deskripsi }}" data-menu-price="{{ $menu->harga }}"
                                data-menu-status="{{ $menu->status_tersedia ? 'Tersedia' : 'Habis' }}"
                                class="type-body-md">
                                <th scope="row" class="px-gutter-md py-gutter-md type-label-lg text-on-surface">{{ $menu->nama_menu }}</th>
                                <td class="px-gutter-sm py-gutter-md">
                                    <span class="inline-flex rounded-full bg-secondary-container px-gutter-sm py-gutter-xs type-label-md text-on-secondary-container">{{ $menu->kategori }}</span>
                                </td>
                                <td class="px-gutter-sm py-gutter-md text-on-surface-variant">{{ $menu->deskripsi ?: '—' }}</td>
                                <td class="px-gutter-sm py-gutter-md text-right type-mono-md">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                <td class="px-gutter-sm py-gutter-md text-center">
                                    @if ($menu->status_tersedia)
                                        <span class="inline-flex rounded-full bg-success-container px-gutter-sm py-gutter-xs type-label-md text-on-success-container">Tersedia</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-error-container px-gutter-sm py-gutter-xs type-label-md text-on-error-container">Habis</span>
                                    @endif
                                </td>
                                <td class="px-gutter-md py-gutter-md">
                                    <div class="flex justify-end gap-gutter-xs">
                                        <button type="button" data-menu-action="edit" data-menu-name="{{ $menu->nama_menu }}"
                                            data-menu-update-url="{{ route('menu.update', $menu) }}"
                                            class="inline-flex min-h-8 items-center justify-center gap-gutter-xs rounded-md border border-outline-variant bg-surface-container-low px-gutter-sm type-label-md transition-state hover:bg-surface-container-high focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14 5 5 5M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 15v5Z" />
                                            </svg>
                                            Ubah
                                        </button>
                                        <button type="button" data-menu-action="delete" data-menu-name="{{ $menu->nama_menu }}"
                                            data-menu-delete-url="{{ route('menu.destroy', $menu) }}"
                                            class="inline-flex min-h-8 items-center justify-center gap-gutter-xs rounded-md bg-error-container px-gutter-sm type-label-md text-on-error-container transition-state hover:bg-error/15 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-error">
                                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-gutter-md py-gutter-xl text-center type-body-md text-on-surface-variant">Belum ada data menu.</td>
                            </tr>
                        @endforelse
                        <tr data-menu-no-results hidden>
                            <td colspan="6" class="px-gutter-md py-gutter-xl text-center type-body-md text-on-surface-variant">Tidak ada menu yang cocok dengan pencarian.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    @include('kelola menu.modal_kelola_menu', ['categoryOptions' => $categoryOptions])
    @include('kelola menu.modal_hapus_menu')
</body>
</html>