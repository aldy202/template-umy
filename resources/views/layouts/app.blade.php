<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    @include('layouts.partials.head')
</head>
<body class="h-full bg-background font-sans text-foreground antialiased">
    <div class="flex h-full" x-data="sidebar()">

        {{-- Mobile drawer backdrop --}}
        <div
            x-show="mobileOpen"
            x-transition.opacity
            x-cloak
            @click="mobileOpen = false"
            class="fixed inset-0 z-40 bg-foreground/50 lg:hidden"
        ></div>

        @include('layouts.partials.sidebar')

        <div class="flex min-w-0 flex-1 flex-col">
            @include('layouts.partials.header')

            <main class="flex-1 overflow-y-auto px-4 py-6 lg:px-6">
                @hasSection('breadcrumb')
                    <nav aria-label="Breadcrumb" class="mb-4 flex items-center gap-1.5 text-sm text-muted-foreground">
                        @yield('breadcrumb')
                    </nav>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>