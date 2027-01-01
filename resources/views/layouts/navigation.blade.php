<nav class="sticky top-0 z-50 border-b border-[#E8DDE0] bg-[#F6EEEE] shadow-lg shadow-[#3D3030]/5">

    <div class="mx-auto flex min-h-[84px] max-w-7xl items-center justify-between gap-6 px-5 sm:px-8">

        {{-- BRAND --}}
        <a href="{{ route('home') }}" class="group shrink-0">

            <span class="font-editorial text-3xl font-semibold tracking-tight text-[#3D3030]">
                RecipeHub<span class="text-[#7B303C]">.</span>
            </span>

            <span class="mt-0.5 block text-[9px] font-bold uppercase tracking-[0.28em] text-[#8C7775]">
                The art of sharing food
            </span>

        </a>

        {{-- DESKTOP LINKS --}}
        <div class="hidden items-center gap-9 md:flex">

            <a href="{{ route('home') }}"
               class="text-sm font-medium text-[#3D3030]/75 hover:text-[#7B303C]">
                Home
            </a>

            <a href="{{ route('recipes.index') }}"
               class="text-sm font-medium text-[#3D3030]/75 hover:text-[#7B303C]">
                Discover
            </a>

            @auth
                <a href="{{ route('dashboard') }}"
                   class="text-sm font-medium text-[#3D3030]/75 hover:text-[#7B303C]">
                    My Kitchen
                </a>
            @endauth

        </div>

        {{-- DESKTOP ACCOUNT ACTIONS --}}
        <div class="hidden items-center gap-5 md:flex">

            @guest

                <a href="{{ route('login') }}"
                   class="text-sm font-semibold text-[#3D3030]/80 hover:text-[#7B303C]">
                    Log in
                </a>

                <a href="{{ route('register') }}"
                   class="bg-[#7B303C] px-5 py-3 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#5E232D]">
                    Join the club
                </a>

            @else

                <span class="max-w-[150px] truncate text-sm text-[#8C7775]">
                    Hello, {{ auth()->user()->name }}
                </span>

                <a href="{{ route('profile.edit') }}"
                   class="text-sm font-medium text-[#3D3030]/80 hover:text-[#7B303C]">
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="border border-[#E8DDE0] px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-[#3D3030] hover:border-[#7B303C] hover:bg-white hover:text-[#3D3030]">
                        Log out
                    </button>
                </form>

            @endguest

        </div>

        {{-- MOBILE MENU --}}
        <div class="md:hidden">

            <details class="relative">

                <summary class="cursor-pointer list-none border border-[#E8DDE0] px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-[#3D3030]">
                    Menu
                </summary>

                <div class="absolute right-0 top-14 z-50 w-64 border border-[#E8DDE0] bg-white p-5 shadow-2xl">

                    <div class="flex flex-col gap-5">

                        <a href="{{ route('home') }}"
                           class="text-sm font-semibold text-[#3D3030]">
                            Home
                        </a>

                        <a href="{{ route('recipes.index') }}"
                           class="text-sm font-semibold text-[#3D3030]">
                            Discover recipes
                        </a>

                        @auth

                            <a href="{{ route('dashboard') }}"
                               class="text-sm font-semibold text-[#3D3030]">
                                My Kitchen
                            </a>

                            <a href="{{ route('profile.edit') }}"
                               class="text-sm font-semibold text-[#3D3030]">
                                Profile
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit"
                                        class="text-sm font-semibold text-[#7B303C]">
                                    Log out
                                </button>
                            </form>

                        @else

                            <a href="{{ route('login') }}"
                               class="text-sm font-semibold text-[#3D3030]">
                                Log in
                            </a>

                            <a href="{{ route('register') }}"
                               class="text-sm font-semibold text-[#7B303C]">
                                Create an account
                            </a>

                        @endauth

                    </div>

                </div>

            </details>

        </div>

    </div>

</nav>
