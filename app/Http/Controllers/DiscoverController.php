<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Support\Facades\Auth;

class DiscoverController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get tracks for display
        $tracks = Track::with('genre')
            ->where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();
        
        // Get total tracks count
        $totalTracks = Track::where('is_published', true)->count();
        
        return view('discover', [
            'user' => $user,
            'tracks' => $tracks,
            'totalTracks' => $totalTracks,
        ]);
    }
}