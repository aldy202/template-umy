@php
    $navigation = [
        [
            'label' => 'Dashboard',
            'icon' => 'layout-dashboard',
            'route' => 'dashboard',
            'active' => request()->routeIs('dashboard'),
        ],
        // Add new modules here as they ship, e.g. the Users module in Phase 7/8:
        // ['label' => 'Users', 'icon' => 'users', 'route' => 'users.index', 'active' => request()->routeIs('users.*')],
    ];
@endphp

<aside
    class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-sidebar-border bg-sidebar transition-all duration-200 lg:static lg:z-auto lg:translate-x-0"
    :class="{
        '-translate-x-full': !mobileOpen,
        'translate-x-0': mobileOpen,
        'lg:w-16': collapsed,
        'lg:w-64': !collapsed,
    }">
    <div class="flex h-16 shrink-0 items-center justify-between gap-2 border-b border-sidebar-border px-4">
        <a href="#" class="flex items-center gap-2 overflow-hidden">
            <span
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-primary text-sm font-semibold text-primary-foreground">
                U
            </span>
            <span x-show="!collapsed" x-cloak
                class="truncate font-heading text-base font-semibold text-sidebar-foreground">
                {{ config('app.name', 'UMY App') }}
            </span>
        </a>
        <button type="button" @click="mobileOpen = false"
            class="text-sidebar-foreground/60 hover:text-sidebar-foreground lg:hidden">
            <span class="sr-only">Close sidebar</span>
            <x-icon name="x" class="h-5 w-5" />
        </button>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-2 py-4">
        @foreach ($navigation as $item)
            <a href="{{ route($item['route']) }}"
            @if ($item['active'])
                aria-current="page"
            @endif
            :title="collapsed ? '{{ $item['label'] }}' : ''"
            class="flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors {{ $item['active'] ? 'bg-sidebar-accent text-sidebar-accent-foreground' : 'text-sidebar-foreground/70 hover:bg-sidebar-accent hover:text-sidebar-accent-foreground' }}"
            >
            <x-icon :name="$item['icon']" class="h-5 w-5 shrink-0" />
            <span x-show="!collapsed" x-cloak class="truncate">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="border-t border-sidebar-border p-2">
        <button type="button" @click="toggleCollapsed()"
            class="hidden w-full items-center justify-center gap-2 rounded-md px-3 py-2 text-sm text-sidebar-foreground/60 hover:bg-sidebar-accent hover:text-sidebar-accent-foreground lg:flex">
            <x-icon name="chevrons-left" class="h-5 w-5 transition-transform"
                x-bind:class="collapsed ? 'rotate-180' : ''" />
            <span x-show="!collapsed" x-cloak>Collapse</span>
        </button>

        <div class="mt-2 flex items-center gap-3 rounded-md px-3 py-2">
            <span
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-muted text-xs font-semibold text-muted-foreground">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </span>
            <div x-show="!collapsed" x-cloak class="min-w-0 flex-1">
                <p class="truncate text-sm font-medium text-sidebar-foreground">
                    {{ auth()->user()->name ?? 'Guest User' }}</p>
                <p class="truncate text-xs text-sidebar-foreground/60">{{ auth()->user()->email ?? 'guest@umy.ac.id' }}
                </p>
            </div>
            @if (Route::has('logout'))
                <form method="POST" action="#" x-show="!collapsed" x-cloak>
                    @csrf
                    <button type="submit" class="text-sidebar-foreground/60 hover:text-destructive" title="Logout">
                        <x-icon name="log-out" class="h-4 w-4" />
                    </button>
                </form>
            @endif
        </div>
    </div>
</aside>
