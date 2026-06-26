<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'VibeCrew') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#f8fbff] text-gray-900">
    <div class="min-h-screen md:flex">

        <!-- SIDEBAR -->
        <aside class="hidden md:flex md:w-72 bg-white border-r border-[#dbe7f5] h-screen fixed left-0 top-0 flex-col z-40">
            <div class="p-6 border-b border-[#eef3f8]">
                <h1 class="text-2xl font-extrabold text-[#1e3a5f]">
                    VibeCrew
                </h1>
                <p class="text-sm text-[#6b7f95] mt-1">
                    {{ auth()->user()->email }}
                </p>
            </div>

            <nav class="p-4 space-y-2 flex-1 overflow-y-auto">

                {{-- ADMIN --}}
                @if(auth()->user()->rol === 'admin')

                    <a href="{{ route('admin.users') }}"
                       class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('admin.users') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Utilizatori
                    </a>

                    <a href="{{ route('admin.events') }}"
                       class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('admin.events') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Evenimente
                    </a>

                    <a href="{{ route('profile.edit') }}"
                        class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('profile.edit') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Setări cont
                    </a>

                {{-- VOLUNTEER --}}
                @elseif(auth()->user()->rol === 'volunteer')

                    <a href="{{ route('dashboard') }}"
                       class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('dashboard') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('volunteer.profile.show') }}"
                       class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('volunteer.profile.show') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Profilul meu
                    </a>

                    <a href="{{ route('events.index') }}"
                       class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('events.index') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Evenimente disponibile
                    </a>

                    <a href="{{ route('participations.my') }}"
                       class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('participations.my') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Evenimentele mele
                    </a>

                    <a href="{{ route('volunteer.calendar') }}"
                       class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('volunteer.calendar') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Calendar
                    </a>

                    <a href="{{ route('volunteer.progress') }}"
                       class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('volunteer.progress') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Progres & insigne
                    </a>

                {{-- ORGANIZATION --}}
                @elseif(auth()->user()->rol === 'organization')

                    <a href="{{ route('dashboard') }}"
                       class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('dashboard') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('organization.profile.show') }}"
                       class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('organization.profile.show') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Profil organizație
                    </a>

                    <a href="{{ route('events.create') }}"
                       class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('events.create') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Creează eveniment
                    </a>

                    <a href="{{ route('events.my') }}"
                       class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('events.my') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Evenimentele mele
                    </a>

                    <a href="{{ route('tasks.organization.index') }}"
                       class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('tasks.organization.index') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Taskuri
                    </a>

                    <a href="{{ route('organization.calendar') }}"
                       class="block px-4 py-3 rounded-2xl transition {{ request()->routeIs('organization.calendar') ? 'bg-[#dcecff] text-[#2f5f9c] font-semibold' : 'text-[#43566b] hover:bg-[#f1f7ff]' }}">
                        Calendar evenimente
                    </a>

                @endif
            </nav>

            <div class="p-4 border-t border-[#eef3f8] bg-white">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full px-4 py-3 rounded-2xl bg-[#1e3a5f] text-white font-semibold hover:bg-[#27496d] transition">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- CONTENT -->
        <div class="flex-1 md:ml-72">
            @isset($header)
                <header class="bg-white border-b border-[#dbe7f5] px-6 py-5">
                    <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">

                        <!-- TITLU (stânga) -->
                        <div>
                            {{ $header }}
                        </div>

                        <!-- SEARCH (dreapta) -->
                        <form method="GET" action="{{ route('profiles.search') }}" class="w-72">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Caută profile..."
                            class="w-full rounded-2xl border border-[#dbe7f5] bg-[#f8fbff] px-4 py-2 text-sm text-[#1e3a5f] placeholder-[#8aa0b8] focus:border-[#8bb8ff] focus:ring-[#8bb8ff]"
                        >
                        </form>

                    </div>
                </header>
            @endisset

            <main class="p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>