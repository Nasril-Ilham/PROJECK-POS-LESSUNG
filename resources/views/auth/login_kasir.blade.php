<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Kasir — LessungCoffee POS</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background text-on-surface type-body-md">
    <div class="flex min-h-screen w-full min-w-0 flex-col">
        <header class="w-full min-w-0 px-gutter-lg pt-gutter-lg sm:pt-gutter-xl">
            <a href="{{ route('login.kasir') }}" class="inline-flex items-center gap-gutter-sm" aria-label="LessungCoffee POS">
                <span class="grid size-8 place-items-center rounded-md bg-primary text-on-primary">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-none stroke-current" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h12v7a4 4 0 0 1-4 4H9a4 4 0 0 1-4-4V8Zm12 2h1a2 2 0 1 1 0 4h-1M8 4h8M8 6h8" />
                    </svg>
                </span>
                <span>
                    <span class="block type-title-md">LessungCoffee</span>
                    <span class="block type-label-md text-on-surface-variant">Sistem Kasir &amp; Admin</span>
                </span>
            </a>
        </header>

        <main class="flex w-full min-w-0 flex-1 items-center justify-start px-gutter-md py-section sm:justify-center">
            <section aria-labelledby="login-title" class="w-full min-w-0 max-w-[336px] rounded-xl border border-outline-variant bg-surface-container-lowest p-gutter-lg">
                <h1 id="login-title" class="type-headline-md">Masuk ke Sistem</h1>
                <p class="mt-gutter-xs type-body-md text-on-surface-variant">Pilih peran akses lalu masukkan username atau email dan kata sandi Anda.</p>

                <div class="mt-gutter-lg">
                    <p class="mb-gutter-xs type-label-md">Peran Akses</p>
                    <nav aria-label="Pilih peran" class="grid grid-cols-2 gap-gutter-sm">
                        <a href="{{ route('login.kasir') }}" aria-current="page" class="inline-flex min-h-8 items-center justify-center gap-gutter-xs rounded-md border border-primary bg-primary px-gutter-sm py-gutter-xs type-label-md text-on-primary">
                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 10h16v10H4zM7 10V6h10v4M8 14h2m4 0h2M8 17h2m4 0h2" />
                            </svg>
                            Kasir
                        </a>
                        <a href="{{ route('login.admin') }}" class="inline-flex min-h-8 items-center justify-center gap-gutter-xs rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-sm py-gutter-xs type-label-md transition-state hover:bg-surface-container-high">
                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 19 6v5c0 4.5-2.9 7.7-7 10-4.1-2.3-7-5.5-7-10V6l7-3Zm-2.5 9 1.7 1.7 3.5-3.5" />
                            </svg>
                            Admin
                        </a>
                    </nav>
                </div>

                <form method="POST" action="{{ route('login.kasir.store') }}" class="mt-gutter-md space-y-gutter-sm">
                    @csrf
                    <div>
                        <label for="username" class="mb-gutter-xs block type-label-md">Username / Email</label>
                        <div class="relative">
                            <svg aria-hidden="true" viewBox="0 0 24 24" class="pointer-events-none absolute left-gutter-sm top-1/2 size-4 -translate-y-1/2 fill-none stroke-on-surface-variant" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 12a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm-7 7a7 7 0 0 1 14 0H5Z" />
                            </svg>
                            <input id="username" name="username_or_email" type="text" value="{{ old('username_or_email', 'kasir') }}" autocomplete="username" required
                                class="h-10 w-full rounded-md border border-outline-variant bg-surface-container-lowest pl-10 pr-gutter-md type-body-md outline-none transition-state focus:border-primary focus:ring-2 focus:ring-primary/15">
                        </div>
                        @error('username_or_email')
                            <p role="alert" class="mt-gutter-xs type-label-md text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-gutter-xs block type-label-md">Kata Sandi</label>
                        <div class="relative">
                            <svg aria-hidden="true" viewBox="0 0 24 24" class="pointer-events-none absolute left-gutter-sm top-1/2 size-4 -translate-y-1/2 fill-none stroke-on-surface-variant" stroke-width="1.8">
                                <rect x="5" y="10" width="14" height="11" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 1 1 8 0v3m-4 4v3" />
                            </svg>
                            <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required
                                class="h-10 w-full rounded-md border border-outline-variant bg-surface-container-lowest pl-10 pr-10 type-body-md outline-none transition-state placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/15">
                            <button type="button" aria-label="Tampilkan kata sandi" aria-pressed="false" aria-controls="password" data-password-toggle
                                class="absolute right-gutter-sm top-1/2 grid size-7 -translate-y-1/2 place-items-center rounded-sm text-on-surface-variant transition-state hover:bg-surface-container-high focus-visible:outline-2 focus-visible:outline-primary">
                                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z" />
                                    <circle cx="12" cy="12" r="2.5" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p role="alert" class="mt-gutter-xs type-label-md text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="inline-flex min-h-9 w-full items-center justify-center gap-gutter-sm rounded-md bg-primary px-gutter-md py-gutter-sm type-label-md text-on-primary transition-state hover:bg-primary-container focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:scale-[0.99]">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-none stroke-current" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 5h6v14h-6m-2-4 3-3-3-3m3 3H4" />
                        </svg>
                        Masuk sebagai Kasir
                    </button>
                </form>
            </section>
        </main>

        <footer class="w-full min-w-0 px-gutter-lg pb-gutter-lg type-label-md text-on-surface-variant">
            LessungCoffee POS
        </footer>
    </div>
</body>
</html>
