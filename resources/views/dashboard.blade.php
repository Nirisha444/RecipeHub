<x-app-layout>

    <div class="min-h-screen bg-[#FAF7F2] text-[#3D3030]">

        <main class="mx-auto max-w-7xl px-5 py-10 sm:px-8 lg:py-12">

            {{-- PAGE INTRODUCTION --}}
            <section class="flex flex-col justify-between gap-6 md:flex-row md:items-center">

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#8C7775]">
                        YOUR PERSONAL SPACE
                    </p>

                    <h1 class="mt-3 font-serif text-4xl font-semibold leading-tight sm:text-5xl">
                        Welcome back, {{ auth()->user()->name }}.
                    </h1>

                    <p class="mt-3 text-sm leading-6 text-[#8C7775]">
                        Your recipes, your favourites and a little inspiration for today.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">

                    <a href="{{ route('recipes.index') }}"
                       class="border border-[#E9DFC9] px-5 py-3 text-sm font-semibold text-[#3D3030] transition hover:bg-white">
                        Explore
                    </a>

                    <a href="{{ route('recipes.create') }}"
                       class="bg-[#7B303C] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#5E232D]">
                        + Create Recipe
                    </a>

                </div>

            </section>


            {{-- FEATURED RECIPE --}}
            <section class="mt-10 grid overflow-hidden bg-[#F6EEEE] lg:grid-cols-2">

                <div class="flex flex-col justify-center px-7 py-10 sm:px-12 lg:py-14">

                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#C58D91]">
                        A TASTE OF YOUR KITCHEN
                    </p>

                    @if($myRecipes->count() > 0)

                        @php($featuredRecipe = $myRecipes->first())

                        <h2 class="mt-5 font-serif text-3xl font-semibold leading-tight text-[#3D3030] sm:text-4xl">
                            {{ $featuredRecipe->title }}
                        </h2>

                        <p class="mt-4 text-sm text-[#8C7775]">
                            {{ $featuredRecipe->category->name ?? 'Your latest recipe' }}
                            <span class="mx-2">·</span>
                            {{ $featuredRecipe->created_at->format('d M Y') }}
                        </p>

                        <p class="mt-4 max-w-md text-sm leading-7 text-[#8C7775]">
                            {{ $featuredRecipe->description ?? 'One of your latest creations, saved in your personal recipe collection.' }}
                        </p>

                        <a href="{{ route('recipes.show', $featuredRecipe) }}"
                           class="mt-7 inline-flex w-fit items-center gap-3 border-b border-[#D8C9A7] pb-2 text-sm font-semibold text-[#3D3030] transition hover:text-[#C58D91]">
                            View your recipe <span>→</span>
                        </a>

                    @else

                        <h2 class="mt-5 font-serif text-3xl font-semibold leading-tight text-[#3D3030] sm:text-4xl">
                            Every great recipe begins somewhere.
                        </h2>

                        <p class="mt-4 max-w-md text-sm leading-7 text-[#8C7775]">
                            Start sharing your cooking ideas and build your own collection of delicious recipes.
                        </p>

                        <a href="{{ route('recipes.create') }}"
                           class="mt-7 inline-flex w-fit bg-[#7B303C] px-6 py-3 text-sm font-semibold text-white hover:bg-[#5E232D]">
                            Add Your First Recipe →
                        </a>

                    @endif

                </div>


                <div class="relative min-h-[280px] bg-[#F6EEEE] lg:min-h-[390px]">

                    @if($myRecipes->count() > 0 && $featuredRecipe->image_path)

                        <img
                            src="{{ asset('storage/' . $featuredRecipe->image_path) }}"
                            alt="{{ $featuredRecipe->title }}"
                            class="absolute inset-0 h-full w-full object-cover"
                        >

                    @else

                        <img
                            src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1200&q=85"
                            alt="Freshly prepared food"
                            class="absolute inset-0 h-full w-full object-cover"
                        >

                    @endif

                </div>

            </section>


            {{-- STATISTICS --}}
            <section class="mt-8 grid gap-4 sm:grid-cols-2">

                <div class="flex items-center justify-between border border-[#E9DFC9] bg-white p-6 sm:p-8">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[#8C7775]">
                            Recipes Created
                        </p>

                        <p class="mt-3 font-serif text-4xl font-semibold">
                            {{ $recipeCount }}
                        </p>

                        <p class="mt-2 text-sm text-[#8C7775]">
                            Your personal creations
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center bg-[#F6EEEE] text-2xl text-[#8C7775]">
                        ✳
                    </div>

                </div>


                <div class="flex items-center justify-between border border-[#E9DFC9] bg-white p-6 sm:p-8">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[#8C7775]">
                            Saved Favourites
                        </p>

                        <p class="mt-3 font-serif text-4xl font-semibold">
                            {{ $favouriteCount }}
                        </p>

                        <p class="mt-2 text-sm text-[#8C7775]">
                            Recipes worth keeping
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center bg-[#F6EEEE] text-2xl text-[#A58B6B]">
                        ♡
                    </div>

                </div>

            </section>


            {{-- MY RECIPES --}}
            <section class="mt-16">

                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">

                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#8C7775]">
                            MADE BY YOU
                        </p>

                        <h2 class="mt-3 font-serif text-3xl font-semibold">
                            My Recipes
                        </h2>

                        <p class="mt-2 text-sm text-[#8C7775]">
                            Your latest cooking creations.
                        </p>
                    </div>

                    <a href="{{ route('recipes.index') }}"
                       class="text-sm font-semibold text-[#8C7775] hover:text-[#3D3030]">
                        Explore recipes →
                    </a>

                </div>


                @if($myRecipes->count() > 0)

                    <div class="mt-7 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

                        @foreach($myRecipes as $recipe)

                            <a href="{{ route('recipes.show', $recipe) }}"
                               class="group min-w-0">

                                <div class="relative aspect-[4/3] overflow-hidden bg-[#F6EEEE]">

                                    @if($recipe->image_path)

                                        <img
                                            src="{{ asset('storage/' . $recipe->image_path) }}"
                                            alt="{{ $recipe->title }}"
                                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                        >

                                    @else

                                        <div class="flex h-full items-center justify-center font-serif text-2xl italic text-[#8C7775]">
                                            RecipeHub
                                        </div>

                                    @endif

                                </div>

                                <div class="mt-4">

                                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C7775]">
                                        {{ $recipe->category->name ?? 'Recipe' }}
                                    </p>

                                    <h3 class="mt-2 break-words font-serif text-xl font-semibold leading-snug transition group-hover:text-[#8C7775]">
                                        {{ $recipe->title }}
                                    </h3>

                                    <p class="mt-2 line-clamp-2 text-sm leading-6 text-[#8C7775]">
                                        {{ $recipe->description ?? 'A delicious recipe from your kitchen.' }}
                                    </p>

                                    <p class="mt-4 text-xs text-[#8C7775]">
                                        {{ $recipe->created_at->format('d M Y') }}
                                    </p>

                                </div>

                            </a>

                        @endforeach

                    </div>

                @else

                    <div class="mt-7 border border-dashed border-[#E9DFC9] bg-[#F6EEEE] px-6 py-12 text-center">

                        <h3 class="font-serif text-2xl font-semibold">
                            Your collection starts here.
                        </h3>

                        <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-[#8C7775]">
                            Add your first recipe and start building your personal kitchen collection.
                        </p>

                        <a href="{{ route('recipes.create') }}"
                           class="mt-6 inline-block bg-[#7B303C] px-6 py-3 text-sm font-semibold text-white hover:bg-[#5E232D]">
                            Create a Recipe
                        </a>

                    </div>

                @endif

            </section>


            {{-- FAVOURITES --}}
            <section class="mt-16 border-t border-[#E9DFC9] pt-12">

                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">

                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#8C7775]">
                            YOUR COLLECTION
                        </p>

                        <h2 class="mt-3 font-serif text-3xl font-semibold">
                            Favourite Recipes
                        </h2>

                        <p class="mt-2 text-sm text-[#8C7775]">
                            Your saved recipes, all in one place.
                        </p>
                    </div>

                    <a href="{{ route('recipes.index') }}"
                       class="text-sm font-semibold text-[#8C7775] hover:text-[#3D3030]">
                        Discover more →
                    </a>

                </div>


                @if($favourites->count() > 0)

                    <div class="mt-7 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

                        @foreach($favourites as $favourite)

                            @if($favourite->recipe)

                                <a href="{{ route('recipes.show', $favourite->recipe) }}"
                                   class="group min-w-0">

                                    <div class="relative aspect-[4/3] overflow-hidden bg-[#F6EEEE]">

                                        @if($favourite->recipe->image_path)

                                            <img
                                                src="{{ asset('storage/' . $favourite->recipe->image_path) }}"
                                                alt="{{ $favourite->recipe->title }}"
                                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                            >

                                        @else

                                            <div class="flex h-full items-center justify-center font-serif text-2xl italic text-[#8C7775]">
                                                RecipeHub
                                            </div>

                                        @endif

                                    </div>

                                    <div class="mt-4">

                                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C7775]">
                                            {{ $favourite->recipe->category->name ?? 'Recipe' }}
                                        </p>

                                        <h3 class="mt-2 break-words font-serif text-xl font-semibold leading-snug transition group-hover:text-[#8C7775]">
                                            {{ $favourite->recipe->title }}
                                        </h3>

                                        <p class="mt-2 text-sm text-[#8C7775]">
                                            By {{ $favourite->recipe->user->name ?? 'RecipeHub member' }}
                                        </p>

                                    </div>

                                </a>

                            @endif

                        @endforeach

                    </div>

                @else

                    <div class="mt-7 border border-dashed border-[#E9DFC9] bg-[#F6EEEE] px-6 py-12 text-center">

                        <h3 class="font-serif text-2xl font-semibold">
                            Keep the recipes you love close.
                        </h3>

                        <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-[#8C7775]">
                            Browse the RecipeHub collection and save your favourite dishes here.
                        </p>

                        <a href="{{ route('recipes.index') }}"
                           class="mt-6 inline-block border border-[#7B303C] px-6 py-3 text-sm font-semibold text-[#7B303C] transition hover:bg-[#7B303C] hover:text-white">
                            Explore Recipes
                        </a>

                    </div>

                @endif

            </section>


            {{-- CLOSING BANNER --}}
            <section class="mt-16 flex flex-col justify-between gap-6 bg-[#F6EEEE] p-7 sm:flex-row sm:items-center sm:p-10">

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#8C7775]">
                        SHARE SOMETHING DELICIOUS
                    </p>

                    <h2 class="mt-3 font-serif text-3xl font-semibold">
                        Have another recipe in mind?
                    </h2>

                    <p class="mt-2 text-sm text-[#8C7775]">
                        Add your next creation and share it with the community.
                    </p>
                </div>

                <a href="{{ route('recipes.create') }}"
                   class="inline-flex shrink-0 items-center justify-center gap-3 bg-[#7B303C] px-7 py-4 text-sm font-semibold text-white transition hover:bg-[#5E232D]">
                    Add a Recipe <span>→</span>
                </a>

            </section>


        </main>

    </div>

</x-app-layout>
