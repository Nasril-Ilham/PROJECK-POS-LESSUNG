<dialog data-menu-delete-dialog aria-labelledby="menu-delete-title" aria-describedby="menu-delete-description"
    class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-[360px] overflow-y-auto rounded-xl border border-outline-variant bg-surface-container-lowest p-gutter-lg shadow-xl backdrop:bg-black/55 backdrop:backdrop-blur-sm">
    <form data-menu-delete-form method="POST" action="{{ route('menu.manage') }}">
        @csrf
        @method('DELETE')
    <div class="flex flex-col items-center text-center">
        <span class="grid size-10 place-items-center rounded-full bg-error-container text-error">
            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-none stroke-current" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.8 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.8a2 2 0 0 0-3.4 0Z" />
            </svg>
        </span>
        <h2 id="menu-delete-title" class="mt-gutter-sm type-title-md">Konfirmasi Hapus Menu</h2>
        <p id="menu-delete-description" class="mt-gutter-xs type-body-md text-on-surface-variant">
            Apakah Anda yakin ingin menghapus menu <span data-menu-delete-name class="font-semibold text-on-surface"></span>?
        </p>
    </div>

    <div class="mt-gutter-md grid grid-cols-2 gap-gutter-sm">
        <button type="button" data-close-menu-delete
            class="inline-flex min-h-10 items-center justify-center rounded-md border border-outline-variant bg-surface-container-low px-gutter-md py-gutter-sm type-label-lg transition-state hover:bg-surface-container-high focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            Batal
        </button>
        <button type="submit" data-confirm-menu-delete
            class="inline-flex min-h-10 items-center justify-center rounded-md bg-error px-gutter-md py-gutter-sm type-label-lg text-on-error transition-state hover:bg-error/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-error">
            Ya, Hapus
        </button>
    </div>
    </form>
</dialog>
