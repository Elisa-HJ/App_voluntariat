<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-extrabold text-[#1e3a5f]">
            Profil organizație
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-3xl border border-[#dbe7f5] shadow-sm overflow-hidden">

            <!-- HEADER -->
            <div class="bg-gradient-to-r from-[#7aa7e9] to-[#9bbcf3] h-40 relative">
                <div class="absolute -bottom-12 left-8">
                    <img src="{{ $profile->logo ? asset('storage/'.$profile->logo) : 'https://via.placeholder.com/120' }}"
                         class="w-28 h-28 rounded-2xl border-4 border-white object-cover">
                </div>
            </div>

            <!-- INFO -->
            <div class="pt-16 px-8 pb-8">
                <h3 class="text-2xl font-bold text-[#14213d]">
                    {{ $profile->denumire }}
                </h3>

                <p class="text-[#5e7288] mt-1">
                    {{ $profile->user->email }}
                </p>

                <div class="mt-6 space-y-2 text-gray-700">
                    <p><strong>Formă juridică:</strong> {{ $profile->forma_juridica }}</p>
                    <p><strong>Sediu:</strong> {{ $profile->sediu_social }}</p>
                    <p><strong>RAF:</strong> {{ $profile->raf }}</p>
                    <p><strong>CIF:</strong> {{ $profile->cif ?? '-' }}</p>
                    <p><strong>Cont bancar:</strong> {{ $profile->cont_bancar ?? '-' }}</p>
                </div>

                @if($profile->descriere)
                    <div class="mt-6">
                        <h4 class="font-semibold text-[#1e3a5f]">Despre organizație</h4>
                        <p class="text-gray-600 mt-2">
                            {{ $profile->descriere }}
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>