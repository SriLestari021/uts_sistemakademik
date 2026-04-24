<nav x-data="{ open: false }" style="background:white; border-bottom:1px solid #e5e7eb; box-shadow:0 2px 8px rgba(0,0,0,0.03); margin-top:16px;">
    <div style="max-width:1200px; margin:0 auto; padding:16px 24px;">
        <div style="display:flex; justify-content:space-between; align-items:center;">

            <div style="display:flex; align-items:center; gap:28px;">
                <a href="{{ route('dashboard') }}" style="font-weight:700; color:#111827; text-decoration:none; padding-bottom:6px; {{ request()->routeIs('dashboard') ? 'border-bottom:2px solid #2563eb;' : '' }}">
                    Dashboard
                </a>

                <a href="{{ route('jurusan.index') }}" style="font-weight:700; color:#111827; text-decoration:none; padding-bottom:6px; {{ request()->routeIs('jurusan.*') ? 'border-bottom:2px solid #2563eb;' : '' }}">
                    Jurusan
                </a>

                <a href="{{ route('mahasiswa.index') }}" style="font-weight:700; color:#111827; text-decoration:none; padding-bottom:6px; {{ request()->routeIs('mahasiswa.*') ? 'border-bottom:2px solid #2563eb;' : '' }}">
                    Mahasiswa
                </a>

                <a href="{{ route('matakuliah.index') }}" style="font-weight:700; color:#111827; text-decoration:none; padding-bottom:6px; {{ request()->routeIs('matakuliah.*') ? 'border-bottom:2px solid #2563eb;' : '' }}">
                    Matakuliah
                </a>
            </div>

            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button style="width:46px; height:46px; border-radius:50%; border:1px solid #dbe3ef; background:#f8fafc; display:flex; align-items:center; justify-content:center; cursor:pointer;">
                        <svg width="24" height="24" fill="none" stroke="#111827" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M20 21a8 8 0 0 0-16 0"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">
                        Profile
                    </x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            Logout
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>

        </div>
    </div>
</nav>