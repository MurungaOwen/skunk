<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur border-b border-slate-200/80">
    <!-- Primary Navigation Menu -->
    <div class="page-shell">
        <div class="flex items-center justify-between h-16 gap-4">
            <div class="flex items-center gap-6">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('courses.index', absolute: false) }}" aria-label="Home" class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 via-indigo-500 to-cyan-500 text-white shadow-lg shadow-indigo-200/60">
                            <x-application-logo class="block h-6 w-6 fill-current text-white" />
                        </span>
                        <div class="hidden sm:flex flex-col leading-tight">
                            <span class="text-sm font-semibold text-slate-900">NovaLearn</span>
                            <span class="text-xs text-slate-500">Powered by Laravel</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:flex items-center gap-2">
                    <x-nav-link :href="route('courses.index', absolute: false)" :active="request()->routeIs('courses.*')">
                        {{ __('Courses') }}
                    </x-nav-link>
                    @auth
                    <x-nav-link :href="route('dashboard', absolute: false)" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-2 text-sm font-semibold text-indigo-700 bg-indigo-50 border border-indigo-100 rounded-full shadow-sm hover:bg-white hover:border-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-200 transition">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit', absolute: false)">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout', absolute: false) }}">
                            @csrf

                            <x-dropdown-link :href="route('logout', absolute: false)"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
                @else
                <div class="flex items-center gap-3">
                    <a href="{{ route('login', absolute: false) }}" class="text-sm font-semibold text-slate-600 hover:text-indigo-700">{{ __('Log in') }}</a>
                    <a href="{{ route('register', absolute: false) }}" class="primary-cta inline-flex items-center gap-2">{{ __('Register') }}</a>
                </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-500 hover:text-indigo-700 hover:bg-indigo-50 focus:outline-none focus:bg-indigo-50 focus:text-indigo-700 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white/95 backdrop-blur border-t border-slate-200/80">
        <div class="page-shell">
            <div class="pt-4 pb-3 space-y-2">
                <x-responsive-nav-link :href="route('courses.index', absolute: false)" :active="request()->routeIs('courses.*')">
                    {{ __('Courses') }}
                </x-responsive-nav-link>
                @auth
                <x-responsive-nav-link :href="route('dashboard', absolute: false)" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                @endauth
            </div>

            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-4 border-t border-slate-200/80">
                @auth
                <div class="px-4">
                    <div class="font-semibold text-base text-slate-900">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-slate-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit', absolute: false)">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout', absolute: false) }}">
                        @csrf

                        <x-responsive-nav-link :href="route('logout', absolute: false)"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
                @else
                <div class="px-4 space-y-2">
                    <x-responsive-nav-link :href="route('login', absolute: false)" :active="request()->routeIs('login')">
                        {{ __('Log in') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register', absolute: false)" :active="request()->routeIs('register')">
                        {{ __('Register') }}
                    </x-responsive-nav-link>
                </div>
                @endauth
            </div>
        </div>
    </div>
</nav>
