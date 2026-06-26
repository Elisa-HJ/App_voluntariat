<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Progres & insigne
        </h2>
    </x-slot>

    <div class="py-8 bg-[#f8fbff] min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white border border-[#dbe7f5] rounded-3xl shadow-sm p-8">
                <h3 class="text-2xl font-bold text-[#1e3a5f] mb-3">
                    Gamificare și insigne
                </h3>

                <p class="text-[#5e7288] mb-8">
                    Urmărește progresul tău în activitățile de voluntariat și vezi ce insignă ai obținut.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="rounded-3xl border border-[#dbe7f5] bg-[#eef7ff] p-6">
                        <p class="text-sm font-semibold text-[#1e3a5f]">Participări totale</p>
                        <p class="text-4xl font-extrabold text-[#14213d] mt-3">
                            {{ $participariCount }}
                        </p>
                    </div>

                    <div class="rounded-3xl border border-[#dbe7f5] bg-[#f9fcff] p-6">
                        <p class="text-sm font-semibold text-[#1e3a5f]">Insigna curentă</p>
                        <p class="text-3xl font-extrabold text-[#14213d] mt-3">
                            {{ $currentBadge ? $currentBadge->nume_insigna : 'Nicio insignă' }}
                        </p>

                        @if($currentBadge)
                            <p class="text-[#5e7288] mt-2">
                                {{ $currentBadge->descriere }}
                            </p>
                        @endif
                    </div>
                </div>

                @if($nextBadge)
                    <div class="rounded-3xl border border-[#dbe7f5] bg-white p-6">
                        <h4 class="text-xl font-bold text-[#1e3a5f]">
                            Următoarea insignă: {{ $nextBadge->nume_insigna }}
                        </h4>

                        <p class="text-[#5e7288] mt-2">
                            Mai ai nevoie de <strong>{{ $remaining }}</strong> participări pentru a obține această insignă.
                        </p>

                        <div class="w-full bg-[#e6eef8] rounded-full h-6 mt-6 overflow-hidden">
                            <div class="bg-[#3e6b99] h-6 rounded-full text-white text-sm flex items-center justify-center"
                                 style="width: {{ min($progressPercent, 100) }}%">
                                {{ round(min($progressPercent, 100)) }}%
                            </div>
                        </div>
                    </div>
                @else
                    <div class="rounded-3xl border border-green-200 bg-green-50 p-6">
                        <p class="text-green-700 font-semibold">
                            Ai obținut deja cea mai mare insignă disponibilă.
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>