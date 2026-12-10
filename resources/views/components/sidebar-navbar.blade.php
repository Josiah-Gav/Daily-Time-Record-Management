@props([
    'portalLabel' => 'PORTAL',
    'links' => [],
    'profileRoute' => 'profile.edit',
    'accountLabel' => 'ACCOUNT',
    'idLabel' => 'User ID',
    'idValue' => null,
])

@php
    $user = Auth::user();
    $userName = strtoupper($user?->name ?? 'Guest User');
    $userRole = ucfirst($user?->role ?? 'user');
    $userId = $idValue ?? $user?->id ?? '—';

    $icons = [
        'dashboard' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z" />',
        'attendance' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9 2 2 4-4" />',
        'dtr' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z" />',
        'progress' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M7 16V9m5 7V5m5 11v-4" />',
        'schedule' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z" />',
        'reports' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h4" />',
        'profile' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />',
        'users' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />',
        'ojt' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />',
        'staff' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" />',
        'biometrics' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7.864 4.243A7.5 7.5 0 0 1 19.5 10.5c0 2.92-.556 5.709-1.568 8.268M5.742 6.364A7.465 7.465 0 0 0 4.5 10.5a7.464 7.464 0 0 1-1.15 3.993m1.989 3.559A11.209 11.209 0 0 0 8.25 10.5a3.75 3.75 0 1 1 7.5 0c0 .527-.021 1.049-.064 1.565M12 10.5a14.94 14.94 0 0 1-3.6 9.75m6.633-4.596a18.666 18.666 0 0 1-2.485 5.33" />',
        'audit' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />',
        'settings' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />',
        'default' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />',
    ];
@endphp

<div x-data="{ mobileOpen: false }" class="contents">
    <!-- Mobile Top Bar -->
    <div class="lg:hidden sticky top-0 z-30 flex items-center justify-between bg-white border-b border-gray-200 px-4 py-3">
        <div class="flex items-center gap-2.5">
            <img
                src="{{ Vite::asset('resources/images/Logo_Green.png') }}"
                alt="CLSU Logo"
                class="w-8 h-8 object-contain"
            />
            <span class="text-lg font-bold tracking-wider text-green-cobra">DTRM</span>
        </div>

        <button
            type="button"
            @click="mobileOpen = !mobileOpen"
            class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 focus:outline-none"
            aria-label="Toggle navigation"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" style="display: none;" />
            </svg>
        </button>
    </div>

    <!-- Mobile Backdrop -->
    <div
        x-show="mobileOpen"
        @click="mobileOpen = false"
        class="fixed inset-0 z-30 bg-black/30 lg:hidden"
        style="display: none;"
    ></div>

    <!-- Sidebar -->
    <aside
        :class="mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed lg:sticky top-0 left-0 z-40 h-screen w-64 shrink-0 bg-white border-r border-gray-200 flex flex-col transition-transform duration-200 ease-in-out overflow-y-auto"
    >
        <!-- Top CLSU Green & Yellow Accent Bar -->
        <div class="flex h-1.5 w-full shrink-0" aria-hidden="true">
            <div class="flex-1 bg-clsu-green"></div>
            <div class="w-20 bg-clsu-yellow"></div>
        </div>

        <!-- Brand Header -->
        <div class="px-5 pt-5 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-full bg-white border border-gray-200 flex items-center justify-center p-1 shrink-0">
                    <img
                        src="{{ Vite::asset('resources/images/Logo_Green.png') }}"
                        alt="CLSU Logo"
                        class="w-full h-full object-contain"
                    />
                </div>
                <span class="text-2xl font-extrabold tracking-widest text-green-cobra">
                    DTRM
                </span>
            </div>

            <!-- Subtle Gold Accent Divider -->
            <div class="mt-4 h-0.5 w-full bg-gradient-to-r from-[#E0A70D] via-[#FFD700]/60 to-transparent"></div>
        </div>

        <!-- User Info Card -->
        <div class="px-4 pb-5">
            <div class="relative rounded-xl bg-[#EEF6F0] border border-[#D4E6D9] px-4 py-3.5 overflow-hidden">
                <span class="absolute left-0 top-3 bottom-3 w-1 rounded-r bg-[#E0A70D]" aria-hidden="true"></span>

                <p class="text-xs font-bold tracking-wide text-gray-900 truncate">
                    {{ $userName }}
                </p>
                <p class="text-xs text-gray-500 mt-0.5">
                    {{ $userRole }} account
                </p>

                <div class="mt-3 pt-2.5 border-t border-[#D4E6D9] flex items-center justify-between text-[11px]">
                    <span class="uppercase tracking-wider font-medium text-gray-500">{{ $idLabel }}</span>
                    <span class="font-semibold text-green-cobra">{{ $userId }}</span>
                </div>
            </div>
        </div>

        <!-- Main Navigation -->
        <nav class="flex-1 px-3 space-y-6 pb-6">
            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-widest text-gray-400">
                    {{ $portalLabel }}
                </p>

                <ul class="space-y-1">
                    @foreach ($links as $link)
                        @php
                            $isActive = isset($link['route']) && request()->routeIs($link['route']);
                            $iconKey = $link['icon'] ?? 'default';
                            $iconPath = $icons[$iconKey] ?? $icons['default'];
                            $href = isset($link['route']) && Route::has($link['route'])
                                ? route($link['route'])
                                : ($link['url'] ?? '#');
                        @endphp
                        <li class="relative">
                            @if ($isActive)
                                <span class="absolute -left-3 top-2 bottom-2 w-1 rounded-r bg-[#E0A70D]" aria-hidden="true"></span>
                            @endif

                            <a
                                href="{{ $href }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors {{ $isActive ? 'bg-[#EDF5EF] text-gray-900 font-semibold' : 'text-gray-700 hover:bg-[#F5FAF6] hover:text-green-cobra font-medium' }}"
                            >
                                <svg
                                    class="w-5 h-5 shrink-0 text-clsu-green"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.75"
                                    viewBox="0 0 24 24"
                                >
                                    {!! $iconPath !!}
                                </svg>
                                <span class="truncate">{{ $link['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Account Section -->
            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-widest text-gray-400">
                    {{ $accountLabel }}
                </p>

                <ul class="space-y-1">
                    @php
                        $profileActive = Route::has($profileRoute) && request()->routeIs($profileRoute);
                        $profileHref = Route::has($profileRoute) ? route($profileRoute) : '#';
                    @endphp
                    <li class="relative">
                        @if ($profileActive)
                            <span class="absolute -left-3 top-2 bottom-2 w-1 rounded-r bg-[#E0A70D]" aria-hidden="true"></span>
                        @endif

                        <a
                            href="{{ $profileHref }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors {{ $profileActive ? 'bg-[#EDF5EF] text-gray-900 font-semibold' : 'text-gray-700 hover:bg-[#F5FAF6] hover:text-green-cobra font-medium' }}"
                        >
                            <svg
                                class="w-5 h-5 shrink-0 text-clsu-green"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.75"
                                viewBox="0 0 24 24"
                            >
                                {!! $icons['profile'] !!}
                            </svg>
                            <span class="truncate">Update Profile</span>
                        </a>
                    </li>

                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-red-50 hover:text-red-700 transition-colors text-left"
                            >
                                <svg
                                    class="w-5 h-5 shrink-0 text-clsu-green"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.75"
                                    viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                </svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>
    </aside>
</div>
