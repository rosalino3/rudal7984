{{-- resources/views/sections/home/hero.blade.php --}}

{{-- HERO SECTION --}}
<section class="bg-gradient-to-r from-[#121414] to-[#1a1c1c] py-12 border-b border-[#2a2c2c]">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-[#d4af37] mb-4">
            🎲 RUDAL 7984
        </h1>
        <p class="text-gray-300 text-lg md:text-xl">
            Rezultadu Sorteiu Lotaria iha Timor-Leste
        </p>
        <div class="mt-6 flex flex-wrap justify-center gap-3 md:gap-4">
            <a href="#results"
                class="bg-[#d4af37] hover:bg-[#b8941f] text-[#1a1c1c] font-bold px-6 py-3 rounded-lg transition">
                Hare Rezultado
            </a>
            <a href="{{ route('home') }}"
                class="bg-[#2a2c2c] hover:bg-[#3a3c3c] text-white font-bold px-6 py-3 rounded-lg transition">
                Statistik
            </a>
            {{-- ⭐ TOMBOL LIVE HERE --}}
            <a href="{{ route('live') }}"
                class="relative bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold px-6 py-3 rounded-lg transition shadow-lg shadow-red-900/50 flex items-center gap-2 group">
                {{-- Indikator LIVE berkedip --}}
                <span class="relative flex h-3 w-3">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-white"></span>
                </span>
                <span>📺 Live Iha Ne'e</span>
            </a>
        </div>
    </div>
</section>
