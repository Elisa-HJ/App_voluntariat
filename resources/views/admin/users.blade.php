<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-extrabold text-[#1e3a5f] tracking-tight">
            Utilizatori
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-800 border border-green-200 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-6 flex flex-wrap gap-3">
            <a href="{{ route('admin.users') }}" class="px-5 py-2 rounded-xl font-semibold transition
               {{ request('tip') ? 'bg-white text-[#3e6b99] border border-[#b9d4f0]' : 'bg-[#3e6b99] text-white' }}">
                Toți utilizatorii
            </a>

            <a href="{{ route('admin.users', ['tip' => 'volunteer']) }}" class="px-5 py-2 rounded-xl font-semibold transition
               {{ request('tip') === 'volunteer' ? 'bg-[#3e6b99] text-white' : 'bg-white text-[#3e6b99] border border-[#b9d4f0]' }}">
                Voluntari
            </a>

            <a href="{{ route('admin.users', ['tip' => 'organization']) }}" class="px-5 py-2 rounded-xl font-semibold transition
                {{ request('tip') === 'organization' ? 'bg-[#3e6b99] text-white' : 'bg-white text-[#3e6b99] border border-[#b9d4f0]' }}">
                Organizații
            </a>
        </div>

        <div class="bg-white rounded-3xl border border-[#dbe7f5] shadow-sm p-8 overflow-x-auto">
            <table class="min-w-full border border-[#e6eef8]">
                <thead class="bg-[#f8fbff]">
                    <tr>
                        <th class="px-4 py-3 border text-left">ID</th>
                        <th class="px-4 py-3 border text-left">Email</th>
                        <th class="px-4 py-3 border text-left">Rol</th>
                        <th class="px-4 py-3 border text-left">Nume / Denumire</th>
                        <th class="px-4 py-3 border text-left">Acțiuni</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td class="px-4 py-3 border">{{ $user->id_utilizator }}</td>
                            <td class="px-4 py-3 border">{{ $user->email }}</td>
                            <td class="px-4 py-3 border">{{ $user->rol }}</td>

                            <td class="px-4 py-3 border">
                                @if($user->rol === 'volunteer' && $user->volunteerProfile)
                                    {{ $user->volunteerProfile->nume }} {{ $user->volunteerProfile->prenume }}
                                @elseif($user->rol === 'organization' && $user->organizationProfile)
                                    {{ $user->organizationProfile->denumire }}
                                @elseif($user->rol === 'admin')
                                    Admin
                                @else
                                    -
                                @endif
                            </td>

                            <td class="px-4 py-3 border">
                                <div class="flex flex-wrap gap-2">

                                    {{-- VEZI PROFIL --}}
                                    @if($user->rol === 'volunteer' && $user->volunteerProfile)
                                        <a href="{{ route('admin.volunteer.profile', $user->volunteerProfile->id_profil_voluntar) }}"
                                           class="bg-[#3e6b99] text-white px-4 py-2 rounded-xl hover:bg-[#355c85]">
                                            Vezi profil
                                        </a>
                                    @elseif($user->rol === 'organization' && $user->organizationProfile)
                                        <a href="{{ route('admin.organization.profile', $user->organizationProfile->id_profil_organizatie) }}"
                                           class="bg-[#3e6b99] text-white px-4 py-2 rounded-xl hover:bg-[#355c85]">
                                            Vezi profil
                                        </a>
                                    @endif

                                    {{-- ȘTERGE --}}
                                    @if($user->rol !== 'admin')
                                        <form method="POST"
                                              action="{{ route('admin.users.destroy', $user->id_utilizator) }}"
                                              onsubmit="return confirm('Sigur vrei să ștergi acest utilizator?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="bg-red-500 text-white px-4 py-2 rounded-xl hover:bg-red-600">
                                                Șterge
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 px-4 py-2">Protejat</span>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>