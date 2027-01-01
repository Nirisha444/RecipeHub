<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'RecipeHub') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#FAF7F2]">

    <!-- Main Container -->
    <div class="min-h-screen flex items-center justify-center p-4 sm:p-8">

        <div class="w-full max-w-6xl min-h-[650px] bg-white rounded-3xl shadow-xl overflow-hidden flex flex-col md:flex-row">

            <!-- LEFT: FOOD PHOTOGRAPHY -->
            <div class="relative w-full md:w-[55%] md:flex-none min-h-[320px] md:min-h-[650px]">

                <!-- Background Image -->
                <img
                    src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=1200&auto=format&fit=crop&q=85"
                    alt="Fresh and colourful healthy food"
                    class="absolute inset-0 w-full h-full object-cover"
                >

                <!-- Dark Overlay -->
                <div class="absolute inset-0 bg-black/40"></div>

                <!-- RecipeHub Logo -->
                <div class="absolute top-9 left-9 right-9">

                    <a href="{{ route('home') }}"
                       class="text-2xl font-bold tracking-tight text-white">
                        RecipeHub<span class="text-[#C58D91]">.</span>
                    </a>

                </div>

                <!-- Image Text -->
                <div class="absolute bottom-10 left-9 right-9 text-white">

                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-white/90 mb-4">
                        Discover · Cook · Share
                    </p>

                    <h1 class="text-3xl lg:text-4xl font-semibold leading-[1.2] max-w-md">
                        Good food brings people together.
                    </h1>

                    <p class="mt-4 text-sm leading-7 text-white/85 max-w-md">
                        Explore recipes, share your creations and find inspiration
                        for your next delicious meal.
                    </p>

                </div>

            </div>

            <!-- RIGHT: AUTHENTICATION FORM -->
            <div class="w-full md:w-[45%] md:flex-none flex items-center justify-center px-7 py-12 sm:px-12 lg:px-14">

                <div class="w-full max-w-sm">

                    <!-- Back to Home -->
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-2 text-sm font-medium text-[#7B303C] hover:text-[#3D3030] transition">

                        <span>←</span>
                        Back to home

                    </a>

                    <!-- Login / Register Content -->
                    <div class="mt-9">

                        {{ $slot }}

                    </div>

                    <!-- Footer -->
                    <p class="text-center text-xs text-gray-400 mt-10">
                        © {{ date('Y') }} RecipeHub. Made with love for food.
                    </p>

                </div>

            </div>

        </div>

    </div>

</body>
</html>
