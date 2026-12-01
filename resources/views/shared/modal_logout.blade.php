<dialog data-logout-dialog aria-labelledby="logout-dialog-title"
    class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-[336px] overflow-y-auto rounded-lg border border-outline-variant bg-white p-gutter-lg text-on-surface shadow-xl backdrop:bg-black/55 backdrop:backdrop-blur-sm">
    <div class="flex flex-col items-center text-center">
        <span class="grid size-10 place-items-center rounded-full bg-error-container text-error">
            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-none stroke-current" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m10-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
            </svg>
        </span>
        <h2 id="logout-dialog-title" class="mt-gutter-sm type-title-md">Apakah Anda yakin ingin Log Out?</h2>
        <p class="mt-gutter-xs type-label-md font-normal text-on-surface-variant">
            Pastikan seluruh transaksi hari ini sudah tersimpan sebelum keluar dari akun pemilik outlet.
        </p>
    </div>

    <form method="POST" action="{{ $logoutUrl }}" class="mt-gutter-md grid grid-cols-2 gap-gutter-sm">
        @csrf
        <button type="button" data-close-logout
            class="inline-flex min-h-10 items-center justify-center rounded-md border border-outline-variant bg-surface-container-low px-gutter-md py-gutter-sm type-label-md text-on-surface transition-state hover:bg-surface-container-high focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            Tidak
        </button>
        <button type="submit"
            class="inline-flex min-h-10 items-center justify-center rounded-md bg-error px-gutter-md py-gutter-sm type-label-md text-on-error transition-state hover:bg-error/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-error">
            Iya
        </button>
    </form>
</dialog>