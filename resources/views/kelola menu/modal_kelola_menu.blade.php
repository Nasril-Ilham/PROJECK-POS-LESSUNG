<dialog data-menu-dialog aria-labelledby="menu-dialog-title"
    class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-[360px] overflow-y-auto rounded-xl border border-outline-variant bg-surface-container-lowest p-gutter-lg shadow-xl backdrop:bg-black/55 backdrop:backdrop-blur-sm">
    <form data-menu-form data-store-url="{{ route('menu.store') }}" method="POST" action="{{ route('menu.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="_method" data-menu-method value="" disabled>
        <header class="flex items-start justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
                <span class="grid size-8 shrink-0 place-items-center rounded-md bg-primary text-on-primary">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" d="M12 8v8m-4-4h8" />
                    </svg>
                </span>
                <div>
                    <h2 id="menu-dialog-title" data-menu-dialog-title class="type-title-md">Tambah Menu Baru</h2>
                    <p class="mt-gutter-xs type-label-md text-on-surface-variant">Lengkapi detail menu untuk daftar kasir.</p>
                </div>
            </div>
            <button type="button" data-close-menu-dialog aria-label="Tutup modal"
                class="grid size-8 shrink-0 place-items-center rounded-sm text-on-surface-variant transition-state hover:bg-surface-container-high focus-visible:outline-2 focus-visible:outline-primary">
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-none stroke-current" stroke-width="1.8">
                    <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </header>

        <div class="mt-gutter-md">
            <label for="menu-name" class="mb-gutter-xs block type-label-md">Nama Menu</label>
            <input id="menu-name" name="nama_menu" type="text" maxlength="100" required
                placeholder="Masukkan nama menu"
                class="h-10 w-full rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-sm type-body-md outline-none transition-state placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/15">
        </div>

        <div class="mt-gutter-sm grid grid-cols-2 gap-gutter-sm">
            <div>
                <label for="menu-category" class="mb-gutter-xs block type-label-md">Kategori</label>
                <select id="menu-category" name="kategori" required
                    class="h-10 w-full rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-sm type-body-md outline-none transition-state focus:border-primary focus:ring-2 focus:ring-primary/15">
                    <option value="" disabled selected>Pilih kategori</option>
                    @foreach ($categoryOptions as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="menu-price" class="mb-gutter-xs block type-label-md">Harga (Rp)</label>
                <input id="menu-price" name="harga" type="number" min="0" step="1000" required
                    placeholder="0"
                    class="h-10 w-full rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-sm type-body-md outline-none transition-state placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/15">
            </div>
        </div>

        <div class="mt-gutter-sm grid grid-cols-2 gap-gutter-sm">
            <div>
                <label for="menu-photo" class="mb-gutter-xs block type-label-md">Foto Menu</label>
                <input id="menu-photo" name="foto" type="file" accept="image/*"
                    class="h-10 w-full rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-xs py-gutter-xs type-label-md file:mr-gutter-xs file:rounded-sm file:border-0 file:bg-surface-container-low file:px-gutter-xs file:py-gutter-xs file:type-label-md file:text-on-surface">
            </div>
            <div>
                <label for="menu-availability" class="mb-gutter-xs block type-label-md">Status Tersedia</label>
                <select id="menu-availability" name="status_tersedia"
                    class="h-10 w-full rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-sm type-body-md outline-none transition-state focus:border-primary focus:ring-2 focus:ring-primary/15">
                    <option value="1">Tersedia</option>
                    <option value="0">Habis</option>
                </select>
            </div>
        </div>

        <div class="mt-gutter-sm">
            <label for="menu-description" class="mb-gutter-xs block type-label-md">Deskripsi Singkat</label>
            <textarea id="menu-description" name="deskripsi" rows="3" maxlength="1000"
                placeholder="Contoh: Espresso house blend berpadu susu segar."
                class="w-full resize-y rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-sm py-gutter-sm type-body-md outline-none transition-state placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/15"></textarea>
        </div>

        <p data-menu-dialog-notice role="status" aria-live="polite" class="mt-gutter-sm min-h-5 type-label-md text-on-surface-variant"></p>

        <div class="mt-gutter-sm grid grid-cols-2 gap-gutter-sm">
            <button type="button" data-close-menu-dialog
                class="inline-flex min-h-10 items-center justify-center rounded-md border border-outline-variant bg-surface-container-low px-gutter-md py-gutter-sm type-label-lg transition-state hover:bg-surface-container-high focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                Batal
            </button>
            <button type="submit" data-menu-dialog-submit
                class="inline-flex min-h-10 items-center justify-center rounded-md bg-primary px-gutter-md py-gutter-sm type-label-lg text-on-primary transition-state hover:bg-primary-container focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                Simpan Menu
            </button>
        </div>
    </form>
</dialog>