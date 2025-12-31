<nav x-data="{ open: false }" class="bg-slate-900 border-b border-white/10 shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20"> <div class="flex">
                <div class="shrink-0 flex items-center gap-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="bg-white/10 border border-white/20 p-2 rounded-lg group-hover:bg-white/20 transition">
                    <img src="{{ asset('images/logo_pt.lintang.png') }}" class="h-10">
                </div>
                        <div class="flex flex-col">
                            <span class="text-white font-extrabold text-lg tracking-wide leading-none group-hover:text-blue-200 transition">PT. LINTANG</span>
                            <span class="text-blue-500 text-[10px] font-bold tracking-[0.2em] uppercase leading-none mt-1">Ocean Nusantara</span>
                        </div>
                    </a>
                </div>

                <div class="hidden space-x-6 sm:-my-px sm:ms-12 sm:flex items-center">
                    
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                        class="text-sm font-medium transition-all duration-300 px-3 py-2 rounded-md
                        {{ request()->routeIs('dashboard') 
                            ? 'text-white bg-white/10 border border-white/10 shadow-inner' 
                            : 'text-gray-400 hover:text-white hover:bg-white/5' }} border-b-0">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if(Auth::user()->role === 'admin')
                        <x-nav-link :href="route('report.index')" :active="request()->routeIs('report.*')" 
                            class="text-sm font-medium transition-all duration-300 px-3 py-2 rounded-md
                            {{ request()->routeIs('report.*') 
                                ? 'text-white bg-white/10 border border-white/10 shadow-inner' 
                                : 'text-gray-400 hover:text-white hover:bg-white/5' }} border-b-0">
                            {{ __('Laporan Operasional') }}
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->role === 'agent')
                        <x-nav-link :href="route('arrival.create')" :active="request()->routeIs('arrival.create')" 
                            class="text-sm font-medium transition-all duration-300 px-3 py-2 rounded-md
                            {{ request()->routeIs('arrival.create') 
                                ? 'text-white bg-white/10 border border-white/10 shadow-inner' 
                                : 'text-gray-400 hover:text-white hover:bg-white/5' }} border-b-0">
                            {{ __('+ Upload Dokumen') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-white/10 text-sm leading-4 font-medium rounded-full text-white bg-gray-800 hover:bg-gray-700 hover:border-blue-500/50 focus:outline-none transition ease-in-out duration-150 shadow-lg group">
                            
                            <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-xs font-bold text-white mr-3 ring-2 ring-gray-900 group-hover:ring-blue-500 transition">
                                {{ substr(Auth::user()->name, 0, 2) }}
                            </div>

                            <div class="flex flex-col text-left mr-1">
                                <span class="font-bold text-gray-100">{{ Auth::user()->name }}</span>
                                <span class="text-[10px] text-blue-400 uppercase tracking-wider">{{ Auth::user()->role == 'admin' ? 'Administrator' : 'Agen Kapal' }}</span>
                            </div>

                            <div class="ms-2 text-gray-400 group-hover:text-white transition">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                            <p class="text-sm text-gray-500">Login sebagai:</p>
                            <p class="text-sm font-bold text-gray-800">{{ Auth::user()->email }}</p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')" class="hover:bg-blue-50 hover:text-blue-600 transition">
                            {{ __('Profile Saya') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" class="text-red-600 hover:bg-red-50 hover:text-red-800 transition"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-800 focus:outline-none focus:bg-gray-800 focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-gray-800 border-t border-gray-700">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            
            @if(Auth::user()->role === 'admin')
            <x-responsive-nav-link :href="route('report.index')" :active="request()->routeIs('report.*')" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md">
                {{ __('Laporan Operasional') }}
            </x-responsive-nav-link>
            @endif

            @if(Auth::user()->role === 'agent')
            <x-responsive-nav-link :href="route('arrival.create')" :active="request()->routeIs('arrival.create')" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md">
                {{ __('+ Upload Dokumen') }}
            </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-gray-700 bg-gray-900/50">
            <div class="px-4 flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                        {{ substr(Auth::user()->name, 0, 2) }}
                    </div>
                </div>
                <div class="ml-3">
                    <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-400">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1 px-2">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-gray-300 hover:bg-gray-700 rounded-md">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" class="text-red-400 hover:bg-gray-700 hover:text-red-300 rounded-md"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>