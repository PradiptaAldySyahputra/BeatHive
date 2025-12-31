<?php

namespace App\Http\Controllers;

use App\Models\Track;
use App\Models\User;
use App\Models\Order;
use App\Models\SoundEffect;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = (int) $user->role;
        $userId = $user->id;

        // =================================================================
        // 1. ADMIN DASHBOARD
        // =================================================================
        if ($role === 1) {
            $kpi = [
                'users'        => User::count(),
                'total_assets' => Track::count() + SoundEffect::count(),
                'revenue'      => Order::where('status', 'success')->sum('amount'),
                'pending'      => Track::where('is_published', 0)->count() + SoundEffect::where('is_active', 0)->count()
            ];

            $chartUsers  = $this->getMonthlyStats(User::class);
            $chartTracks = $this->getMonthlyStats(Track::class);
            $chartSFX    = $this->getMonthlyStats(SoundEffect::class);
            $chartRevenue = $this->getMonthlySum(Order::class, 'amount', ['status' => 'success']);

            $recentOrders = Order::with('user')->where('status', 'success')->latest()->limit(5)->get();

            // Recent Uploads Logic
            $rTracks = Track::with(['genre', 'user'])->latest()->limit(3)->get()
                ->map(fn($i) => (object)[
                    'title' => $i->title, 'type' => 'Music', 'uploader' => $i->user->name ?? 'Unknown',
                    'date' => $i->created_at, 'status' => $i->is_published ? 'Live' : 'Draft', 'img' => $i->cover_art
                ]);
            
            $rSFX = SoundEffect::with('author')->latest()->limit(3)->get()
                ->map(fn($i) => (object)[
                    'title' => $i->title, 'type' => 'SFX', 'uploader' => $i->author->name ?? 'Unknown',
                    'date' => $i->created_at, 'status' => $i->is_active ? 'Live' : 'Draft', 'img' => null
                ]);

            $recentUploads = $rTracks->merge($rSFX)->sortByDesc('date')->take(5);
            $chartGenre = $this->getTopGenres();
            $topArtists = Track::select('artist', DB::raw('COUNT(*) as total'))->groupBy('artist')->orderByDesc('total')->limit(5)->get();

            return view('dashboard.admin', compact(
                'kpi', 'chartUsers', 'chartTracks', 'chartSFX', 'chartRevenue', 
                'recentOrders', 'recentUploads', 'topArtists', 'chartGenre'
            ));
        }

        // =================================================================
        // 2. AUTHOR DASHBOARD
        // =================================================================
        if ($role === 2) {
            $trackCol = 'user_id'; 
            $sfxCol   = 'creator_user_id';

            $myTracksCount = Track::where($trackCol, $userId)->count();
            $mySFXCount    = SoundEffect::where($sfxCol, $userId)->count();
            
            $sfxStats = DB::table('sound_effects')->where($sfxCol, $userId)
                ->selectRaw('SUM(play_count) as plays, SUM(download_count) as downloads')->first();
            $totalInteractions = ($sfxStats->plays ?? 0) + ($sfxStats->downloads ?? 0);
            
            $myRevenue = 0; // Placeholder

            $chartMyTracks = $this->getMonthlyStats(Track::class, $userId, $trackCol);
            $chartMySFX    = $this->getMonthlyStats(SoundEffect::class, $userId, $sfxCol);
            
            $totalUploadsSeries = [];
            foreach($chartMyTracks['series'] as $key => $val) {
                $totalUploadsSeries[] = $val + ($chartMySFX['series'][$key] ?? 0);
            }

            $chartProductivity = [ 'labels' => $chartMyTracks['labels'], 'series' => $totalUploadsSeries ];
            $chartMyEarnings   = [ 'labels' => $chartMyTracks['labels'], 'series' => array_fill(0, 12, 0) ];

            // Recent Lists
            $myRTracks = Track::where($trackCol, $userId)->with('genre')->latest()->limit(3)->get()
                ->map(fn($i) => (object)[
                    'title' => $i->title, 'type' => 'Music', 'price_display' => $i->price_idr ? 'IDR '.number_format($i->price_idr) : 'Free',
                    'date' => $i->created_at, 'status' => $i->is_published ? 'Live' : 'Draft', 'genre' => $i->genre->name ?? '-'
                ]);

            $myRSFX = SoundEffect::where($sfxCol, $userId)->latest()->limit(3)->get()
                ->map(fn($i) => (object)[
                    'title' => $i->title, 'type' => 'SFX', 'price_display' => 'Free',
                    'date' => $i->created_at, 'status' => $i->is_active ? 'Live' : 'Draft', 'genre' => 'Sound FX'
                ]);

            $recentUploads = $myRTracks->toBase()->merge($myRSFX)->sortByDesc('date')->take(5);

            $myDrafts = Track::where($trackCol, $userId)->where('is_published', 0)->count() 
                        + SoundEffect::where($sfxCol, $userId)->where('is_active', 0)->count();
            $myPublished = ($myTracksCount + $mySFXCount) - $myDrafts;

            $statusDistribution = [
                'series' => [$myPublished, $myDrafts],
                'labels' => ['Published', 'Drafts']
            ];

            return view('dashboard.author', compact(
                'myTracksCount', 'mySFXCount', 'totalInteractions', 'myRevenue',
                'chartProductivity', 'chartMyEarnings', 'recentUploads', 'statusDistribution'
            ));
        }

        abort(403);
    }

    private function getMonthlyStats($modelClass, $userId = null, $userCol = 'user_id') {
        $start = Carbon::now()->startOfMonth()->subMonths(11);
        $query = (class_exists($modelClass) && is_subclass_of($modelClass, 'Illuminate\Database\Eloquent\Model')) 
            ? $modelClass::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as ym, COUNT(*) as c') 
            : DB::table($modelClass)->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as ym, COUNT(*) as c');
        
        $query->where('created_at', '>=', $start);
        if ($userId) $query->where($userCol, $userId);
        
        $data = $query->groupBy('ym')->pluck('c', 'ym')->all();
        return $this->fillChartData($start, $data);
    }

    private function getMonthlySum($modelClass, $sumCol, $conditions = []) {
        $start = Carbon::now()->startOfMonth()->subMonths(11);
        $query = $modelClass::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as ym, SUM(' . $sumCol . ') as s')->where('created_at', '>=', $start);
        foreach ($conditions as $k => $v) $query->where($k, $v);
        $data = $query->groupBy('ym')->pluck('s', 'ym')->all();
        return $this->fillChartData($start, $data);
    }

    private function fillChartData($start, $data) {
        $labels = []; $series = [];
        for ($i = 0; $i < 12; $i++) {
            $d = (clone $start)->addMonths($i);
            $ym = $d->format('Y-m');
            $labels[] = $d->translatedFormat('M');
            $series[] = $data[$ym] ?? 0;
        }
        return ['labels' => $labels, 'series' => $series];
    }

    private function getTopGenres() {
        try {
            $data = Track::select('genres.name', DB::raw('COUNT(tracks.id) as total'))
                ->join('genres', 'genres.id', '=', 'tracks.genre_id')
                ->groupBy('genres.name')->orderByDesc('total')->limit(5)->get();
            return ['labels' => $data->pluck('name'), 'series' => $data->pluck('total')];
        } catch (\Exception $e) { return ['labels' => [], 'series' => []]; }
    }
}