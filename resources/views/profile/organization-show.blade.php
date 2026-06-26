<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-extrabold text-[#1e3a5f]">
            Profil organizație
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto">
        <div class="bg-white rounded-3xl border border-[#dbe7f5] shadow-sm overflow-hidden">
            <div class="h-48 bg-gradient-to-r from-[#6da3ff] to-[#a9ccff]"></div>

            <div class="px-8 pb-8 -mt-16">
                <div class="flex flex-col md:flex-row gap-6 items-start">
                    <img src="{{ $profile->logo ? asset('storage/' . $profile->logo) : asset('images/default-organization.png') }}"
                         class="w-36 h-36 rounded-2xl object-cover border-4 border-white shadow-md">

                    <div class="mt-16 md:mt-20">
                        <h3 class="text-3xl font-bold text-[#14213d]">
                            {{ $profile->denumire }}
                        </h3>
                        <p class="text-[#6b7f95] mt-1">{{ $profile->user->email }}</p>
                        <span class="inline-block mt-3 px-4 py-1 rounded-full bg-[#dcecff] text-[#2f5f9c] font-semibold">
                            Organizație
                        </span>
                    </div>
                </div>

                <div class="mt-8 bg-[#f8fbff] rounded-2xl border border-[#dbe7f5] p-6">
                    <h4 class="text-xl font-bold text-[#1e3a5f]">Despre organizație</h4>
                    <p class="text-[#5e7288] mt-3 leading-relaxed">
                        {{ $profile->descriere ?? 'Această organizație nu a adăugat încă o descriere.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>