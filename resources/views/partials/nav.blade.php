<header class="bg-base-200 shadow-sm">
    <nav class="navbar container mx-auto max-w-7xl px-4" aria-label="{{ __('Main navigation') }}">
        <div class="navbar-start">
            <a href="{{ route('home') }}" class="btn btn-ghost text-xl">{{ config('app.name', 'Blog') }}</a>
        </div>

        <div class="navbar-center hidden lg:flex">
            <ul class="menu menu-horizontal px-1">
                @include('partials.nav-links')
            </ul>
        </div>

        <div class="navbar-end gap-2">
            <div class="hidden lg:block">
                @include('layouts.theme-selector', ['selectClass' => 'select select-bordered select-sm w-36'])
            </div>

            @guest
                <div class="hidden items-center gap-2 lg:flex">
                    <a href="{{ route('login') }}" class="btn btn-ghost">Logi sisse</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Registreeru</a>
                </div>
            @else
                <span class="hidden text-sm lg:inline">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="hidden lg:block">
                    @csrf
                    <button type="submit" class="btn btn-ghost">Logi välja</button>
                </form>
            @endguest

            <details class="dropdown dropdown-end lg:hidden">
                <summary class="btn btn-ghost" aria-label="{{ __('Open navigation menu') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </summary>
                <ul class="menu dropdown-content z-10 mt-3 w-52 rounded-box bg-base-100 p-2 shadow">
                    <li class="px-2 py-1">
                        @include('layouts.theme-selector', ['selectClass' => 'select select-bordered select-sm w-full'])
                    </li>
                    @include('partials.nav-links')
                    @guest
                        <li><a href="{{ route('login') }}">Logi sisse</a></li>
                        <li><a href="{{ route('register') }}">Registreeru</a></li>
                    @else
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">Logi välja</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </details>
        </div>
    </nav>
</header>
