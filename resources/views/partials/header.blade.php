<header class="sticky top-0 z-50 bg-[#121414]/80 backdrop-blur border-b border-white/10">
    <div class="max-w-7xl mx-auto flex justify-between items-center h-20 px-6">

        {{-- Logo - Kembali ke Home --}}
        <a href="{{ route('home') }}" class="font-bold text-xl text-[#d4af37] hover:text-[#e5c158] transition">
            RUDAL 7984
        </a>

        {{-- Navigation --}}
        <nav class="hidden md:flex gap-8 text-sm font-bold tracking-widest">
            {{-- Menu Lottery: Arahkan ke Home dan scroll ke section results --}}
            <a href="{{ route('home') }}#results" class="hover:text-[#d4af37] transition">Lottery</a>

            <a href="{{ route('properties.index') }}" class="hover:text-[#d4af37] transition">Properties</a>
            <a href="{{ route('divisions.index') }}" class="hover:text-[#d4af37] transition">Divisions</a>
            <a href="{{ route('social.index') }}" class="hover:text-[#d4af37] transition">Social</a>
        </nav>

        {{-- Contact Button --}}
        <a href="{{ route('contact') }}"
            class="button-gold px-5 py-2 rounded text-black font-bold gold-glow hover:opacity-90 transition">
            Contact
        </a>

    </div>
</header>
