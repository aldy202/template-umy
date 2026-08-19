@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <div class="overflow-hidden rounded-2xl border border-border bg-card shadow-lg">
        {{-- UMY tricolor identity bar: primary green / warning yellow / destructive red --}}
        <div class="flex h-1.5 w-full">
            <span class="flex-1 bg-primary"></span>
            <span class="flex-1 bg-warning"></span>
            <span class="flex-1 bg-destructive"></span>
        </div>

        <div class="px-8 py-10">
            <div class="flex flex-col items-center text-center">
                {{-- Drop the official seal at public/images/logo-umy.png and it
                     replaces this placeholder automatically, no code change needed. --}}
                @if (file_exists(public_path('images/logo-umy.png')))
                    <img
                        src="{{ asset('images/logo-umy.png') }}"
                        alt="Logo Universitas Muhammadiyah Yogyakarta"
                        class="h-24 w-24 object-contain"
                    >
                @else
                    <span class="flex h-24 w-24 items-center justify-center rounded-full bg-accent text-2xl font-bold text-accent-foreground">
                        UMY
                    </span>
                @endif

                <h1 class="mt-4 text-2xl font-semibold text-foreground">
                    {{ config('app.name', 'UMY App') }}
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Universitas Muhammadiyah Yogyakarta
                </p>
            </div>

            @if ($errors->any())
                <div class="mt-6 rounded-md border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive">
                    {{ $errors->first() }}
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('login.store') }}"
                class="mt-8 space-y-5"
                x-data="{ showPassword: false, submitting: false }"
                @submit="submitting = true"
            >
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-foreground">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="nama@umy.ac.id"
                        class="block w-full rounded-lg border border-input bg-secondary px-4 py-3 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring/30 @error('email') border-destructive @enderror"
                    >
                    @error('email')
                        <p class="mt-1.5 text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-foreground">Password</label>
                    <div class="relative">
                        <input
                            id="password"
                            :type="showPassword ? 'text' : 'password'"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="block w-full rounded-lg border border-input bg-secondary px-4 py-3 pr-11 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring/30 @error('password') border-destructive @enderror"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-muted-foreground hover:text-foreground"
                        >
                            <span class="sr-only" x-text="showPassword ? 'Hide password' : 'Show password'">Show password</span>
                            <x-icon name="eye" class="h-5 w-5" x-show="!showPassword" />
                            <x-icon name="eye-off" class="h-5 w-5" x-show="showPassword" x-cloak />
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-muted-foreground">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-input text-primary focus:ring-ring/30">
                        Remember me
                    </label>

                    {{-- Placeholder: wire to a real password-reset route once that flow is built --}}
                    <span class="text-muted-foreground/60" title="Coming soon">Forgot password?</span>
                </div>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 py-3 text-sm font-bold uppercase tracking-wide text-primary-foreground shadow-sm transition-colors hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-70"
                >
                    <svg x-show="submitting" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <span x-text="submitting ? 'Signing in…' : 'Login'">Login</span>
                </button>
            </form>

            {{-- SSO placeholder: swap this block for the real UMY SSO redirect once available.
                 Disabled on purpose - no fabricated SSO flow. --}}
            <div class="mt-6">
                <div class="flex items-center gap-3">
                    <div class="h-px flex-1 bg-border"></div>
                    <span class="text-xs uppercase text-muted-foreground">Or</span>
                    <div class="h-px flex-1 bg-border"></div>
                </div>

                <button
                    type="button"
                    disabled
                    title="UMY SSO integration coming soon"
                    class="mt-4 flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-lg border border-input bg-muted px-4 py-3 text-sm font-medium text-muted-foreground"
                >
                    Login with UMY SSO
                </button>
            </div>
        </div>
    </div>

    <p class="mt-6 text-center text-xs text-muted-foreground">
        &copy; {{ now()->year }} Universitas Muhammadiyah Yogyakarta. All rights reserved.
    </p>
@endsection