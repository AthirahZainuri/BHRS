<nav x-data="{ open: false }" class="bg-gradient-to-r from-peach-500 to-peach-600 border-b border-peach-700 shadow-lg">
    <!-- Primary Navigation Menu -->
    <div class="w-full px-0 sm:px-0 lg:px-0">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <div class="flex items-center p-0 m-0" style="height: 100%; min-width: 220px; max-width: 300px; flex: 0 0 220px;">
                    <a href="{{ route('dashboard') }}" class="group transition-all duration-300 hover:scale-105" style="display: flex; align-items: center; height: 100%; width: 100%; margin: 0; padding: 0;">
                        <x-application-logo class="block fill-current text-white group-hover:text-peach-100 transition-colors duration-300" style="height: 100%; width: 100%; max-height: 64px; object-fit: contain; margin: 0; padding: 0;" />
                    </a>
                </div>

                <!-- Navigation Links - Centered -->
                <div class="flex items-center justify-center flex-1 space-x-6">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="group">
                        <i class="fas fa-chart-line mr-2 group-hover:text-peach-100 transition-colors duration-300"></i>
                        Dashboard
                    </x-nav-link>
                    @if(auth()->check() && auth()->user()->canManageUsers())
                    <x-nav-link :href="route('user.accounts')" :active="request()->routeIs('user.accounts')" class="group">
                        <i class="fas fa-users mr-2 group-hover:text-peach-100 transition-colors duration-300"></i>
                        User Account
                    </x-nav-link>
                    @endif
                    <x-nav-link :href="route('calendar')" :active="request()->routeIs('calendar')" class="group">
                        <i class="fas fa-calendar-alt mr-2 group-hover:text-peach-100 transition-colors duration-300"></i>
                        Calendar
                    </x-nav-link>
                    <x-nav-link :href="route('reservation')" :active="request()->routeIs('reservation')" class="group">
                        <i class="fas fa-bookmark mr-2 group-hover:text-peach-100 transition-colors duration-300"></i>
                        Reservation
                    </x-nav-link>
                    <x-nav-link :href="route('package.index')" :active="request()->routeIs('package.*')" class="group">
                        <i class="fas fa-box mr-2 group-hover:text-peach-100 transition-colors duration-300"></i>
                        Package
                    </x-nav-link>
                    <x-nav-link :href="route('customer.index')" :active="request()->routeIs('customer.*')" class="group">
                        <i class="fas fa-user-friends mr-2 group-hover:text-peach-100 transition-colors duration-300"></i>
                        Customer
                    </x-nav-link>
                    <x-nav-link :href="route('invoice.index')" :active="request()->routeIs('invoice.*')" class="group">
                        <i class="fas fa-file-invoice mr-2 group-hover:text-peach-100 transition-colors duration-300"></i>
                        Invoice
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- Settings Dropdown -->
                <div class="ms-3 relative pr-4" x-data="{ open: false }" @click.outside="open = false">
                    <button @click="open = ! open" class="inline-flex items-center px-4 py-2 border border-white/30 text-sm leading-4 font-medium rounded-lg text-white bg-white/10 backdrop-blur-sm hover:text-white hover:bg-white/20 focus:outline-none transition-all duration-300 shadow-lg text-nav">
                        <div class="flex items-center">
                            <i class="fas fa-user-circle mr-2 text-white"></i>
                            <span>{{ Auth::user()->name }}</span>
                        </div>

                        <div class="ms-2">
                            <svg class="fill-current h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-4 z-[9999] mt-2 w-48 origin-top-right rounded-xl bg-white shadow-elegant-lg border border-peach-300"
                         style="display: none;">
                        <div class="py-2">
                            <a href="{{ route('profile.edit') }}" class="flex items-center w-full px-4 py-3 text-sm text-gray-700 hover:bg-peach-50 hover:text-peach-600 transition-all duration-300">
                                <i class="fas fa-user-edit mr-3 text-peach-500"></i>
                                <span>Profile</span>
                            </a>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-4 py-3 text-sm text-gray-700 hover:bg-peach-50 hover:text-peach-600 transition-all duration-300 bg-transparent border-0 text-left">
                                    <i class="fas fa-sign-out-alt mr-3 text-peach-500"></i>
                                    <span>Log Out</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-white hover:text-white hover:bg-white/20 focus:outline-none focus:bg-white/20 transition-all duration-300">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white/95 backdrop-blur-sm border-t border-peach-400">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="group">
                <i class="fas fa-chart-line mr-2 group-hover:text-peach-600 transition-colors duration-300"></i>
                Dashboard
            </x-responsive-nav-link>
            @if(auth()->check() && auth()->user()->canManageUsers())
            <x-responsive-nav-link :href="route('user.accounts')" :active="request()->routeIs('user.accounts')" class="group">
                <i class="fas fa-users mr-2 group-hover:text-peach-600 transition-colors duration-300"></i>
                User Account
            </x-responsive-nav-link>
            @endif
            <x-responsive-nav-link :href="route('calendar')" :active="request()->routeIs('calendar')" class="group">
                <i class="fas fa-calendar-alt mr-2 group-hover:text-peach-600 transition-colors duration-300"></i>
                Calendar
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('reservation')" :active="request()->routeIs('reservation')" class="group">
                <i class="fas fa-bookmark mr-2 group-hover:text-peach-600 transition-colors duration-300"></i>
                Reservation
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('package.index')" :active="request()->routeIs('package.*')" class="group">
                <i class="fas fa-box mr-2 group-hover:text-peach-600 transition-colors duration-300"></i>
                Package
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('customer.index')" :active="request()->routeIs('customer.*')" class="group">
                <i class="fas fa-user-friends mr-2 group-hover:text-peach-600 transition-colors duration-300"></i>
                Customer
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('invoice.index')" :active="request()->routeIs('invoice.*')" class="group">
                <i class="fas fa-file-invoice mr-2 group-hover:text-peach-600 transition-colors duration-300"></i>
                Invoice
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-peach-400">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-600">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}" class="flex items-center w-full px-4 py-3 text-sm text-gray-700 hover:bg-peach-50 hover:text-peach-600 transition-all duration-300">
                    <i class="fas fa-user-edit mr-3 text-peach-500"></i>
                    <span>Profile</span>
                </a>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-4 py-3 text-sm text-gray-700 hover:bg-peach-50 hover:text-peach-600 transition-all duration-300 bg-transparent border-0 text-left">
                        <i class="fas fa-sign-out-alt mr-3 text-peach-500"></i>
                        <span>Log Out</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

