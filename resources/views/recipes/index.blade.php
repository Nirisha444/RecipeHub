<x-app-layout>

    <div class="min-h-screen bg-[#FAF7F2] text-[#3D3030]">

        <!-- HERO SECTION -->
        <section class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 pt-12 pb-20">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

                <!-- Hero Content -->
                <div class="py-5">

                    <div class="inline-flex items-center gap-2 bg-[#F6EEEE] px-4 py-2 rounded-full mb-7">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#7B303C]"></span>

                        <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#8C7775]">
                            A LITTLE TASTE OF SOMETHING SPECIAL
                        </span>
                    </div>

                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold tracking-tight leading-[1.08] text-[#3D3030]">
                        Good food.
                        <span class="block text-[#7B303C] italic font-medium">
                            Great stories.
                        </span>
                    </h1>

                    <p class="mt-7 text-lg text-[#8C7775] leading-8 max-w-lg">
                        Discover something delicious, explore new flavours
                        and share the recipes that bring people together.
                    </p>

                    <div class="flex flex-wrap gap-4 mt-9">

                        <a href="#recipe-collection"
                           class="inline-flex items-center gap-3 bg-[#7B303C] text-white px-7 py-4 rounded-full text-sm font-bold hover:bg-[#5E232D] transition shadow-md shadow-[#7B303C]/20">

                            Explore recipes
                            <span>↓</span>

                        </a>

                        @auth
                            <a href="{{ route('recipes.create') }}"
                               class="inline-flex items-center gap-3 border-2 border-[#3D3030] text-[#3D3030] px-7 py-4 rounded-full text-sm font-bold hover:bg-[#3D3030] hover:text-white transition">

                                + Share a recipe

                            </a>
                        @else
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center gap-3 border-2 border-[#3D3030] text-[#3D3030] px-7 py-4 rounded-full text-sm font-bold hover:bg-[#3D3030] hover:text-white transition">

                                Join our community

                            </a>
                        @endauth

                    </div>

                    <!-- Highlights -->
                    <div class="grid grid-cols-3 gap-4 mt-14 pt-8 border-t border-[#E9DFC9]">

                        <div>
                            <p class="text-xl md:text-2xl font-bold text-[#3D3030]">
                                Discover
                            </p>
                            <p class="text-xs md:text-sm text-[#8C7775] mt-2">
                                New flavours
                            </p>
                        </div>

                        <div class="border-l border-[#E9DFC9] pl-4 md:pl-7">
                            <p class="text-xl md:text-2xl font-bold text-[#3D3030]">
                                Create
                            </p>
                            <p class="text-xs md:text-sm text-[#8C7775] mt-2">
                                Your recipes
                            </p>
                        </div>

                        <div class="border-l border-[#E9DFC9] pl-4 md:pl-7">
                            <p class="text-xl md:text-2xl font-bold text-[#3D3030]">
                                Share
                            </p>
                            <p class="text-xs md:text-sm text-[#8C7775] mt-2">
                                With others
                            </p>
                        </div>

                    </div>

                </div>


                <!-- Hero Photography -->
                <div class="relative lg:mt-5">

                    <div class="relative overflow-hidden rounded-[2rem] h-[360px] md:h-[480px] shadow-xl shadow-[#3D3030]/10">

                        <img
                            src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=1200&auto=format&fit=crop&q=85"
                            alt="Freshly prepared pasta with herbs and tomatoes"
                            class="w-full h-full object-cover"
                        >

                        <div class="absolute inset-0 bg-gradient-to-t from-[#3D3030]/30 via-transparent to-transparent"></div>

                    </div>

                    <!-- Floating Caption -->
                    <div class="absolute -bottom-7 left-4 right-4 sm:left-8 sm:right-8 bg-[#FFFFFF] rounded-2xl shadow-xl p-5 flex items-center justify-between">

                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#7B303C]">
                                MADE FOR FOOD LOVERS
                            </p>

                            <p class="text-[#3D3030] font-bold mt-2">
                                A little joy in every bite.
                            </p>
                        </div>

                        <div class="w-12 h-12 rounded-full bg-[#C58D91] flex items-center justify-center text-2xl text-[#7B303C]">
                            ♡
                        </div>

                    </div>

                    <!-- Decorative Element -->
                    <div class="absolute -top-6 -right-5 w-20 h-20 rounded-full bg-[#C58D91] flex items-center justify-center shadow-lg rotate-12">
                        <span class="text-3xl text-[#3D3030]">✳</span>
                    </div>

                </div>

            </div>

        </section>


        <!-- SEARCH SECTION -->
        <section class="bg-[#F6EEEE] py-12">

            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">

                <div class="mb-7">

                    <p class="text-xs uppercase tracking-[0.2em] font-bold text-[#C58D91]">
                        YOUR NEXT KITCHEN ADVENTURE
                    </p>

                    <h2 class="text-2xl md:text-3xl font-bold text-[#3D3030] mt-3">
                        What are you craving today?
                    </h2>

                </div>

                <form method="GET"
                      action="{{ route('recipes.index') }}"
                      class="bg-[#FFFFFF] rounded-2xl p-3 grid grid-cols-1 md:grid-cols-[1fr_240px_auto] gap-3">

                    <!-- Search Input -->
                    <div class="flex items-center gap-3 px-3">

                        <svg class="w-5 h-5 text-[#7B303C] flex-shrink-0"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <circle cx="11" cy="11" r="7" stroke-width="2"></circle>
                            <path d="m16 16 4 4" stroke-width="2" stroke-linecap="round"></path>

                        </svg>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            value="{{ request('search') }}"
                            placeholder="Search for a recipe..."
                            class="w-full border-0 bg-transparent py-3 text-sm text-[#3D3030] placeholder:text-[#A99480] focus:ring-0"
                        >

                    </div>

                    <!-- Category Filter -->
                    <div>

                        <select
                            name="category_id"
                            id="category_id"
                            class="w-full rounded-xl border border-[#E9DFC9] bg-[#FAF7F2] px-4 py-3.5 text-sm text-[#3D3030] focus:border-[#7B303C] focus:ring-1 focus:ring-[#7B303C]"
                        >

                            <option value="">All categories</option>

                            @foreach($categories as $category)

                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>

                                    {{ $category->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- Search Button -->
                    <div class="flex gap-2">

                        <button type="submit"
                                class="w-full md:w-auto px-8 py-3.5 bg-[#7B303C] text-white rounded-xl text-sm font-bold hover:bg-[#5E232D] transition">

                            Find recipes →

                        </button>

                        @if(request()->hasAny(['search', 'category_id']))

                            <a href="{{ route('recipes.index') }}"
                               class="px-4 py-3.5 text-sm text-[#3D3030] hover:text-[#7B303C] flex items-center">

                                Clear

                            </a>

                        @endif

                    </div>

                </form>

            </div>

        </section>


        <!-- RECIPE COLLECTION -->
        <section id="recipe-collection"
                 class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 py-16 md:py-20">

            <!-- Section Heading -->
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5 mb-10">

                <div>

                    <p class="text-xs uppercase tracking-[0.2em] font-bold text-[#7B303C]">
                        STRAIGHT FROM OUR COMMUNITY
                    </p>

                    <h2 class="text-3xl md:text-4xl font-bold text-[#3D3030] mt-3">
                        A collection worth tasting.
                    </h2>

                    <p class="text-[#8C7775] mt-3">
                        Find inspiration for whatever you're cooking today.
                    </p>

                </div>

                <div class="bg-[#C58D91] rounded-full px-5 py-3 text-sm font-bold text-[#3D3030] w-fit">

                    {{ $recipes->count() }}
                    {{ Str::plural('recipe', $recipes->count()) }}

                </div>

            </div>


            @if($recipes->isEmpty())

                <!-- Empty State -->
                <div class="bg-[#FFFFFF] rounded-[2rem] border border-[#E9DFC9] px-6 py-20 text-center shadow-sm">

                    <div class="w-20 h-20 rounded-full bg-[#C58D91] flex items-center justify-center mx-auto text-4xl">
                        🍓
                    </div>

                    <h3 class="text-2xl md:text-3xl font-bold text-[#3D3030] mt-7">
                        Something delicious is missing.
                    </h3>

                    <p class="mt-3 text-[#8C7775] max-w-md mx-auto leading-7">
                        There are no recipes here just yet. Try another search or be the first to share your favourite dish!
                    </p>

                    @auth

                        <a href="{{ route('recipes.create') }}"
                           class="inline-flex items-center gap-2 mt-7 bg-[#7B303C] text-white px-7 py-4 rounded-full text-sm font-bold hover:bg-[#5E232D] transition">

                            Share the first recipe →

                        </a>

                    @endauth

                </div>

            @else

                <!-- Recipe Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">

                    @foreach($recipes as $recipe)

                        <article class="group">

                            <!-- Recipe Image -->
                            <a href="{{ route('recipes.show', $recipe->id) }}"
                               class="block relative overflow-hidden rounded-2xl aspect-[4/3] bg-[#C58D91] shadow-sm">

                                @if($recipe->image_path)

                                    <img
                                        src="{{ asset('storage/' . $recipe->image_path) }}"
                                        alt="{{ $recipe->title }}"
                                        class="w-full h-full object-cover transition duration-700 group-hover:scale-105"
                                        loading="lazy"
                                    >

                                @else

                                    <img
                                        src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=900&auto=format&fit=crop&q=85"
                                        alt="{{ $recipe->title }}"
                                        class="w-full h-full object-cover transition duration-700 group-hover:scale-105"
                                        loading="lazy"
                                    >

                                @endif

                                <!-- Category Label -->
                                <span class="absolute top-4 left-4 bg-[#FFFFFF] text-[#3D3030] text-xs font-bold px-4 py-2 rounded-full shadow-sm">

                                    {{ $recipe->category->name }}

                                </span>

                            </a>


                            <!-- Recipe Information -->
                            <div class="pt-5">

                                <div class="flex items-center justify-between gap-3 text-xs text-[#8C7775]">

                                    <span>
                                        By {{ $recipe->user->name }}
                                    </span>

                                    <span class="font-bold text-[#7B303C]">

                                        {{ $recipe->prep_time ?? '—' }} min prep

                                    </span>

                                </div>

                                <h3 class="text-xl md:text-2xl font-bold text-[#3D3030] mt-3 group-hover:text-[#7B303C] transition">

                                    <a href="{{ route('recipes.show', $recipe->id) }}">

                                        {{ $recipe->title }}

                                    </a>

                                </h3>

                                <p class="text-sm text-[#8C7775] leading-6 mt-3">

                                    {{ Str::limit($recipe->description ?? 'A delicious recipe shared with our community.', 100) }}

                                </p>

                                <div class="mt-5 pt-4 border-t border-[#E9DFC9]">

                                    <a href="{{ route('recipes.show', $recipe->id) }}"
                                       class="inline-flex items-center gap-2 text-sm font-bold text-[#7B303C] hover:text-[#7B303C] transition">

                                        Discover recipe

                                        <span class="transition group-hover:translate-x-1">
                                            →
                                        </span>

                                    </a>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @endif

        </section>


        <!-- COMMUNITY SECTION -->
        <section class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 pb-16">

            <div class="relative overflow-hidden bg-[#C58D91] rounded-[2rem] px-8 py-12 md:px-14 md:py-14">

                <!-- Decoration -->
                <div class="absolute -right-12 -top-20 w-72 h-72 rounded-full border-[40px] border-[#C58D91] opacity-60"></div>

                <div class="absolute right-40 -bottom-24 w-48 h-48 rounded-full bg-[#7B303C] opacity-10"></div>

                <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-8">

                    <div class="max-w-xl">

                        <p class="text-xs uppercase tracking-[0.2em] font-bold text-[#7B303C]">
                            THE RECIPEHUB COMMUNITY
                        </p>

                        <h2 class="text-3xl md:text-4xl font-bold text-[#3D3030] mt-4">
                            Every recipe has a story.
                        </h2>

                        <p class="text-[#70513D] mt-4 leading-7">
                            Have a favourite dish? Share your recipe, inspire other food lovers and help everyone discover something delicious.
                        </p>

                    </div>

                    @auth

                        <a href="{{ route('recipes.create') }}"
                           class="inline-flex items-center justify-center gap-3 bg-[#7B303C] text-white px-8 py-4 rounded-full text-sm font-bold hover:bg-[#5E232D] transition whitespace-nowrap shadow-lg">

                            Share your recipe
                            <span>→</span>

                        </a>

                    @else

                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center gap-3 bg-[#7B303C] text-white px-8 py-4 rounded-full text-sm font-bold hover:bg-[#5E232D] transition whitespace-nowrap shadow-lg">

                            Join our community
                            <span>→</span>

                        </a>

                    @endauth

                </div>

            </div>

        </section>

    </div>

</x-app-layout>
