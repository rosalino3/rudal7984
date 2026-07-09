{{-- DATE & TYPE FILTER SECTION --}}
<section class="py-4 bg-[#121414] border-b border-[#2a2c2c]">
    <div class="max-w-7xl mx-auto px-6">

        {{-- Header Info --}}
        <div class="mb-3 text-center md:text-left">
            <h3 class="text-white font-bold text-sm md:text-base">
                @if ($hasFilter)
                    {{-- TAMPILAN SAAT FILTER AKTIF --}}
                    <span class="text-[#d4af37]">🔍 Hasil Pencarian:</span>
                    @php
                        $filterInfo = [];
                        if ($filterDate) {
                            $filterInfo[] = 'Tanggal: ' . \Carbon\Carbon::parse($filterDate)->format('d M Y');
                        }
                        if ($filterTypeId) {
                            $typeName = $availableTypes->firstWhere('id', $filterTypeId)->name ?? '';
                            if ($typeName) {
                                $filterInfo[] = 'Tipe: ' . $typeName;
                            }
                        }
                    @endphp
                    <span class="text-gray-300">{{ implode(' • ', $filterInfo) }}</span>
                @else
                    {{-- TAMPILAN DEFAULT (HARI INI) --}}
                    <span class="text-[#d4af37]">📅 Hasil Undian Hari Ini</span>
                    <span class="text-gray-400 ml-2 text-xs">
                        ({{ now()->format('d M Y') }})
                    </span>
                @endif
            </h3>
        </div>

        {{-- Filter Form --}}
        <form method="GET" action="{{ route('home') }}"
            class="flex flex-col md:flex-row items-stretch md:items-center gap-2">

            {{-- Filter: Tipe Undian --}}
            <div class="flex-1 md:flex-none">
                <label for="lottery_type_id" class="block text-xs text-gray-400 mb-1 md:hidden">Tipe Undian</label>
                <select name="lottery_type_id" id="lottery_type_id"
                    class="w-full md:w-auto bg-[#1a1c1c] border border-[#2a2c2c] text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#d4af37] transition">
                    <option value=""> Tipo Bola</option>
                    @foreach ($availableTypes as $type)
                        <option value="{{ $type->id }}" {{ $filterTypeId == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter: Tanggal --}}
            <div class="flex-1 md:flex-none">
                <label for="draw_date" class="block text-xs text-gray-400 mb-1 md:hidden">Data</label>
                <select name="draw_date" id="draw_date"
                    class="w-full md:w-auto bg-[#1a1c1c] border border-[#2a2c2c] text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#d4af37] transition">
                    <option value="">Data Hotu Hotu</option>
                    @foreach ($availableDates as $date)
                        <option value="{{ $date }}" {{ $filterDate == $date ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 md:flex-none bg-[#d4af37] hover:bg-[#b8941f] text-[#1a1c1c] font-bold px-4 py-2 rounded-lg transition text-sm">
                    🔍 Buka
                </button>

                @if ($hasFilter)
                    <a href="{{ route('home') }}"
                        class="flex-1 md:flex-none bg-[#2a2c2c] hover:bg-[#3a3c3c] text-white font-bold px-4 py-2 rounded-lg transition text-sm text-center">
                        ✕ Reset
                    </a>
                @endif
            </div>
        </form>

    </div>
</section>

{{-- LATEST RESULTS SECTION --}}
<section class="py-8" id="results">
    <div class="max-w-4xl mx-auto px-6">
        <div class="space-y-4">

            @forelse ($latestResults as $result)
                <x-lottery-card :result="$result" />
            @empty
                <div class="text-center text-gray-500 py-12 bg-[#1a1c1c] rounded-lg border border-[#2a2c2c]">
                    <div class="text-6xl mb-4">
                        @if ($hasFilter)
                            🔍
                        @else
                            Rudal 7984
                        @endif
                    </div>
                    <div class="text-xl font-semibold mb-2 text-white">
                        @if ($hasFilter)
                            La Iha Rezultadu
                        @else
                            Seidauk Iha Rezultadu ba Ohin Loron
                        @endif
                    </div>
                    <div class="text-sm text-gray-400 max-w-md mx-auto">
                        @if ($hasFilter)
                            La iha rezultadu sorteiu ba filtru ne'ebé hili
                            <br>
                            <a href="{{ route('home') }}" class="text-[#d4af37] hover:underline mt-2 inline-block">
                                ← Fila ba rezultadu ohin loron
                            </a>
                        @else
                            Rezultadu sorteiu ba ohin loron ({{ now()->format('d M Y') }}) Sedauk Iha.
                            <br>
                            <span class="text-gray-500">
                                Favor verifica fali depois oras sorteiu nian.
                            </span>
                        @endif
                    </div>
                </div>
            @endforelse

        </div>
    </div>
</section>
