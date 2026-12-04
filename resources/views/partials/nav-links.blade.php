<li><a href="{{ route('home') }}" @class(['menu-active' => request()->routeIs('home')])>Avaleht</a></li>
<li><a href="{{ route('buttons') }}" @class(['menu-active' => request()->routeIs('buttons')])>Buttons</a></li>

@auth
    <li>
        <details>
            <summary @class(['menu-active' => request()->routeIs('admin.posts.*')])>Haldus</summary>
            <ul class="z-20 bg-base-100">
                <li>
                    <a href="{{ route('admin.posts.index') }}" @class(['menu-active' => request()->routeIs('admin.posts.index', 'admin.posts.show', 'admin.posts.edit')])>Postitused</a>
                </li>
                <li>
                    <a href="{{ route('admin.posts.create') }}" @class(['menu-active' => request()->routeIs('admin.posts.create')])>Uus postitus</a>
                </li>
            </ul>
        </details>
    </li>
    <li><a href="{{ route('dashboard') }}" @class(['menu-active' => request()->routeIs('dashboard')])>Dashboard</a></li>
    <li><a href="{{ route('profile.edit') }}" @class(['menu-active' => request()->routeIs('profile.*')])>Profiil</a></li>
@endauth
