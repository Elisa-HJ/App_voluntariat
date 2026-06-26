<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-extrabold text-[#1e3a5f] tracking-tight">
            Rezultate căutare
        </h2>
        <p class="text-[#6b7f95] mt-1">
            Profile găsite pentru: {{ $search ?: 'toate profilele' }}
        </p>
    </x-slot>

    <div class="max-w-7xl mx-auto space-y-8">

        <section>
            <h3 class="text-2xl font-bold text-[#1e3a5f] mb-4">Voluntari</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($volunteers as $profile)
                    <a href="{{ route('profiles.volunteer.show', $profile->id_profil_voluntar) }}"
                       class="bg-white rounded-3xl border border-[#dbe7f5] shadow-sm p-6 flex gap-4 items-center hover:shadow-md hover:-translate-y-1 transition">
                        
                        <img src="{{ $profile->imagine ? asset('storage/' . $profile->imagine) : 'https://via.placeholder.com/100' }}"
                             class="w-20 h-20 rounded-2xl object-cover border">

                        <div>
                            <h4 class="text-xl font-bold text-[#14213d]">
                                {{ $profile->nume }} {{ $profile->prenume }}
                            </h4>

                            <p class="text-[#6b7f95]">
                                {{ $profile->user->email }}
                            </p>

                            <p class="text-sm text-[#5e7288] mt-2">
                                {{ \Illuminate\Support\Str::limit($profile->descriere ?? 'Fără descriere.', 100) }}
                            </p>

                            <span class="inline-block mt-3 text-sm font-semibold text-[#3e6b99]">
                                Vezi profil →
                            </span>
                        </div>
                    </a>
                @empty
                    <p class="text-[#6b7f95]">Nu au fost găsiți voluntari.</p>
                @endforelse
            </div>
        </section>

        <section>
            <h3 class="text-2xl font-bold text-[#1e3a5f] mb-4">Organizații</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($organizations as $profile)
                    <a href="{{ route('profiles.organization.show', $profile->id_profil_organizatie) }}"
                       class="bg-white rounded-3xl border border-[#dbe7f5] shadow-sm p-6 flex gap-4 items-center hover:shadow-md hover:-translate-y-1 transition">
                        
                        <img src="{{ $profile->logo ? asset('storage/' . $profile->logo) : 'https://via.placeholder.com/100' }}"
                             class="w-20 h-20 rounded-2xl object-cover border">

                        <div>
                            <h4 class="text-xl font-bold text-[#14213d]">
                                {{ $profile->denumire }}
                            </h4>

                            <p class="text-[#6b7f95]">
                                {{ $profile->user->email }}
                            </p>

                            <p class="text-sm text-[#5e7288] mt-2">
                                {{ \Illuminate\Support\Str::limit($profile->descriere ?? 'Fără descriere.', 100) }}
                            </p>

                            <span class="inline-block mt-3 text-sm font-semibold text-[#3e6b99]">
                                Vezi profil →
                            </span>
                        </div>
                    </a>
                @empty
                    <p class="text-[#6b7f95]">Nu au fost găsite organizații.</p>
                @endforelse
            </div>
        </section>

    </div>
</x-app-layout>