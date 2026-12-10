<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Daily Time Record Monitoring System — {{ __('Register') }}</title>
        <link rel="icon" href="data:," />

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#F7F9F7] text-[#1E6031] min-h-screen">
        <div class="min-h-screen flex flex-col lg:flex-row">
            <!-- Left 50% Flat Brand Panel -->
            <aside class="lg:w-1/2 bg-green-cobra text-white flex flex-col items-center justify-center px-8 py-14 sm:px-12 lg:px-16 text-center relative">
                <!-- Subtle Top Flat CLSU Green & Yellow Accent Bar -->
                <div class="absolute top-0 left-0 right-0 flex h-1.5" aria-hidden="true">
                    <div class="flex-1 bg-clsu-green"></div>
                    <div class="w-28 bg-clsu-yellow"></div>
                </div>

                <div class="max-w-md w-full flex flex-col items-center">
                    <!-- Circular White Logo Badge -->
                    <a
                        href="/"
                        class="w-28 h-28 sm:w-32 sm:h-32 rounded-full bg-white flex items-center justify-center p-2.5 transition-transform duration-150 hover:scale-105"
                    >
                        <div class="w-full h-full rounded-full overflow-hidden flex items-center justify-center">
                            <img
                                src="{{ Vite::asset('resources/images/Logo_Green.png') }}"
                                alt="CLSU Green Logo"
                                class="w-full h-full object-contain"
                                style="transform: scale(1.48) translateY(10%);"
                            />
                        </div>
                    </a>

                    <p class="mt-6 text-sm sm:text-base font-medium tracking-wide text-[#E3EFE6]">
                        Central Luzon State University
                    </p>

                    <h1 class="mt-2 text-2xl sm:text-3xl lg:text-[2.15rem] font-bold tracking-tight text-white leading-snug">
                        Daily Time Record<br />Monitoring System
                    </h1>

                    <!-- Minimal Flat Accent Rule -->
                    <div class="mt-5 flex items-center justify-center gap-2" aria-hidden="true">
                        <span class="w-12 h-1 bg-clsu-yellow"></span>
                        <span class="w-5 h-1 bg-clsu-green"></span>
                    </div>
                </div>
            </aside>

            <!-- Right 50% Flat Registration Panel -->
            <main class="lg:w-1/2 flex flex-col items-center justify-center px-6 py-12 sm:px-12 lg:px-16 bg-[#F7F9F7]">
                <div class="w-full max-w-sm">
                    <!-- Header -->
                    <div class="mb-7">
                        <h2 class="text-2xl sm:text-[1.75rem] font-bold text-green-cobra tracking-tight">
                            {{ __('Create account') }}
                        </h2>
                        <p class="mt-1.5 text-sm text-gray-600">
                            {{ __('Register to access your Daily Time Record.') }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf

                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-xs font-bold text-green-cobra mb-1.5">
                                {{ __('Name') }}
                            </label>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autocomplete="name"
                                placeholder="Juan Dela Cruz"
                                class="block w-full px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                            />
                            @if ($errors->has('name'))
                                <ul class="mt-1.5 text-xs font-medium text-red-600 space-y-1">
                                    @foreach ($errors->get('name') as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        
                        <!-- Email Address -->
                        <div>
                            <label for="email" class="block text-xs font-bold text-green-cobra mb-1.5">
                                {{ __('Email') }}
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                placeholder="name@clsu.edu.ph"
                                class="block w-full px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                            />
                            @if ($errors->has('email'))
                                <ul class="mt-1.5 text-xs font-medium text-red-600 space-y-1">
                                    @foreach ($errors->get('email') as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>


                        <!-- CLSU ID -->
                        <div>
                            <label for="clsu_id" class="block text-xs font-bold text-green-cobra mb-1.5">
                                {{ __('CLSU ID') }}
                            </label>
                            <input
                                id="clsu_id"
                                type="text"
                                name="clsu_id"
                                value="{{ old('clsu_id') }}"
                                required
                                autofocus
                                autocomplete="off"
                                placeholder="20-2000"
                                class="block w-full px-3.5 py-2.5 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                            />
                            @if ($errors->has('clsu_id'))
                                <ul class="mt-1.5 text-xs font-medium text-red-600 space-y-1">
                                    @foreach ($errors->get('clsu_id') as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <!-- Password -->
                        <div x-data="{ showPassword: false }">
                            <label for="password" class="block text-xs font-bold text-green-cobra mb-1.5">
                                {{ __('Password') }}
                            </label>

                            <div class="relative">
                                <input
                                    id="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    name="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="••••••••••••"
                                    class="block w-full px-3.5 py-2.5 pr-10 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                                />
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    :aria-label="showPassword ? 'Hide password' : 'Show password'"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-clsu-green focus:outline-none"
                                >
                                    <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>

                            @if ($errors->has('password'))
                                <ul class="mt-1.5 text-xs font-medium text-red-600 space-y-1">
                                    @foreach ($errors->get('password') as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <!-- Confirm Password -->
                        <div x-data="{ showConfirmPassword: false }">
                            <label for="password_confirmation" class="block text-xs font-bold text-green-cobra mb-1.5">
                                {{ __('Confirm Password') }}
                            </label>

                            <div class="relative">
                                <input
                                    id="password_confirmation"
                                    :type="showConfirmPassword ? 'text' : 'password'"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="••••••••••••"
                                    class="block w-full px-3.5 py-2.5 pr-10 bg-[#EAF0EC] border border-[#D4DFD7] rounded-md text-sm text-green-cobra placeholder-gray-400 focus:bg-white focus:border-clsu-green focus:ring-0 transition-colors duration-150"
                                />
                                <button
                                    type="button"
                                    @click="showConfirmPassword = !showConfirmPassword"
                                    :aria-label="showConfirmPassword ? 'Hide password' : 'Show password'"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-clsu-green focus:outline-none"
                                >
                                    <svg x-show="!showConfirmPassword" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="showConfirmPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>

                            @if ($errors->has('password_confirmation'))
                                <ul class="mt-1.5 text-xs font-medium text-red-600 space-y-1">
                                    @foreach ($errors->get('password_confirmation') as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button
                                type="submit"
                                class="w-full flex items-center justify-center gap-1.5 px-4 py-2.5 bg-green-cobra hover:bg-clsu-green active:bg-[#164A25] text-white font-semibold text-sm rounded-md border-b-2 border-clsu-yellow focus:outline-none focus:ring-2 focus:ring-clsu-yellow focus:ring-offset-2 transition-colors duration-150"
                            >
                                <span>{{ __('Register') }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </form>

                    <!-- Already Registered / Sign In Link -->
                    <div class="mt-7">
                        <p class="text-xs font-bold text-green-cobra mb-2.5">
                            {{ __('Already registered?') }}
                        </p>
                        <a
                            href="{{ route('login') }}"
                            class="flex items-center gap-3.5 p-3.5 bg-white border border-[#DCE5DE] hover:border-clsu-green rounded-md transition-colors duration-150 group"
                        >
                            <div class="w-9 h-9 rounded-md bg-[#EBF5EE] text-clsu-green flex items-center justify-center shrink-0 group-hover:bg-clsu-green group-hover:text-white transition-colors duration-150">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-green-cobra group-hover:text-clsu-green">
                                    {{ __('Sign in') }}
                                </p>
                                <p class="text-xs text-gray-500 truncate">
                                    {{ __('Access your existing account') }}
                                </p>
                            </div>
                        </a>
                    </div>

                    <!-- Footer -->
                    <div class="mt-8 pt-4 flex items-center justify-between text-[11px] text-gray-500">
                        <span>&copy; {{ date('Y') }} CLSU. All rights reserved.</span>
                        <span class="font-medium text-green-cobra">Science City of Muñoz</span>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
