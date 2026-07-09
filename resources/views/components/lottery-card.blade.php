<div class="bg-[#1a1c1c] border border-[#2a2c2c] rounded-lg overflow-hidden shadow-lg">

    {{-- Card Header --}}
    <div class="bg-[#121414] px-4 py-3 border-b border-[#2a2c2c]">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="text-[#d4af37] font-bold text-lg">
                    {{ $result->type->name ?? 'Lottery' }}
                </div>
                <span class="px-2 py-0.5 bg-[#2a2c2c] rounded text-xs text-gray-300">
                    {{ $result->formatted_draw_date }}
                    @if ($result->draw_time)
                        • {{ $result->formatted_draw_time }}
                    @endif
                </span>
            </div>
            <span class="text-xs text-gray-400 font-mono">
                #{{ $result->period_number ?? '-' }}
            </span>
        </div>
    </div>

    {{-- Card Content --}}
    <div class="p-4 bg-[#1a1c1c]">

        {{-- BOLA TOLU --}}
        @if ($result->is_bola_tolu)
            <div class="space-y-2">
                @foreach ($result->bola_tolu_numbers as $number)
                    <div
                        class="flex justify-between items-center bg-[#121414] rounded px-4 py-2 border border-[#2a2c2c]">
                        <span class="text-gray-300 text-sm font-medium">{{ $number->category_label }}</span>
                        <span class="text-[#d4af37] font-bold text-xl tracking-wider font-mono">
                            {{-- ✅ Pakai digit_length dinamis --}}
                            {{ str_pad($number->number_value, $result->digit_length, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            {{-- BEDFORD / BOLA LIMA --}}
            <div class="space-y-5">

                {{-- Main Balls (Bola I, II, III, IV, V) --}}
                @if ($result->main_balls->count() > 0)
                    <div class="space-y-2">
                        @foreach ($result->main_balls as $index => $ball)
                            <div
                                class="flex justify-between items-center bg-[#121414] rounded px-4 py-2 border border-[#2a2c2c]">
                                <span class="text-gray-300 text-sm font-medium">Bola
                                    {{ ['I', 'II', 'III', 'IV', 'V'][$index] ?? '-' }}</span>
                                <span class="text-[#d4af37] font-bold text-xl tracking-wider font-mono">
                                    {{-- ✅ Pakai digit_length dinamis --}}
                                    {{ str_pad($ball->number_value, $result->digit_length, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Hiburan I --}}
                @php $hib1 = $result->hiburan_one; @endphp
                @if ($hib1->count() > 0)
                    <div class="bg-[#121414] rounded-lg p-4 border border-[#2a2c2c]">
                        <div
                            class="text-center text-gray-400 text-xs uppercase mb-3 font-bold tracking-widest border-b border-[#2a2c2c] pb-2">
                            Hiburan I ({{ $hib1->count() }} Nomor)
                        </div>
                        <div class="grid grid-cols-5 gap-2">
                            {{-- ✅ TAMBAHKAN ->reverse() DI SINI --}}
                            @foreach ($hib1->reverse() as $number)
                                <div
                                    class="bg-[#1a1c1c] rounded py-2 text-center border border-[#2a2c2c] hover:border-[#d4af37] transition">
                                    <span
                                        class="text-[#d4af37] font-bold text-sm md:text-base tracking-wider font-mono">
                                        {{-- ✅ Pakai digit_length dinamis --}}
                                        {{ str_pad($number->number_value, $result->digit_length, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Hiburan II --}}
                @php $hib2 = $result->hiburan_two; @endphp
                @if ($hib2->count() > 0)
                    <div class="bg-[#121414] rounded-lg p-4 border border-[#2a2c2c]">
                        <div
                            class="text-center text-gray-400 text-xs uppercase mb-3 font-bold tracking-widest border-b border-[#2a2c2c] pb-2">
                            Hiburan II ({{ $hib2->count() }} Nomor)
                        </div>
                        <div class="grid grid-cols-5 gap-2">
                            {{-- ✅ TAMBAHKAN ->reverse() DI SINI --}}
                            @foreach ($hib2->reverse() as $number)
                                <div
                                    class="bg-[#1a1c1c] rounded py-2 text-center border border-[#2a2c2c] hover:border-[#d4af37] transition">
                                    <span
                                        class="text-[#d4af37] font-bold text-sm md:text-base tracking-wider font-mono">
                                        {{-- ✅ Pakai digit_length dinamis --}}
                                        {{ str_pad($number->number_value, $result->digit_length, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        @endif

    </div>
</div>
