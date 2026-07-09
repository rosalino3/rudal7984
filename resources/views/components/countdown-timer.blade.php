{{-- resources/views/components/countdown-timer.blade.php --}}

@if (isset($draws) && is_array($draws) && count($draws) > 0)
    <section class="py-8 bg-gradient-to-r from-[#d4af37] to-[#b8941f]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-6">
                <h2 class="text-[#1a1c1c] font-bold text-2xl">
                    Orario Sorteio ba Loron Ohin
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($draws as $index => $draw)
                    <div class="bg-[#1a1c1c] rounded-lg p-6 text-center shadow-lg">

                        {{-- Badge Nomor Urut --}}
                        <div
                            class="inline-block bg-[#d4af37] text-[#1a1c1c] text-xs font-bold px-3 py-1 rounded-full mb-3">
                            #{{ $index + 1 }} TERDEKAT
                        </div>

                        {{-- Nama Jenis Undian --}}
                        <div class="text-[#d4af37] font-bold text-xl mb-2">
                            {{ $draw['type']->name ?? 'Lottery' }}
                        </div>

                        {{-- Tanggal & Waktu --}}
                        <div class="text-gray-300 text-sm mb-4">
                            <div class="font-semibold">
                                {{ \Carbon\Carbon::parse($draw['scheduled_date'])->format('d M Y') }}
                            </div>
                            <div class="text-[#d4af37] mt-1 font-semibold text-lg">
                                ⏰ {{ substr($draw['scheduled_time'], 0, 5) }}
                            </div>
                        </div>

                        {{-- Status / Countdown --}}
                        @if ($draw['has_result'] ?? false)
                            {{-- Sudah Ada Hasil --}}
                            <div class="bg-green-900/50 border border-green-500 rounded-lg p-4">
                                <div class="text-green-400 font-bold text-lg mb-1">
                                    ✅ Selesai
                                </div>
                                <div class="text-green-300 text-sm">
                                    Hasil sudah keluar
                                </div>
                            </div>
                        @elseif ($draw['is_past'] ?? false)
                            {{-- Waktu Lewat Tapi Belum Ada Hasil --}}
                            <div class="bg-yellow-900/50 border border-yellow-500 rounded-lg p-4">
                                <div class="text-yellow-400 font-bold text-lg mb-1">
                                    ⏳ Menunggu Hasil
                                </div>
                                <div class="text-yellow-300 text-sm">
                                    Admin sedang input hasil
                                </div>
                            </div>
                        @else
                            {{-- Countdown Aktif --}}
                            <div class="flex justify-center gap-2" x-data="countdown({{ $draw['countdown']['total_seconds'] ?? 0 }})" x-init="start()">

                                <div class="bg-[#121414] rounded px-3 py-2 min-w-[60px]">
                                    <div class="text-2xl font-bold text-[#d4af37]" x-text="pad(days)">00</div>
                                    <div class="text-xs text-gray-400">Hari</div>
                                </div>

                                <div class="bg-[#121414] rounded px-3 py-2 min-w-[60px]">
                                    <div class="text-2xl font-bold text-[#d4af37]" x-text="pad(hours)">00</div>
                                    <div class="text-xs text-gray-400">Jam</div>
                                </div>

                                <div class="bg-[#121414] rounded px-3 py-2 min-w-[60px]">
                                    <div class="text-2xl font-bold text-[#d4af37]" x-text="pad(minutes)">00</div>
                                    <div class="text-xs text-gray-400">Menit</div>
                                </div>

                                <div class="bg-[#121414] rounded px-3 py-2 min-w-[60px]">
                                    <div class="text-2xl font-bold text-[#d4af37]" x-text="pad(seconds)">00</div>
                                    <div class="text-xs text-gray-400">Detik</div>
                                </div>
                            </div>
                        @endif

                        @if (!empty($draw['notes']))
                            <div class="mt-3 text-xs text-gray-400 italic border-t border-[#2a2c2c] pt-3">
                                {{ Str::limit($draw['notes'], 50) }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('countdown', (totalSeconds) => ({
                days: 0,
                hours: 0,
                minutes: 0,
                seconds: 0,
                totalSeconds: totalSeconds,
                timer: null,

                init() {
                    this.update();
                    this.timer = setInterval(() => {
                        if (this.totalSeconds > 0) {
                            this.totalSeconds--;
                            this.update();
                        } else {
                            clearInterval(this.timer);
                        }
                    }, 1000);
                },

                update() {
                    this.days = Math.floor(this.totalSeconds / 86400);
                    this.hours = Math.floor((this.totalSeconds % 86400) / 3600);
                    this.minutes = Math.floor((this.totalSeconds % 3600) / 60);
                    this.seconds = this.totalSeconds % 60;
                },

                pad(num) {
                    return String(num).padStart(2, '0');
                },

                destroy() {
                    if (this.timer) {
                        clearInterval(this.timer);
                    }
                }
            }));
        });
    </script>
@else
    <section class="py-8 bg-gradient-to-r from-gray-700 to-gray-600">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="text-6xl mb-4">📅</div>
            <h2 class="text-white font-bold text-xl mb-2">
                Orario Sorteio Tuir mai
            </h2>
            <p class="text-gray-300 text-sm">
                Orario Sei Publika tuir mai
            </p>
        </div>
    </section>
@endif
