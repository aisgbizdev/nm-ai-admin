<nav class="relative z-50" x-cloak>
    @php
        $user = Auth::user();

        $menu = [
            [
                'href' => route('dashboard'),
                'icon' => '<i class="fas fa-home"></i>',
                'text' => __('Dashboard'),
                'active' => 'dashboard',
            ],
            [
                'icon' => '<i class="fa-solid fa-brain"></i>',
                'text' => __('Knowladge'),
                'active' => 'knowledge.*',
                'children' => [
                    [
                        'href' => route('knowledge.index'),
                        'text' => __('Knowledge Base'),
                        'active' => 'knowledge.index',
                        'icon' => '<i class="fa-solid fa-lightbulb"></i>',
                    ],
                    [
                        'href' => route('knowledge.suggestions'),
                        'text' => __('Suggestions'),
                        'active' => 'knowledge.suggestions*',
                        'icon' => '<i class="fa-solid fa-code-pull-request"></i>',
                    ],
                ],
            ],
            [
                'href' => route('history.index'),
                'icon' => '<i class="fa-solid fa-comments"></i>',
                'text' => __('History Chat'),
                'active' => 'history.*',
            ],
        ];

        // Tambah menu khusus Superadmin
        if ($user && $user->role === 'Superadmin') {
            $menu[] = [
                'href' => route('api.logs'),
                'icon' => '<i class="fa-solid fa-clipboard-list"></i>',
                'text' => __('API Logs'),
                'active' => 'api.logs*',
            ];

            $menu[] = [
                'href' => route('admin.index'),
                'icon' => '<i class="fa-solid fa-users"></i>',
                'text' => __('Admin'),
                'active' => 'admin.*',
            ];
        }
    @endphp

    {{-- =========================================================
        =============== [ SIDEBAR AREA ] ========================
        ========================================================= --}}

    {{-- SIDEBAR MOBILE (off-canvas) --}}
    <div x-show="sidebarOpen && !isDesktop" x-transition:enter="transition transform ease-out duration-300"
        x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition transform ease-in duration-200" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="fixed inset-y-0 left-0 w-64 bg-linear-to-b from-blue-50 to-indigo-100 border-r border-zinc-300 sm:hidden z-40">
        <div class="flex flex-col h-full">
            <div class="flex items-center justify-between h-16 px-4 py-2 border-b border-blue-200">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <img src="{{ asset('Icon/favicon-96x96.png') }}" alt="Logo Newsmaker23"
                        class="h-auto w-12.5 object-contain max-w-full select-none">

                    <span class="font-bold text-gray-800 text-xl tracking-tight text-center select-none"
                        x-show="!sidebarCollapsed">
                        Gwen Stacy
                    </span>
                </a>

                <button @click="sidebarOpen = false"
                    class="p-2 rounded-md text-gray-500 hover:bg-gray-100 focus:outline-none">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="flex flex-col justify-between h-full px-4 py-4 space-y-5 overflow-y-auto overflow-x-visible">
                <div>
                    <nav>
                        <ul class="flex flex-col gap-2">
                            @foreach ($menu as $item)
                                <li x-data="{
                                    open: {{ request()->routeIs($item['active']) ? 'true' : 'false' }},
                                    isActive: {{ request()->routeIs($item['active']) ? 'true' : 'false' }},
                                }">
                                    @if (isset($item['children']))
                                        <button type="button"
                                            class="group relative flex w-full items-center rounded-lg px-3 py-2 transition duration-200 backdrop-blur-sm border select-none"
                                            :class="[
                                                sidebarCollapsed ? 'justify-center' : 'gap-3',
                                                isActive ?
                                                'bg-linear-to-r from-blue-500 to-indigo-500 text-white border-transparent shadow-md' :
                                                'bg-white/80 text-gray-700 border-white/70 hover:bg-blue-100 hover:text-blue-700'
                                            ]"
                                            @click="open = !open">
                                            <span class="text-base">{!! $item['icon'] !!}</span>

                                            <span class="text-sm flex-1 text-left" x-show="!sidebarCollapsed"
                                                x-transition:enter="transition ease-out duration-200"
                                                x-transition:enter-start="opacity-0 translate-x-2"
                                                x-transition:enter-end="opacity-100 translate-x-0"
                                                x-transition:leave="transition ease-in duration-150"
                                                x-transition:leave-start="opacity-100 translate-x-0"
                                                x-transition:leave-end="opacity-0 translate-x-2">
                                                {{ $item['text'] }}
                                            </span>

                                            <span class="text-xs" x-show="!sidebarCollapsed"
                                                :class="open ? 'rotate-180 transition text-white' : 'transition text-gray-400'">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </span>
                                        </button>

                                        <ul class="mt-2 pl-3 border-l-2 border-blue-200/70 flex flex-col gap-2"
                                            x-show="open" x-transition.origin.top.left>
                                            @foreach ($item['children'] as $child)
                                                <li>
                                                    <a href="{{ $child['href'] }}"
                                                        class="relative flex items-center rounded-lg px-3 py-2 transition duration-200 text-sm shadow-sm backdrop-blur-sm border
                                                {{ request()->routeIs($child['active'])
                                                    ? 'bg-blue-200 text-blue-900 border-blue-300 font-semibold'
                                                    : 'bg-white/80 text-gray-700 border-white/70 hover:bg-blue-50 hover:border-blue-200' }} select-none"
                                                        :class="sidebarCollapsed ? 'justify-center' : 'gap-2'">
                                                        <span class="text-xs text-gray-500 font-medium"
                                                            x-show="!sidebarCollapsed">
                                                            {{ $child['text'] }}
                                                        </span>
                                                        <span class="text-xs" x-show="sidebarCollapsed">
                                                            {!! $child['icon'] !!}
                                                        </span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <a href="{{ $item['href'] }}"
                                            class="group flex items-center rounded-lg px-3 py-2 transition duration-200 shadow-sm backdrop-blur-sm border
                                        {{ request()->routeIs($item['active'])
                                            ? 'bg-linear-to-r from-blue-500 to-indigo-500 text-white border-transparent shadow-md'
                                            : 'bg-white/80 text-gray-700 border-white/70 hover:bg-blue-100 hover:text-blue-700' }} select-none"
                                            :class="sidebarCollapsed ? 'justify-center' : 'gap-3'">
                                            <span class="text-base">{!! $item['icon'] !!}</span>

                                            <span class="text-sm" x-show="!sidebarCollapsed"
                                                x-transition:enter="transition ease-out duration-200"
                                                x-transition:enter-start="opacity-0 translate-x-2"
                                                x-transition:enter-end="opacity-100 translate-x-0"
                                                x-transition:leave="transition ease-in duration-150"
                                                x-transition:leave-start="opacity-100 translate-x-0"
                                                x-transition:leave-end="opacity-0 translate-x-2">
                                                {{ $item['text'] }}
                                            </span>
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                </div>
                <div class="h-2"></div>
            </div>
        </div>
    </div>

    {{-- SIDEBAR DESKTOP (SELALU ADA, CUMA BISA COLLAPSE) --}}
    <div class="hidden sm:flex sm:flex-col fixed inset-y-0 left-0 bg-linear-to-b from-blue-50 to-indigo-100 border-r border-zinc-300 z-40 transition-all duration-300"
        :class="sidebarCollapsed ? 'w-20' : 'w-64'">
        <div class="flex items-center justify-between h-16 px-4 py-2 border-b border-zinc-300">
            <a href="{{ route('dashboard') }}" class="w-full flex items-center justify-center gap-3 text-center">
                <img src="{{ asset('Icon/favicon-96x96.png') }}" alt="Logo Newsmaker23"
                    class="h-auto w-12.5 object-contain max-w-full select-none">

                <span class="font-bold text-gray-800 text-xl tracking-tight text-center select-none"
                    x-show="!sidebarCollapsed">
                    Gwen Stacy
                </span>
            </a>
        </div>

        <div
            class="flex flex-col justify-between h-full px-4 py-4 transition-all duration-300 overflow-y-auto overflow-x-visible">
            <div>
                <nav>
                    <ul class="flex flex-col gap-2">
                        @foreach ($menu as $item)
                            <li class="relative" x-data="{
                                open: {{ request()->routeIs($item['active']) ? 'true' : 'false' }},
                                isActive: {{ request()->routeIs($item['active']) ? 'true' : 'false' }},
                            }">
                                @if (isset($item['children']))
                                    <button type="button"
                                        class="group relative flex w-full items-center rounded-lg px-3 py-2 transition duration-200 backdrop-blur-sm border select-none cursor-pointer"
                                        :class="[
                                            sidebarCollapsed ? 'justify-center' : 'gap-3',
                                            isActive ?
                                            'bg-linear-to-r from-blue-500 to-indigo-500 text-white border-transparent shadow-md' :
                                            'bg-white/80 text-gray-700 border-white/70 hover:bg-blue-100 hover:text-blue-700'
                                        ]"
                                        :title="sidebarCollapsed ? '{{ $item['text'] }}' : null" @click="open = !open">
                                        <span class="text-base">{!! $item['icon'] !!}</span>

                                        <span class="text-sm flex-1 text-left" x-show="!sidebarCollapsed"
                                            x-transition:enter="transition ease-out duration-200"
                                            x-transition:enter-start="opacity-0 translate-x-2"
                                            x-transition:enter-end="opacity-100 translate-x-0"
                                            x-transition:leave="transition ease-in duration-150"
                                            x-transition:leave-start="opacity-100 translate-x-0"
                                            x-transition:leave-end="opacity-0 translate-x-2">
                                            {{ $item['text'] }}
                                        </span>

                                        <span class="text-xs" x-show="!sidebarCollapsed"
                                            :class="open ? 'rotate-180 transition text-white' : 'transition text-gray-400'">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </span>
                                    </button>

                                    <ul class="mt-2 pl-3 border-l-2 border-blue-200/70 flex flex-col gap-2"
                                        x-show="open" x-transition.origin.top.left>
                                        @foreach ($item['children'] as $child)
                                            <li>
                                                <a href="{{ $child['href'] }}"
                                                    class="relative flex items-center rounded-lg px-3 py-2 transition duration-200 text-sm shadow-sm backdrop-blur-sm border
                                                {{ request()->routeIs($child['active'])
                                                    ? 'bg-blue-200 text-blue-900 border-blue-300 font-semibold'
                                                    : 'bg-white/80 text-gray-700 border-white/70 hover:bg-blue-50 hover:border-blue-200' }} select-none"
                                                    :class="sidebarCollapsed ? 'justify-center' : 'gap-2'"
                                                    :title="sidebarCollapsed ? '{{ $child['text'] }}' : null">
                                                    <span class="text-xs text-gray-500 font-medium"
                                                        x-show="!sidebarCollapsed">
                                                        {{ $child['text'] }}
                                                    </span>
                                                    <span class="text-xs" x-show="sidebarCollapsed">
                                                        {!! $child['icon'] !!}
                                                    </span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <a href="{{ $item['href'] }}"
                                        class="group flex items-center rounded-lg px-3 py-2 transition duration-200 shadow-sm backdrop-blur-sm border
                                        {{ request()->routeIs($item['active'])
                                            ? 'bg-linear-to-r from-blue-500 to-indigo-500 text-white border-transparent shadow-md'
                                            : 'bg-white/80 text-gray-700 border-white/70 hover:bg-blue-100 hover:text-blue-700' }} select-none"
                                        :class="sidebarCollapsed ? 'justify-center' : 'gap-3'"
                                        :title="sidebarCollapsed ? '{{ $item['text'] }}' : null">
                                        <span class="text-base">{!! $item['icon'] !!}</span>

                                        <span class="text-sm" x-show="!sidebarCollapsed"
                                            x-transition:enter="transition ease-out duration-200"
                                            x-transition:enter-start="opacity-0 translate-x-2"
                                            x-transition:enter-end="opacity-100 translate-x-0"
                                            x-transition:leave="transition ease-in duration-150"
                                            x-transition:leave-start="opacity-100 translate-x-0"
                                            x-transition:leave-end="opacity-0 translate-x-2">
                                            {{ $item['text'] }}
                                        </span>
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </nav>
            </div>
            <div class="h-2"></div>
        </div>
    </div>

    {{-- OVERLAY MOBILE --}}
    <div x-show="sidebarOpen && !isDesktop" x-transition.opacity class="fixed inset-0 bg-black/40 z-30 sm:hidden"
        @click="sidebarOpen = false"></div>

    {{-- =========================================================
        =============== [ TOPBAR AREA ] =========================
        ========================================================= --}}

    {{-- TOPBAR: margin-left ikut desktop sidebar (mini/full) --}}
    <header class="fixed top-0 left-0 right-0 z-30 transition-all duration-300"
        :class="isDesktop ? (sidebarCollapsed ? 'sm:ml-20' : 'sm:ml-64') : 'sm:ml-0'">
        <div
            class="h-16 px-6 flex items-center justify-between bg-linear-to-r from-blue-50 to-indigo-100 shadow-lg transition-all duration-300">

            {{-- KIRI: Buttons --}}
            <div class="flex items-center gap-3">
                {{-- Mobile hamburger --}}
                <button @click="sidebarOpen = !sidebarOpen"
                    class="sm:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-600 bg-gray-100 hover:bg-gray-200 focus:outline-none transition duration-150 ease-in-out inset-shadow-sm inset-shadow-gray-300">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': sidebarOpen, 'inline-flex': !sidebarOpen }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !sidebarOpen, 'inline-flex': sidebarOpen }" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                {{-- Desktop collapse (mini/full) --}}
                <button @click="toggleSidebarCollapse()"
                    class="hidden sm:inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-600 bg-gray-100 hover:bg-gray-200 focus:outline-none transition duration-150 ease-in-out">
                    <span x-show="!sidebarCollapsed"><i class="fa-solid fa-angles-left"></i></span>
                    <span x-show="sidebarCollapsed"><i class="fa-solid fa-angles-right"></i></span>
                </button>

                <h1 class="text-lg font-bold select-none hidden md:block">@yield('header')</h1>
            </div>
            {{-- KANAN: Profile dropdown --}}
            <div class="flex items-center gap-4" x-data="{ userMenu: false }">
                <div class="hidden md:flex flex-col text-right leading-tight">
                    <span class="text-sm font-semibold text-gray-800">
                        {{ $user?->name ?? 'User' }}
                    </span>
                    <span class="text-xs text-gray-500">
                        {{ $user?->role ?? 'User' }}
                    </span>
                </div>

                <div class="relative">
                    <button @click="userMenu = !userMenu" @click.outside="userMenu = false"
                        class="flex items-center gap-2 rounded-full bg-white/80 border border-white/60 shadow-sm px-2 py-1 text-gray-700 hover:bg-blue-50">
                        <span
                            class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-blue-500 text-white text-sm font-semibold">
                            {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-gray-500 hidden sm:inline"></i>
                    </button>

                    <div x-show="userMenu" x-transition
                        class="absolute right-0 mt-2 w-48 rounded-lg border border-gray-200 bg-white shadow-lg overflow-hidden z-50">
                        <a href="{{ route('profile.index') }}"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">
                            <i class="fa-regular fa-user"></i>
                            <span>Profile</span>
                        </a>
                        <a href="{{ route('profile.password') }}"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 border-t border-gray-100">
                            <i class="fa-solid fa-lock"></i>
                            <span>Password</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 border-t border-gray-100">
                                <i class="fa-solid fa-power-off"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>
</nav>
