@php
    $authenticatedUser = auth()->user();
    $isAdmin = $authenticatedUser?->isAdmin() ?? false;
    if (! isset($navigationItems)) {
        $navigationItems = [];
        if ($isAdmin) {
            $navigationItems[] = ['key' => 'home', 'label' => 'Home Page', 'href' => route('dashboard'), 'icon' => 'home'];
        }
        $navigationItems[] = ['key' => 'menu-kasir', 'label' => 'Menu & Kasir', 'href' => route('menu.index'), 'icon' => 'utensils'];
        if ($isAdmin) {
            $navigationItems[] = ['key' => 'kelola-menu', 'label' => 'Kelola Menu', 'href' => route('menu.manage'), 'icon' => 'menu'];
        }
        $navigationItems[] = ['key' => 'riwayat', 'label' => 'Riwayat', 'href' => route('riwayat.index'), 'icon' => 'history'];
    }
    $activeMenu = $activeMenu ?? 'home';
    $brandUrl = $brandUrl ?? ($isAdmin ? route('dashboard') : route('menu.index'));
    $userName = $userName ?? $authenticatedUser?->nama ?? 'Raka Pratama';
    $userRole = $userRole ?? $authenticatedUser?->role ?? 'Admin & Kasir';
    $logoutUrl = $logoutUrl ?? route('logout');
@endphp

<aside class="flex h-screen min-h-screen w-[206px] shrink-0 flex-col bg-surface-container-low px-gutter-md py-gutter-lg text-on-surface">
    <a href="{{ $brandUrl }}" aria-label="LessungCoffee POS" class="inline-flex items-center gap-gutter-sm">
        <span class="grid size-8 shrink-0 place-items-center rounded-md bg-primary text-on-primary">
            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-none stroke-current" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h12v7a4 4 0 0 1-4 4H9a4 4 0 0 1-4-4V8Zm12 2h1a2 2 0 1 1 0 4h-1M8 4h8M8 6h8" />
            </svg>
        </span>
        <span class="min-w-0">
            <span class="block truncate type-title-md">LessungCoffee</span>
            <span class="block type-label-md text-on-surface-variant">POS Kasir &amp; Admin</span>
        </span>
    </a>

    <nav aria-label="Navigasi utama" class="mt-gutter-lg flex flex-col gap-gutter-xs">
        @foreach ($navigationItems as $item)
            <a href="{{ $item['href'] }}" @if ($activeMenu === $item['key']) aria-current="page" @endif
                @class([
                    'inline-flex min-h-10 items-center gap-gutter-sm rounded-md px-gutter-sm type-label-md transition-state focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary',
                    'bg-primary text-on-primary' => $activeMenu === $item['key'],
                    'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' => $activeMenu !== $item['key'],
                ])>
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 shrink-0 fill-none stroke-current" stroke-width="1.8">
                    @switch ($item['icon'])
                        @case('home')
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3 11 9-7 9 7v9h-6v-6H9v6H3v-9Z" />
                            @break
                        @case('utensils')
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 3v6a3 3 0 0 0 6 0V3M7 3v18m10-18v18m0-18c2 2 3 5 3 8h-3" />
                            @break
                        @case('menu')
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5h14v14H5zM8 9h8M8 12h5m-5 3h8m-1-8 1 1 2-2" />
                            @break
                        @case('history')
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16v13H4zM8 4v6m8-6v6M7 13h3m4 0h3m-10 4h3m4 0h3M3 4v3h3" />
                            @break
                        @default
                            <circle cx="12" cy="12" r="8" />
                    @endswitch
                </svg>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="mt-auto border-t border-outline-variant pt-gutter-md">
        <div class="flex items-center gap-gutter-sm">
            <span class="grid size-10 shrink-0 place-items-center rounded-full border border-outline-variant text-on-surface-variant">
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-none stroke-current" stroke-width="1.6">
                    <circle cx="12" cy="8" r="3.5" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 21v-2a7 7 0 0 1 14 0v2H5Z" />
                </svg>
            </span>
            <span class="min-w-0">
                <span class="block truncate type-label-md">{{ $userName }}</span>
                <span class="block truncate type-label-md text-on-surface-variant">{{ $userRole }}</span>
            </span>
        </div>

        <button type="button" data-logout-open class="mt-gutter-sm inline-flex min-h-10 w-full items-center gap-gutter-sm border-0 bg-transparent px-gutter-sm text-left type-label-md text-on-surface-variant transition-state hover:bg-surface-container-high hover:text-on-surface focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 shrink-0 fill-none stroke-current" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 5h6v14h-6m-2-4 3-3-3-3m3 3H4" />
            </svg>
            <span>Log Out</span>
        </button>
    </div>
</aside>

@include('shared.modal_logout', ['logoutUrl' => $logoutUrl])
