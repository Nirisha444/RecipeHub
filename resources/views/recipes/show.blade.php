<x-app-layout>

    <div class="min-h-screen bg-[#FAF7F2] py-12">

        <div class="max-w-6xl mx-auto px-5 sm:px-8">

            <!-- Back Navigation -->
            <a href="{{ route('recipes.index') }}"
               class="text-sm text-[#7B303C] hover:underline">
                ← Back to recipes
            </a>

            <!-- Recipe Header -->
            <section class="mt-8 mb-10 max-w-3xl">

                <p class="text-xs uppercase tracking-[0.22em] font-semibold text-[#8C7775]">
                    {{ $recipe->category->name }}
                </p>

                <h1 class="text-4xl md:text-5xl font-semibold tracking-tight text-[#3D3030] mt-4">
                    {{ $recipe->title }}
                </h1>

                <p class="text-gray-600 leading-7 mt-5">
                    {{ $recipe->description ?? 'A delicious recipe shared with our community.' }}
                </p>

                <p class="text-sm text-gray-500 mt-5">
                    Shared by <span class="font-semibold text-[#7B303C]">{{ $recipe->user->name }}</span>
                </p>

            </section>

            <!-- Recipe Image -->
            <div class="w-full max-h-[520px] aspect-[16/9] overflow-hidden bg-[#F6EEEE] mb-12">

                @if($recipe->image_path)

                    <img
                        src="{{ asset('storage/' . $recipe->image_path) }}"
                        alt="{{ $recipe->title }}"
                        class="w-full h-full object-cover"
                    >

                @else

                    <img
                        src="{{ asset('images/recipes/pizza.jpg') }}"
                        alt="Recipe photography placeholder"
                        class="w-full h-full object-cover"
                    >

                @endif

            </div>

            <!-- Recipe Information -->
            <section class="grid grid-cols-2 md:grid-cols-4 border-y border-[#E9DFC9] py-6 mb-12 gap-6">

                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500">Preparation</p>
                    <p class="text-lg font-semibold text-[#3D3030] mt-2">
                        {{ $recipe->prep_time ?? '—' }} min
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500">Cooking</p>
                    <p class="text-lg font-semibold text-[#3D3030] mt-2">
                        {{ $recipe->cook_time ?? '—' }} min
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500">Servings</p>
                    <p class="text-lg font-semibold text-[#3D3030] mt-2">
                        {{ $recipe->servings }}
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500">Total time</p>
                    <p class="text-lg font-semibold text-[#3D3030] mt-2">
                        {{ ($recipe->prep_time ?? 0) + ($recipe->cook_time ?? 0) }} min
                    </p>
                </div>

            </section>

            <!-- Ingredients and Instructions -->
            <section class="grid grid-cols-1 md:grid-cols-[0.8fr_1.2fr] gap-12">

                <!-- Ingredients -->
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-[#8C7775] font-semibold mb-3">
                        WHAT YOU NEED
                    </p>

                    <h2 class="text-2xl font-semibold text-[#3D3030] mb-6">
                        Ingredients
                    </h2>

                    <div class="text-gray-600 leading-8 whitespace-pre-line">
                        {{ $recipe->ingredients }}
                    </div>
                </div>

                <!-- Instructions -->
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-[#8C7775] font-semibold mb-3">
                        LET'S GET COOKING
                    </p>

                    <h2 class="text-2xl font-semibold text-[#3D3030] mb-6">
                        Instructions
                    </h2>

                    <div class="text-gray-600 leading-8 whitespace-pre-line">
                        {{ $recipe->instructions }}
                    </div>
                </div>

            </section>

            <!-- Owner and Admin Actions -->
            @auth
                @if(auth()->id() === $recipe->user_id || auth()->user()->role === 'admin')

                    <section class="mt-14 pt-8 border-t border-[#E9DFC9] flex flex-wrap items-center gap-4">

                        <a href="{{ route('recipes.edit', $recipe->id) }}"
                           class="px-6 py-3 bg-[#7B303C] text-white text-sm font-semibold hover:bg-[#5E232D] transition">
                            Edit recipe
                        </a>

                        <form method="POST"
                              action="{{ route('recipes.destroy', $recipe->id) }}"
                              onsubmit="return confirm('Are you sure you want to delete this recipe?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="px-6 py-3 border border-red-200 text-red-600 text-sm font-semibold hover:bg-red-50 transition">
                                Delete recipe
                            </button>

                        </form>

                    </section>

                @endif
            @endauth

        </div>

    </div>

</x-app-layout>