@extends('layouts.frontend')

@section('title', 'Live Streaming - RUDAL 7984')

@section('content')

    {{-- Hero Section --}}
    <section class="bg-gradient-to-r from-red-700 via-red-600 to-yellow-600 py-6">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-white text-3xl md:text-4xl font-bold flex items-center gap-3">
                        📺 Live Streaming
                    </h1>
                    <p class="text-white/90 mt-1 text-sm md:text-base">
                        Haree diretamente prosesu sorteiu bola iha tempu real
                    </p>
                </div>
                @if ($currentLive)
                    <div
                        class="hidden md:flex items-center gap-2 bg-red-900/50 px-4 py-2 rounded-full border-2 border-red-400 animate-pulse">
                        <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                        <span class="text-white font-bold">LIVE</span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-6 py-8">

        @if ($currentLive)
            {{-- LIVE STREAM PLAYER - CENTERED & NARROWER --}}
            <div class="max-w-5xl mx-auto"> {{-- ⭐ LEBIH RAMPING & CENTERED --}}

                {{-- Main Player --}}
                <div class="bg-[#1a1c1c] rounded-lg overflow-hidden shadow-2xl border border-[#2a2c2c]">

                    {{-- Player Header --}}
                    <div class="bg-[#121414] px-4 py-3 border-b border-[#2a2c2c] flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-2 bg-red-600 px-3 py-1 rounded-full animate-pulse">
                                <span class="w-2 h-2 bg-white rounded-full"></span>
                                <span class="text-white text-xs font-bold">LIVE</span>
                            </div>
                            <h2 class="text-white font-bold text-lg truncate">
                                {{ $currentLive->title }}
                            </h2>
                        </div>
                    </div>

                    {{-- YouTube Embed --}}
                    <div class="relative w-full" style="padding-top: 56.25%;">
                        <iframe class="absolute top-0 left-0 w-full h-full" src="{{ $currentLive->embed_url }}"
                            title="{{ $currentLive->title }}" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                        </iframe>
                    </div>

                    {{-- Info Bar --}}
                    <div class="p-4 bg-[#121414] border-t border-[#2a2c2c]">
                        @if ($currentLive->description)
                            <p class="text-gray-300 text-sm mb-3">
                                {{ $currentLive->description }}
                            </p>
                        @endif

                        <div class="flex flex-wrap gap-4 text-xs text-gray-400">
                            @if ($currentLive->scheduled_start)
                                <div class="flex items-center gap-1">
                                    <span>📅</span>
                                    <span>Mulai: {{ $currentLive->scheduled_start->format('d M Y, H:i') }}</span>
                                </div>
                            @endif
                            @if ($currentLive->scheduled_end)
                                <div class="flex items-center gap-1">
                                    <span>⏱️</span>
                                    <span>Selesai: {{ $currentLive->scheduled_end->format('d M Y, H:i') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Info Tambahan --}}
                <div
                    class="mt-4 bg-gradient-to-r from-amber-900/30 to-yellow-900/30 border border-amber-700/50 rounded-lg p-4">
                    <div class="flex items-start gap-3">
                        <span class="text-2xl">💡</span>
                        <div>
                            <h3 class="text-amber-300 font-bold mb-1">Tips Hodi Assiste</h3>
                            <ul class="text-white-300 text-sm space-y-1">
                                <li>• Asigura katak koneksaun internet estavel atu streaming lao lalais no di'ak</li>
                                <li>• Klik ikone fullscreen atu hetan esperiénsia visualizasaun ne'ebé di'ak liu</li>
                                <li>• Transmisaun direta (live stream) sei hahú automaticamente tuir oráriu ne'ebé determina
                                    ona</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SIDEBAR - DI BAWAH VIDEO --}}
            <div class="max-w-5xl mx-auto mt-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- Jadwal Mendatang --}}
                    @if ($upcomingStreams->count() > 0)
                        <div class="bg-[#1a1c1c] rounded-lg border border-[#2a2c2c] overflow-hidden">
                            <div class="bg-[#121414] px-4 py-3 border-b border-[#2a2c2c]">
                                <h3 class="text-[#d4af37] font-bold flex items-center gap-2">
                                    📅 Jadwal Live Mendatang
                                </h3>
                            </div>
                            <div class="divide-y divide-[#2a2c2c]">
                                @foreach ($upcomingStreams as $stream)
                                    <div class="p-3 hover:bg-[#121414] transition">
                                        <div class="text-white font-semibold text-sm mb-1">
                                            {{ $stream->title }}
                                        </div>
                                        @if ($stream->scheduled_start)
                                            <div class="text-gray-400 text-xs flex items-center gap-1">
                                                <span>🕐</span>
                                                <span>{{ $stream->scheduled_start->format('d M Y, H:i') }}</span>
                                            </div>
                                        @endif
                                        @if ($stream->description)
                                            <p class="text-gray-500 text-xs mt-1 line-clamp-2">
                                                {{ $stream->description }}
                                            </p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Riwayat Live --}}
                    @if ($pastStreams->count() > 0)
                        <div class="bg-[#1a1c1c] rounded-lg border border-[#2a2c2c] overflow-hidden">
                            <div class="bg-[#121414] px-4 py-3 border-b border-[#2a2c2c]">
                                <h3 class="text-gray-400 font-bold flex items-center gap-2">
                                    📼 Riwayat Live
                                </h3>
                            </div>
                            <div class="divide-y divide-[#2a2c2c]">
                                @foreach ($pastStreams as $stream)
                                    <a href="{{ $stream->youtube_url }}" target="_blank"
                                        class="block p-3 hover:bg-[#121414] transition">
                                        <div class="text-white font-semibold text-sm mb-1">
                                            {{ $stream->title }}
                                        </div>
                                        <div class="text-gray-400 text-xs flex items-center gap-1">
                                            <span>✓</span>
                                            <span>Selesai: {{ $stream->scheduled_end?->format('d M Y') ?? 'N/A' }}</span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        @else
            {{-- OFFLINE STATE --}}
            <div class="bg-[#1a1c1c] rounded-lg border border-[#2a2c2c] p-12 text-center">
                <div class="text-6xl mb-4">📺</div>
                <h2 class="text-white text-2xl font-bold mb-2">
                    Live Stream Sedang Tidak Aktif
                </h2>
                <p class="text-gray-400 max-w-md mx-auto mb-6">
                    Saat ini belum ada live streaming yang aktif.
                    Silakan cek kembali nanti sesuai jadwal undian.
                </p>

                @if ($upcomingStreams->count() > 0)
                    <div class="bg-[#121414] rounded-lg p-6 max-w-md mx-auto border border-[#2a2c2c]">
                        <h3 class="text-[#d4af37] font-bold mb-3 flex items-center justify-center gap-2">
                            📅 Jadwal Live Berikutnya
                        </h3>
                        <div class="space-y-3">
                            @foreach ($upcomingStreams->take(3) as $stream)
                                <div class="text-left">
                                    <div class="text-white font-semibold text-sm">
                                        {{ $stream->title }}
                                    </div>
                                    @if ($stream->scheduled_start)
                                        <div class="text-gray-400 text-xs">
                                            🕐 {{ $stream->scheduled_start->format('d M Y, H:i') }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif

    </div>

@endsection
