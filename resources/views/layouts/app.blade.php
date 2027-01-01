<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'RecipeHub') }}</title>

    <meta name="description" content="Discover, create and share recipes with the RecipeHub community.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">

    <div class="min-h-screen flex flex-col bg-[#FAF7F2]">

        @include('layouts.navigation')

        @isset($header)
            <header class="bg-[#F6EEEE]">
                <div class="mx-auto max-w-7xl px-5 py-6 sm:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="flex-1">
            @if (session('success'))
                <div x-data="{ show: true }"
                     x-show="show"
                     x-transition
                     role="status"
                     class="mx-auto max-w-7xl px-5 pt-6 sm:px-8">
                    <div class="flex items-center justify-between gap-4 rounded-lg border border-[#E8DDE0] border-l-4 border-l-[#7B303C] bg-[#F6EEEE] px-5 py-3.5 text-sm font-medium text-[#3D3030] shadow-sm">
                        <span>{{ session('success') }}</span>
                        <button type="button"
                                @click="show = false"
                                aria-label="Dismiss notification"
                                class="text-[#7B303C] hover:text-[#5E232D]">
                            &times;
                        </button>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div x-data="{ show: true }"
                     x-show="show"
                     x-transition
                     role="alert"
                     class="mx-auto max-w-7xl px-5 pt-6 sm:px-8">
                    <div class="flex items-center justify-between gap-4 rounded-lg border border-[#C58D91] bg-[#F6EEEE] px-5 py-3.5 text-sm font-medium text-[#7B303C] shadow-sm">
                        <span>{{ session('error') }}</span>
                        <button type="button"
                                @click="show = false"
                                aria-label="Dismiss notification"
                                class="text-[#7B303C] hover:text-[#5E232D]">
                            &times;
                        </button>
                    </div>
                </div>
            @endif

            {{ $slot }}
        </main>

        <footer class="bg-[#F6EEEE] text-[#3D3030]">
            <div class="mx-auto max-w-7xl px-6 py-14 lg:px-10">

                <div class="grid gap-10 md:grid-cols-3">

                    <div>
                        <a href="{{ route('home') }}" class="text-3xl font-editorial font-semibold">
                            RecipeHub<span class="text-[#7B303C]">.</span>
                        </a>

                        <p class="mt-4 max-w-xs text-sm leading-7 text-[#8C7775]">
                            A place for food lovers to discover new flavours,
                            share their creations and find inspiration.
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7B303C]">
                            Explore
                        </p>

                        <div class="mt-5 flex flex-col gap-3 text-sm text-[#8C7775]">
                            <a href="{{ route('home') }}" class="hover:text-[#7B303C]">Home</a>
                            <a href="{{ route('recipes.index') }}" class="hover:text-[#7B303C]">Discover recipes</a>

                            @auth
                                <a href="{{ route('dashboard') }}" class="hover:text-[#7B303C]">My dashboard</a>
                            @endauth
                        </div>
                    </div>

                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7B303C]">
                            Our philosophy
                        </p>

                        <p class="mt-5 max-w-xs text-sm leading-7 text-[#8C7775]">
                            Good food is meant to be shared.
                            Every recipe has a story, and every kitchen
                            has something special to offer.
                        </p>
                    </div>

                </div>

                <div class="mt-12 flex flex-col justify-between gap-3 border-t border-[#E8DDE0] pt-6 text-xs text-[#8C7775] sm:flex-row">
                    <p>© {{ date('Y') }} RecipeHub. All rights reserved.</p>
                    <p>Made for people who love good food.</p>
                </div>

            </div>
        </footer>

    </div>

</body>
</html>