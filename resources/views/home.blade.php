<x-app-layout>

    <div class="overflow-hidden bg-[#FAF7F2]">

        {{-- HERO --}}
        <section class="relative bg-[#F6EEEE] text-[#3D3030]">

            <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-16 sm:px-8 lg:grid-cols-[1fr_1.05fr] lg:gap-16 lg:py-24 lg:px-10">

                {{-- HERO CONTENT --}}
                <div class="rh-animate relative z-10">

                    <p class="mb-7 flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-[#C58D91]">
                        <span class="h-px w-10 bg-[#7B303C]"></span>
                        Discover · Create · Share
                    </p>

                    <h1 class="max-w-2xl font-editorial text-5xl font-medium leading-[1.12] tracking-tight sm:text-6xl lg:text-7xl">
                        Every great meal begins with
                        <span class="italic text-[#C58D91]">inspiration.</span>
                    </h1>

                    <p class="mt-7 max-w-lg text-base leading-8 text-[#3D3030]/70">
                        Find recipes worth remembering, bring your favourite
                        dishes to life and share a little taste of your world
                        with fellow food lovers.
                    </p>

                    <div class="mt-10 flex flex-wrap gap-4">

                        <a href="{{ route('recipes.index') }}"
                           class="inline-flex items-center gap-3 bg-[#7B303C] px-7 py-4 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#5E232D]">
                            Explore recipes
                            <span>→</span>
                        </a>

                        @auth
                            <a href="{{ route('recipes.create') }}"
                               class="inline-flex items-center border border-[#7B303C] px-7 py-4 text-xs font-bold uppercase tracking-wider text-[#7B303C] hover:bg-[#7B303C] hover:text-white">
                                Share a recipe
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center border border-[#7B303C] px-7 py-4 text-xs font-bold uppercase tracking-wider text-[#7B303C] hover:bg-[#7B303C] hover:text-white">
                                Join our community
                            </a>
                        @endauth

                    </div>

                    <div class="mt-14 grid max-w-md grid-cols-3 border-t border-white/20 pt-7">

                        <div>
                            <p class="font-editorial text-2xl text-[#C58D91]">Discover</p>
                            <p class="mt-1 text-xs text-[#3D3030]/55">New flavours</p>
                        </div>

                        <div>
                            <p class="font-editorial text-2xl text-[#C58D91]">Create</p>
                            <p class="mt-1 text-xs text-[#3D3030]/55">Your own dishes</p>
                        </div>

                        <div>
                            <p class="font-editorial text-2xl text-[#C58D91]">Share</p>
                            <p class="mt-1 text-xs text-[#3D3030]/55">Your passion</p>
                        </div>

                    </div>

                </div>

                {{-- HERO IMAGE --}}
                <div class="relative rh-animate">

                    <div class="absolute -right-8 -top-8 h-40 w-40 rounded-full border border-[#7B303C]/50"></div>

                    <div class="relative z-10 overflow-hidden">

                        <img
                            src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=1400&auto=format&fit=crop&q=90"
                            alt="Freshly prepared pasta with herbs"
                            class="h-[390px] w-full object-cover sm:h-[520px]"
                        >

                    </div>

                    <div class="absolute -bottom-7 -left-5 z-20 max-w-[240px] bg-[#F6EEEE] p-5 text-[#3D3030] shadow-xl sm:-left-8 sm:p-7">

                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#7B303C]">
                            The RecipeHub philosophy
                        </p>

                        <p class="mt-3 font-editorial text-xl leading-snug sm:text-2xl">
                            Good food tastes even better when shared.
                        </p>

                    </div>

                </div>

            </div>

            <div class="absolute bottom-0 right-0 hidden h-32 w-32 border-l border-t border-white/10 lg:block"></div>

        </section>


        {{-- INTRODUCTION --}}
        <section class="mx-auto max-w-7xl px-6 py-24 sm:px-8 lg:px-10">

            <div class="grid gap-12 lg:grid-cols-[0.85fr_1.15fr] lg:items-end">

                <div>

                    <p class="rh-eyebrow">A world of flavour</p>

                    <h2 class="mt-5 max-w-xl font-editorial text-4xl leading-tight text-[#3D3030] sm:text-5xl">
                        More than recipes.
                        <span class="italic text-[#7B303C]">A love for food.</span>
                    </h2>

                </div>

                <div class="lg:pb-2">

                    <p class="max-w-2xl text-base leading-8 text-[#8C7775]">
                        Whether you are looking for a comforting family meal,
                        something new to experiment with or a sweet treat to
                        share, RecipeHub brings food inspiration together in
                        one place.
                    </p>

                    <a href="{{ route('recipes.index') }}"
                       class="mt-6 inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.16em] text-[#7B303C] hover:gap-5">
                        Browse the collection
                        <span>→</span>
                    </a>

                </div>

            </div>

            {{-- FOOD CATEGORY EDITORIAL CARDS --}}
            <div class="mt-14 grid gap-6 md:grid-cols-3">

                <a href="{{ route('recipes.index') }}" class="group">

                    <div class="relative overflow-hidden">
                        <img
                            src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=900&auto=format&fit=crop&q=85"
                            alt="Freshly prepared pizza"
                            class="h-[340px] w-full object-cover transition duration-700 group-hover:scale-105"
                        >

                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

                        <div class="absolute bottom-6 left-6 text-white">
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#F6EEEE]">
                                For every occasion
                            </p>
                            <h3 class="mt-2 font-editorial text-3xl">
                                Savoury delights
                            </h3>
                        </div>
                    </div>

                </a>


                <a href="{{ route('recipes.index') }}" class="group">

                    <div class="relative overflow-hidden">
                        <img
                            src="https://images.unsplash.com/photo-1488477181946-6428a0291777?w=900&auto=format&fit=crop&q=85"
                            alt="Beautiful dessert with fresh berries"
                            class="h-[340px] w-full object-cover transition duration-700 group-hover:scale-105"
                        >

                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

                        <div class="absolute bottom-6 left-6 text-white">
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#F6EEEE]">
                                A little indulgence
                            </p>
                            <h3 class="mt-2 font-editorial text-3xl">
                                Sweet moments
                            </h3>
                        </div>
                    </div>

                </a>


                <a href="{{ route('recipes.index') }}" class="group">

                    <div class="relative overflow-hidden">
                        <img
                            src="https://images.unsplash.com/photo-1547592180-85f173990554?w=900&auto=format&fit=crop&q=85"
                            alt="Fresh colourful salad"
                            class="h-[340px] w-full object-cover transition duration-700 group-hover:scale-105"
                        >

                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

                        <div class="absolute bottom-6 left-6 text-white">
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#F6EEEE]">
                                Fresh inspiration
                            </p>
                            <h3 class="mt-2 font-editorial text-3xl">
                                Fresh creations
                            </h3>
                        </div>
                    </div>

                </a>

            </div>

        </section>


        {{-- FEATURE STRIP --}}
        <section class="bg-[#F6EEEE]">

            <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 sm:px-8 lg:grid-cols-2 lg:px-10">

                <div class="relative">

                    <img
                        src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=1200&auto=format&fit=crop&q=85"
                        alt="A beautiful home kitchen"
                        class="h-[370px] w-full object-cover sm:h-[460px]"
                    >

                    <div class="absolute -bottom-5 -right-4 hidden h-28 w-28 border-2 border-[#7B303C] sm:block"></div>

                </div>

                <div class="lg:pl-8">

                    <p class="rh-eyebrow">Your kitchen, your story</p>

                    <h2 class="mt-5 font-editorial text-4xl leading-tight text-[#3D3030] sm:text-5xl">
                        The best recipes are the ones we pass around.
                    </h2>

                    <p class="mt-6 text-base leading-8 text-[#8C7775]">
                        Have a dish you are proud of? Share your ingredients,
                        cooking instructions and photographs. Let others
                        discover what makes your recipe special.
                    </p>

                    @auth
                        <a href="{{ route('recipes.create') }}"
                           class="mt-9 inline-flex items-center gap-3 bg-[#7B303C] px-7 py-4 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#5E232D]">
                            Share your recipe
                            <span>→</span>
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="mt-9 inline-flex items-center gap-3 bg-[#7B303C] px-7 py-4 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#5E232D]">
                            Share your recipe
                            <span>→</span>
                        </a>
                    @endauth

                </div>

            </div>

        </section>


        {{-- FINAL CTA --}}
        <section class="relative overflow-hidden bg-[#7B303C] px-6 py-24 text-center text-white sm:px-8">

            <div class="absolute -left-20 -top-20 h-64 w-64 rounded-full border border-white/15"></div>
            <div class="absolute -bottom-28 -right-16 h-80 w-80 rounded-full border border-white/15"></div>

            <div class="relative z-10 mx-auto max-w-3xl">

                <p class="text-xs font-bold uppercase tracking-[0.25em] text-[#F6EEEE]/90">
                    Come be part of the table
                </p>

                <h2 class="mt-6 font-editorial text-4xl leading-tight sm:text-6xl">
                    Something delicious starts with you.
                </h2>

                <p class="mx-auto mt-6 max-w-xl text-sm leading-7 text-white/85 sm:text-base">
                    Join RecipeHub, discover wonderful recipes and share
                    the dishes that bring people together.
                </p>

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="mt-9 inline-flex items-center gap-3 bg-[#FAF7F2] px-8 py-4 text-xs font-bold uppercase tracking-wider text-[#7B303C] hover:bg-white">
                        Go to My Kitchen
                        <span>→</span>
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="mt-9 inline-flex items-center gap-3 bg-[#FAF7F2] px-8 py-4 text-xs font-bold uppercase tracking-wider text-[#7B303C] hover:bg-white">
                        Become a member
                        <span>→</span>
                    </a>
                @endauth

            </div>

        </section>

    </div>

</x-app-layout>