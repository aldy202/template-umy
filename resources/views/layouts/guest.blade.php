<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    @include('layouts.partials.head')
</head>

<body class="flex min-h-full flex-col items-center bg-muted/40 px-4 py-10 font-sans text-foreground antialiased sm:py-16">
    <div class="w-full max-w-sm">
        @yield('content')
    </div>
</body>

</html>
