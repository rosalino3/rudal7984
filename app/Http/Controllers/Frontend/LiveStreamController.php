<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\LiveStream;

class LiveStreamController extends Controller
{
    public function index()
    {
        // Ambil live stream yang aktif
        $currentLive = LiveStream::currentlyLive()->first();
        
        // Ambil semua live stream aktif untuk sidebar/history
        $upcomingStreams = LiveStream::active()
            ->where('scheduled_start', '>', now())
            ->orderBy('scheduled_start')
            ->limit(5)
            ->get();

        $pastStreams = LiveStream::active()
            ->where('scheduled_end', '<', now())
            ->orderBy('scheduled_end', 'desc')
            ->limit(5)
            ->get();

        return view('pages.live', compact('currentLive', 'upcomingStreams', 'pastStreams'));
    }
}