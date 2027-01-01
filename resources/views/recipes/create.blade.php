<x-app-layout>

    <div class="min-h-screen bg-[#FAF7F2] py-12">

        <div class="max-w-5xl mx-auto px-5 sm:px-8">

            <!-- Back Link -->
            <a href="{{ route('recipes.index') }}"
               class="text-sm text-[#7B303C] hover:underline">
                ← Back to recipes
            </a>

            <!-- Page Introduction -->
            <div class="mt-8 mb-10">
                <p class="text-xs uppercase tracking-[0.22em] font-semibold text-[#8C7775] mb-3">
                    FROM YOUR KITCHEN TO OUR COMMUNITY
                </p>

                <h1 class="text-4xl md:text-5xl font-semibold tracking-tight text-[#3D3030]">
                    Share something <span class="italic font-normal">delicious.</span>
                </h1>

                <p class="mt-4 text-gray-600 leading-7 max-w-xl">
                    Have a recipe you love? Share the ingredients, steps and little details
                    that make it special.
                </p>
            </div>

            <!-- Recipe Form -->
            <form method="POST"
                  action="{{ route('recipes.store') }}"
                  enctype="multipart/form-data">

                @csrf

                <div class="bg-white border border-[#E9DFC9] p-6 sm:p-9">

                    <!-- Basic Information -->
                    <section class="mb-10">
                        <h2 class="text-xl font-semibold text-[#3D3030]">
                            The basics
                        </h2>

                        <p class="text-sm text-gray-500 mt-1 mb-6">
                            Give your recipe a name and tell us a little about it.
                        </p>

                        <div class="space-y-5">

                            <div>
                                <label for="title" class="block text-sm font-medium text-[#3D3030] mb-2">
                                    Recipe title *
                                </label>

                                <input type="text" id="title" name="title"
                                       value="{{ old('title') }}"
                                       placeholder="e.g. Homemade vegetable fried rice"
                                       required
                                       class="w-full rounded-lg border-[#E9DFC9] bg-[#FFFFFF] focus:border-[#7B303C] focus:ring-[#7B303C]">

                                @error('title')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-[#3D3030] mb-2">
                                    Short description
                                </label>

                                <textarea id="description" name="description" rows="3"
                                          placeholder="What makes this recipe special?"
                                          class="w-full rounded-lg border-[#E9DFC9] bg-[#FFFFFF] focus:border-[#7B303C] focus:ring-[#7B303C]">{{ old('description') }}</textarea>

                                @error('description')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="category_id" class="block text-sm font-medium text-[#3D3030] mb-2">
                                    Category *
                                </label>

                                <select id="category_id" name="category_id" required
                                        class="w-full rounded-lg border-[#E9DFC9] bg-[#FFFFFF] focus:border-[#7B303C] focus:ring-[#7B303C]">

                                    <option value="">Choose a category</option>

                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('category_id')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </section>

                    <div class="border-t border-[#E9DFC9] my-9"></div>

                    <!-- Recipe Image -->
                    <section class="mb-10">
                        <h2 class="text-xl font-semibold text-[#3D3030]">
                            Show us your creation
                        </h2>

                        <p class="text-sm text-gray-500 mt-1 mb-5">
                            Add a photograph of your finished dish.
                        </p>

                        <div class="max-w-xl">
                            <label for="image" class="block text-sm font-medium text-[#3D3030] mb-2">
                                Recipe photograph
                            </label>

                            <input type="file" id="image" name="image"
                                   accept="image/jpeg,image/png,image/jpg,image/webp"
                                   class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#F6EEEE] file:px-4 file:py-3 file:text-sm file:font-semibold file:text-[#7B303C] hover:file:bg-[#F6EEEE]">

                            <p class="text-xs text-gray-500 mt-2">
                                JPEG, PNG or WebP. Maximum size: 2 MB.
                            </p>

                            @error('image')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </section>

                    <div class="border-t border-[#E9DFC9] my-9"></div>

                    <!-- Ingredients -->
                    <section class="mb-10">
                        <h2 class="text-xl font-semibold text-[#3D3030]">
                            What goes into it?
                        </h2>

                        <p class="text-sm text-gray-500 mt-1 mb-5">
                            List your ingredients, one per line.
                        </p>

                        <textarea id="ingredients" name="ingredients" rows="7"
                                  placeholder="2 cups rice&#10;1 carrot, chopped&#10;1 onion, diced&#10;2 tablespoons cooking oil"
                                  required
                                  class="w-full rounded-lg border-[#E9DFC9] bg-[#FFFFFF] focus:border-[#7B303C] focus:ring-[#7B303C]">{{ old('ingredients') }}</textarea>

                        @error('ingredients')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </section>

                    <div class="border-t border-[#E9DFC9] my-9"></div>

                    <!-- Instructions -->
                    <section class="mb-10">
                        <h2 class="text-xl font-semibold text-[#3D3030]">
                            How to make it
                        </h2>

                        <p class="text-sm text-gray-500 mt-1 mb-5">
                            Explain the cooking process step by step.
                        </p>

                        <textarea id="instructions" name="instructions" rows="8"
                                  placeholder="1. Prepare all your ingredients.&#10;2. Heat the oil in a pan.&#10;3. Add the vegetables and cook until tender."
                                  required
                                  class="w-full rounded-lg border-[#E9DFC9] bg-[#FFFFFF] focus:border-[#7B303C] focus:ring-[#7B303C]">{{ old('instructions') }}</textarea>

                        @error('instructions')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </section>

                    <div class="border-t border-[#E9DFC9] my-9"></div>

                    <!-- Cooking Details -->
                    <section>
                        <h2 class="text-xl font-semibold text-[#3D3030]">
                            A few cooking details
                        </h2>

                        <p class="text-sm text-gray-500 mt-1 mb-6">
                            Help others plan their cooking time.
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                            <div>
                                <label for="prep_time" class="block text-sm font-medium text-[#3D3030] mb-2">
                                    Prep time (minutes)
                                </label>

                                <input type="number" id="prep_time" name="prep_time"
                                       min="0" value="{{ old('prep_time') }}"
                                       placeholder="15"
                                       class="w-full rounded-lg border-[#E9DFC9] bg-[#FFFFFF] focus:border-[#7B303C] focus:ring-[#7B303C]">

                                @error('prep_time')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="cook_time" class="block text-sm font-medium text-[#3D3030] mb-2">
                                    Cook time (minutes)
                                </label>

                                <input type="number" id="cook_time" name="cook_time"
                                       min="0" value="{{ old('cook_time') }}"
                                       placeholder="25"
                                       class="w-full rounded-lg border-[#E9DFC9] bg-[#FFFFFF] focus:border-[#7B303C] focus:ring-[#7B303C]">

                                @error('cook_time')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="servings" class="block text-sm font-medium text-[#3D3030] mb-2">
                                    Servings *
                                </label>

                                <input type="number" id="servings" name="servings"
                                       min="1" value="{{ old('servings', 1) }}"
                                       required
                                       class="w-full rounded-lg border-[#E9DFC9] bg-[#FFFFFF] focus:border-[#7B303C] focus:ring-[#7B303C]">

                                @error('servings')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </section>

                </div>

                <!-- Form Actions -->
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 mt-7">

                    <a href="{{ route('recipes.index') }}"
                       class="px-7 py-3 text-center text-sm font-semibold text-gray-600 hover:text-[#3D3030]">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-8 py-3 bg-[#7B303C] text-white text-sm font-semibold hover:bg-[#5E232D] transition">
                        Publish recipe →
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>