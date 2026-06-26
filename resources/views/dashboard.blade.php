<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-extrabold text-[#1e3a5f] tracking-tight">
            Dashboard
        </h2>
        <p class="text-[#6b7f95] mt-1">
            Bine ai revenit în VibeCrew!
        </p>
    </x-slot>

    <div class="max-w-7xl mx-auto space-y-8">

        <div class="bg-white rounded-3xl border border-[#dbe7f5] shadow-sm p-8">
            <h3 class="text-3xl font-bold text-[#14213d]">
                Bine ai venit, {{ $welcomeName }}!
            </h3>

            <div class="mt-2 text-[#5e7288] max-w-2xl space-y-1">
                <p>Din meniul din stânga poți accesa toate secțiunile aplicației.</p>
                <p>Aici găsești inspirație pentru ziua de azi și o imagine rapidă asupra activității tale.</p>
            </div>
        </div>

        <div class="rounded-3xl bg-gradient-to-r from-[#6da3ff] via-[#8bb8ff] to-[#a9ccff] text-white p-8 shadow-sm">
            <p class="text-sm uppercase tracking-[0.2em] text-white/90">
                Citatul zilei
            </p>

            <h3 class="mt-4 text-2xl md:text-3xl font-bold leading-relaxed">
                “{{ $quoteText }}”
            </h3>

            <p class="mt-4 text-white/90 font-medium">
                — {{ $quoteAuthor }}
            </p>
        </div>

        <div>
            <h4 class="text-2xl font-bold text-[#1e3a5f] mb-4">
                Activitatea ta pe scurt
            </h4>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($stats as $stat)
                    <div class="rounded-3xl border shadow-sm p-6 {{ $stat['color'] }}">
                        <p class="text-sm font-semibold opacity-80">
                            {{ $stat['label'] }}
                        </p>

                        <div class="mt-4 text-3xl font-extrabold break-words">
                            {{ $stat['value'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</x-app-layout>