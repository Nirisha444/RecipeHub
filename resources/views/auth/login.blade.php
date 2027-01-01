<x-guest-layout>

    <!-- Heading -->
    <div class="mb-9">

        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#8C7775] mb-3">
            Welcome to RecipeHub
        </p>

        <h2 class="text-3xl font-semibold text-[#3D3030]">
            Welcome back!
        </h2>

        <p class="text-sm text-gray-500 mt-3 leading-6">
            Sign in to continue discovering and sharing delicious recipes.
        </p>

    </div>

    <!-- Session Status -->
    <x-auth-session-status
        class="mb-5"
        :status="session('status')"
    />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>

            <x-input-label
                for="email"
                :value="__('Email Address')"
                class="text-sm font-medium text-[#3D3030]"
            />

            <x-text-input
                id="email"
                class="block mt-2 w-full h-12 rounded-xl border-[#E9DFC9] bg-[#FFFFFF] px-4 text-sm focus:border-[#7B303C] focus:ring-[#7B303C]"
                type="email"
                name="email"
                :value="old('email')"
                placeholder="Enter your email address"
                required
                autofocus
                autocomplete="username"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />

        </div>

        <!-- Password -->
        <div class="mt-6">

            <x-input-label
                for="password"
                :value="__('Password')"
                class="text-sm font-medium text-[#3D3030]"
            />

            <x-text-input
                id="password"
                class="block mt-2 w-full h-12 rounded-xl border-[#E9DFC9] bg-[#FFFFFF] px-4 text-sm focus:border-[#7B303C] focus:ring-[#7B303C]"
                type="password"
                name="password"
                placeholder="Enter your password"
                required
                autocomplete="current-password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />

        </div>

        <!-- Remember Me and Forgot Password -->
        <div class="flex flex-wrap items-center justify-between gap-3 mt-6">

            <label for="remember_me" class="inline-flex items-center cursor-pointer">

                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-gray-300 text-[#7B303C] shadow-sm focus:ring-[#7B303C]"
                >

                <span class="ms-2 text-sm text-gray-600">
                    Remember me
                </span>

            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-sm font-medium text-[#7B303C] hover:text-[#3D3030] hover:underline"
                >
                    Forgot password?
                </a>
            @endif

        </div>

        <!-- Login Button -->
        <div class="mt-8">

            <button
                type="submit"
                class="w-full flex items-center justify-center rounded-xl bg-[#7B303C] px-5 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-[#5E232D] focus:outline-none focus:ring-2 focus:ring-[#7B303C] focus:ring-offset-2 transition duration-200"
            >
                Log in
            </button>

        </div>

    </form>

    <!-- Sign Up Link -->
    <div class="mt-9 pt-6 border-t border-[#EEEEEA]">

        <p class="text-center text-sm text-gray-500">
            Don't have an account?

            <a
                href="{{ route('register') }}"
                class="font-semibold text-[#7B303C] hover:text-[#3D3030] hover:underline"
            >
                Sign up
            </a>
        </p>

    </div>

</x-guest-layout>
