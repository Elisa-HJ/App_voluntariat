<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-[#1e3a5f]">
            Profil organizație
        </h2>
    </x-slot>

    <div class="py-10 bg-[#f4f8ff] min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 border border-green-200 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-3xl shadow-sm overflow-hidden">

                <!-- HEADER -->
                <div class="h-52 bg-gradient-to-r from-[#6da3ff] via-[#8bb8ff] to-[#a9ccff]"></div>

                <div class="px-8 pb-10 -mt-20">

                    <div class="flex flex-col md:flex-row gap-8 items-center md:items-start">

                        <!-- LOGO -->
                        <div>
                            @if($profile->logo)
                                <img src="{{ asset('storage/' . $profile->logo) }}"
                                     class="w-40 h-40 rounded-2xl object-cover border-4 border-white shadow-md">
                            @else
                                <div class="w-40 h-40 bg-gray-200 rounded-2xl flex items-center justify-center">
                                    Fără logo
                                </div>
                            @endif
                        </div>

                        <!-- INFO -->
                        <div class="flex-1 text-center md:text-left">
                            <h3 class="text-3xl font-bold text-[#1e293b]">
                                {{ $profile->denumire }}
                            </h3>

                            <p class="text-[#6b7f95] mt-2">
                                {{ auth()->user()->email }}
                            </p>

                            <div class="mt-4 flex flex-wrap gap-2 justify-center md:justify-start">
                                <span class="px-4 py-1 rounded-full bg-blue-100 text-blue-700 text-sm">
                                    Organizație
                                </span>
                            </div>

                            <div class="mt-6 flex gap-4 justify-center md:justify-start">
                                <a href="{{ route('organization.profile.edit') }}"
                                   class="bg-[#3e6b99] text-white px-6 py-2 rounded-xl hover:bg-[#355c85]">
                                    Editează profilul
                                </a>

                                <a href="{{ route('profile.edit') }}" class="bg-[#1e3a5f] text-white px-6 py-2 rounded-xl hover:bg-[#27496d] transition">
                                    Setări cont
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- INFO -->
                    <div class="mt-10 grid md:grid-cols-2 gap-6">

                        <div class="bg-[#f8fbff] p-6 rounded-2xl border">
                            <p class="text-sm text-gray-500">Formă juridică</p>
                            <p class="font-semibold mt-2">{{ $profile->forma_juridica }}</p>
                        </div>

                        <div class="bg-[#f8fbff] p-6 rounded-2xl border">
                            <p class="text-sm text-gray-500">Sediu social</p>
                            <p class="font-semibold mt-2">{{ $profile->sediu_social }}</p>
                        </div>

                        <div class="bg-[#f8fbff] p-6 rounded-2xl border">
                            <p class="text-sm text-gray-500">CIF</p>
                            <p class="font-semibold mt-2">{{ $profile->cif ?? '-' }}</p>
                        </div>

                        <div class="bg-[#f8fbff] p-6 rounded-2xl border">
                            <p class="text-sm text-gray-500">IBAN</p>
                            <p class="font-semibold mt-2">{{ $profile->cont_bancar ?? '-' }}</p>
                        </div>

                    </div>

                    <!-- DESCRIERE -->
                    <div class="mt-10">
                        <h4 class="text-xl font-bold text-[#1e293b] mb-3">
                            Despre organizație
                        </h4>

                        <div class="bg-[#f8fbff] p-6 rounded-2xl border">
                            @if($profile->descriere)
                                <p class="text-gray-700">
                                    {{ $profile->descriere }}
                                </p>
                            @else
                                <p class="text-gray-400 italic">
                                    Nu există descriere.
                                </p>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>