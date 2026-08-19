<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>@yield('title', config('app.name', 'UMY App'))</title>

<link rel="icon" href="/favicon.ico" sizes="any">

<script>
    (function () {
        var stored = localStorage.getItem('theme') ?? 'system';
        var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        var isDark = stored === 'dark' || (stored === 'system' && prefersDark);
        document.documentElement.classList.toggle('dark', isDark);
    })();
</script>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<header class="flex h-16 shrink-0 items-center gap-4 border-b border-border px-4 lg:px-6">
    <button
        type="button"
        @click="toggleMobile()"
        class="text-muted-foreground hover:text-foreground lg:hidden"
    >
        <span class="sr-only">Open sidebar</span>
        <x-icon name="menu" class="h-5 w-5" />
    </button>

    <button
        type="button"
        @click="toggleCollapsed()"
        class="hidden text-muted-foreground hover:text-foreground lg:inline-flex"
    >
        <span class="sr-only">Toggle sidebar</span>
        <x-icon name="panel-left" class="h-5 w-5" />
    </button>

    <div class="min-w-0 flex-1">
        @hasSection('title')
            <h1 class="truncate text-sm font-semibold text-foreground">@yield('title')</h1>
        @endif
    </div>

    <div class="flex items-center gap-1">
        {{-- Notifications --}}
        <div class="relative" x-data="{ open: false }">
            <button
                type="button"
                @click="open = !open"
                @click.outside="open = false"
                class="relative rounded-md p-2 text-muted-foreground hover:bg-accent hover:text-accent-foreground"
            >
                <span class="sr-only">Notifications</span>
                <x-icon name="bell" class="h-5 w-5" />
                <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-destructive"></span>
            </button>

            <div
                x-show="open"
                x-transition
                x-cloak
                class="absolute right-0 z-50 mt-2 w-72 rounded-md border border-border bg-popover p-2 text-popover-foreground shadow-md"
            >
                <p class="px-2 py-1.5 text-sm font-medium">Notifications</p>
                <p class="px-2 py-4 text-center text-sm text-muted-foreground">No new notifications.</p>
            </div>
        </div>

        {{-- Theme toggle: light -> dark -> system --}}
        <button
            type="button"
            x-data="themeToggle()"
            @click="cycle()"
            :title="'Theme: ' + theme"
            class="rounded-md p-2 text-muted-foreground hover:bg-accent hover:text-accent-foreground"
        >
            <span class="sr-only">Toggle theme</span>
            <x-icon name="sun" class="h-5 w-5" x-show="theme === 'light'" />
            <x-icon name="moon" class="h-5 w-5" x-show="theme === 'dark'" />
            <x-icon name="monitor" class="h-5 w-5" x-show="theme === 'system'" />
        </button>

        {{-- User menu --}}
        <div class="relative" x-data="{ open: false }">
            <button
                type="button"
                @click="open = !open"
                @click.outside="open = false"
                class="flex items-center gap-2 rounded-md p-1.5 hover:bg-accent"
            >
                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-muted text-xs font-semibold text-muted-foreground">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </span>
                <x-icon name="chevron-down" class="hidden h-4 w-4 text-muted-foreground lg:block" />
            </button>

            <div
                x-show="open"
                x-transition
                x-cloak
                class="absolute right-0 z-50 mt-2 w-48 rounded-md border border-border bg-popover p-1 text-popover-foreground shadow-md"
            >
                <div class="px-2 py-1.5">
                    <p class="truncate text-sm font-medium">{{ auth()->user()->name ?? 'Guest User' }}</p>
                    <p class="truncate text-xs text-muted-foreground">{{ auth()->user()->email ?? 'guest@umy.ac.id' }}</p>
                </div>
                <div class="my-1 h-px bg-border"></div>
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2 rounded-sm px-2 py-1.5 text-left text-sm text-destructive hover:bg-accent">
                            <x-icon name="log-out" class="h-4 w-4" />
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-2 rounded-sm px-2 py-1.5 text-sm text-muted-foreground hover:bg-accent">
                        <x-icon name="log-out" class="h-4 w-4" />
                        Login
                    </a>
                @endif
            </div>
        </div>
    </div>
</header>
