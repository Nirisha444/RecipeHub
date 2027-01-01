<x-app-layout>

    <div class="min-h-screen bg-[#FAF7F2] py-12">

        <div class="max-w-5xl mx-auto px-5 sm:px-8">

            <!-- Back Link -->
            <a href="{{ route('recipes.show', $recipe->id) }}"
               class="text-sm text-[#7B303C] hover:underline">
                ← Back to recipe
            </a>

            <!-- Page Introduction -->
            <div class="mt-8 mb-10">
                <p class="text-xs uppercase tracking-[0.22em] font-semibold text-[#8C7775] mb-3">
                    KEEP YOUR RECIPE UP TO DATE
                </p>

                <h1 class="text-4xl md:text-5xl font-semibold tracking-tight text-[#3D3030]">
                    Edit your <span class="italic font-normal">recipe.</span>
                </h1>

                <p class="mt-4 text-gray-600 leading-7 max-w-xl">
                    Making a few changes? Update your recipe details and keep
                    sharing your cooking inspiration with our community.
                </p>
            </div>

            <!-- Edit Form -->
            <form method="POST"
                  action="{{ route('recipes.update', $recipe->id) }}"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="bg-white border border-[#E9DFC9] p-6 sm:p-9">

                    <!-- Basic Information -->
                    <section class="mb-10">

                        <h2 class="text-xl font-semibold text-[#3D3030]">
                            The basics
                        </h2>

                        <p class="text-sm text-gray-500 mt-1 mb-6">
                            Update your recipe name and description.
                        </p>

                        <div class="space-y-5">

                            <div>
                                <label for="title" class="block text-sm font-medium text-[#3D3030] mb-2">
                                    Recipe title *
                                </label>

                                <input type="text" id="title" name="title"
                                       value="{{ old('title', $recipe->title) }}"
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
                                          class="w-full rounded-lg border-[#E9DFC9] bg-[#FFFFFF] focus:border-[#7B303C] focus:ring-[#7B303C]">{{ old('description', $recipe->description) }}</textarea>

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

                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $recipe->category_id) == $category->id ? 'selected' : '' }}>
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
                            Recipe photograph
                        </h2>

                        <p class="text-sm text-gray-500 mt-1 mb-5">
                            Keep your current image or upload a new one.
                        </p>

                        @if($recipe->image_path)
                            <div class="mb-5">
                                <img src="{{ asset('storage/' . $recipe->image_path) }}"
                                     alt="{{ $recipe->title }}"
                                     class="w-full max-w-sm h-56 object-cover">
                                <p class="text-xs text-gray-500 mt-2">Current recipe image</p>
                            </div>
                        @else
                            <div class="mb-5">
                                <img src="{{ asset('images/recipes/pizza.jpg') }}"
                                     alt="Sample recipe photograph"
                                     class="w-full max-w-sm h-56 object-cover">
                                <p class="text-xs text-gray-500 mt-2">
                                    Sample image — no uploaded image yet.
                                </p>
                            </div>
                        @endif

                        <label for="image" class="block text-sm font-medium text-[#3D3030] mb-2">
                            Choose a new photograph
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

                    </section>

                    <div class="border-t border-[#E9DFC9] my-9"></div>

                    <!-- Ingredients -->
                    <section class="mb-10">

                        <h2 class="text-xl font-semibold text-[#3D3030]">
                            Ingredients
                        </h2>

                        <p class="text-sm text-gray-500 mt-1 mb-5">
                            Update the ingredients, one per line.
                        </p>

                        <textarea id="ingredients" name="ingredients" rows="7"
                                  required
                                  class="w-full rounded-lg border-[#E9DFC9] bg-[#FFFFFF] focus:border-[#7B303C] focus:ring-[#7B303C]">{{ old('ingredients', $recipe->ingredients) }}</textarea>

                        @error('ingredients')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror

                    </section>

                    <div class="border-t border-[#E9DFC9] my-9"></div>

                    <!-- Instructions -->
                    <section class="mb-10">

                        <h2 class="text-xl font-semibold text-[#3D3030]">
                            Cooking instructions
                        </h2>

                        <p class="text-sm text-gray-500 mt-1 mb-5">
                            Update the steps for preparing your dish.
                        </p>

                        <textarea id="instructions" name="instructions" rows="8"
                                  required
                                  class="w-full rounded-lg border-[#E9DFC9] bg-[#FFFFFF] focus:border-[#7B303C] focus:ring-[#7B303C]">{{ old('instructions', $recipe->instructions) }}</textarea>

                        @error('instructions')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror

                    </section>

                    <div class="border-t border-[#E9DFC9] my-9"></div>

                    <!-- Cooking Details -->
                    <section>

                        <h2 class="text-xl font-semibold text-[#3D3030]">
                            Cooking details
                        </h2>

                        <p class="text-sm text-gray-500 mt-1 mb-6">
                            Update the time and serving information.
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                            <div>
                                <label for="prep_time" class="block text-sm font-medium text-[#3D3030] mb-2">
                                    Prep time (minutes)
                                </label>

                                <input type="number" id="prep_time" name="prep_time"
                                       min="0"
                                       value="{{ old('prep_time', $recipe->prep_time) }}"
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
                                       min="0"
                                       value="{{ old('cook_time', $recipe->cook_time) }}"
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
                                       min="1"
                                       value="{{ old('servings', $recipe->servings) }}"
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

                    <a href="{{ route('recipes.show', $recipe->id) }}"
                       class="px-7 py-3 text-center text-sm font-semibold text-gray-600 hover:text-[#3D3030]">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-8 py-3 bg-[#7B303C] text-white text-sm font-semibold hover:bg-[#5E232D] transition">
                        Save changes →
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>