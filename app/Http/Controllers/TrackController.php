<?php

namespace App\Http\Controllers;

use App\Models\Track;
use App\Models\Genre;
use App\Models\SoundLicense;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class TrackController extends Controller
{
    // ... index, create, show, edit (sama seperti sebelumnya) ...

    public function index(Request $request)
    {
        $q = $request->query('q');
        $genreId = $request->query('genre');
        $published = $request->query('published');
        $perPage = $request->query('per_page', 10);

        $query = Track::with('genre')->latest();

        if ($q) {
            $query->where(function($s) use ($q) {
                $s->where('title', 'like', "%$q%")
                  ->orWhere('artist', 'like', "%$q%")
                  ->orWhere('tags', 'like', "%$q%");
            });
        }
        if ($genreId) $query->where('genre_id', $genreId);
        if ($published !== null && $published !== '') $query->where('is_published', $published);

        $tracks = $query->paginate($perPage)->withQueryString();
        $genres = Genre::orderBy('name')->get();

        return view('tracks.index', compact('tracks', 'genres', 'q', 'genreId', 'published', 'perPage'));
    }

    public function create()
    {
        $genres = Genre::orderBy('name')->get();
        return view('tracks.create', compact('genres'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Format Disamakan dengan Sound Effect
        $request->validate([
            'title'       => 'required|string|max:255',
            'artist'      => 'required|string|max:255',
            'genre_id'    => 'required|exists:genres,id',
            // Sekarang support banyak format (WAV, MP3, OGG, FLAC, AIFF)
            'bundle_file' => 'required|mimes:wav,mp3,ogg,flac,aiff|max:51200', // Max 50MB
            'cover_path'  => 'nullable|image|max:5120',
        ]);

        DB::beginTransaction();
        try {
            $slug = Str::slug($request->title) . '-' . Str::random(6);
            $datePath = date('Y/m');
            
            // Setup Folder
            $pathBundles  = "tracks/bundles/{$datePath}";
            $pathPreviews = "tracks/previews/{$datePath}";
            $pathCovers   = "tracks/covers/{$datePath}";

            Storage::disk('public')->makeDirectory($pathBundles);
            Storage::disk('public')->makeDirectory($pathPreviews);
            if($request->hasFile('cover_path')) Storage::disk('public')->makeDirectory($pathCovers);

            // 2. Simpan File Utama (Master File)
            $file = $request->file('bundle_file');
            $ext  = $file->getClientOriginalExtension();
            $bundleName = "{$slug}.{$ext}";
            
            // Simpan ke storage
            $bundlePath = Storage::disk('public')->putFileAs($pathBundles, $file, $bundleName);
            $absolutePath = Storage::disk('public')->path($bundlePath);

            // 3. Generate Preview MP3 (Apapun inputnya, output preview tetap MP3)
            $previewName = "{$slug}_preview.mp3";
            $previewRel  = "{$pathPreviews}/{$previewName}";
            $previewAbs  = Storage::disk('public')->path($previewRel);
            
            // Command FFMPEG: Convert input -> MP3 128k
            shell_exec("ffmpeg -y -i " . escapeshellarg($absolutePath) . " -c:a libmp3lame -b:a 128k -ac 2 -ar 44100 " . escapeshellarg($previewAbs) . " 2>&1");
            
            // 4. Analisis Metadata (Durasi, BPM, Key)
            $duration = 0;
            $detectedBpm = null;
            $detectedKey = null;

            // Ambil semua info format & tags dalam bentuk JSON
            $jsonMeta = shell_exec("ffprobe -v quiet -print_format json -show_format -show_streams " . escapeshellarg($absolutePath));
            $metaData = json_decode($jsonMeta, true);

            // A. Ambil Durasi
            if (isset($metaData['format']['duration'])) {
                $duration = (float) $metaData['format']['duration'];
            }

            // B. Coba Ambil BPM & Key dari ID3 Tags (Jika User Kosongkan Input)
            // FFprobe membaca tags seperti 'TBPM', 'TKEY', 'bpm', 'initial_key'
            $tags = $metaData['format']['tags'] ?? [];
            
            // Cek BPM di tags
            if (isset($tags['TBPM'])) $detectedBpm = (int)$tags['TBPM'];
            elseif (isset($tags['bpm'])) $detectedBpm = (int)$tags['bpm'];

            // Cek Key di tags
            if (isset($tags['TKEY'])) $detectedKey = $tags['TKEY'];
            elseif (isset($tags['initial_key'])) $detectedKey = $tags['initial_key'];
            elseif (isset($tags['key'])) $detectedKey = $tags['key'];

            // Prioritas: Input User > Metadata Otomatis
            $finalBpm = $request->filled('bpm') ? $request->bpm : $detectedBpm;
            $finalKey = $request->filled('musical_key') ? $request->musical_key : $detectedKey;

            // 5. Simpan Cover
            $coverPath = null;
            if ($request->hasFile('cover_path')) {
                $coverPath = $request->file('cover_path')->store($pathCovers, 'public');
            }

            // 6. Simpan DB
            Track::create([
                'user_id'          => Auth::id() ?? 1,
                'genre_id'         => $request->genre_id,
                'title'            => $request->title,
                'slug'             => $slug,
                'artist'           => $request->artist,
                'bpm'              => $finalBpm, // Simpan hasil deteksi/input
                'musical_key'      => $finalKey, // Simpan hasil deteksi/input
                'mood'             => $request->mood,
                'tags'             => $request->tags,
                'description'      => $request->description,
                'duration_seconds' => $duration,
                'is_published'     => $request->boolean('is_published'),
                
                'bundle_path'      => $bundlePath,
                'preview_path'     => $previewRel,
                'cover_path'       => $coverPath,
                
                'release_date'     => $request->release_date ?? now(),
            ]);

            DB::commit();
            
            // Pesan sukses dengan info tambahan
            $msg = 'Track uploaded successfully!';
            if(!$request->filled('bpm') && $detectedBpm) $msg .= " (Auto-detected BPM: $detectedBpm)";
            
            return redirect()->route('tracks.index')->with('success', $msg);

        } catch (\Throwable $e) {
            DB::rollBack();
            if(isset($bundlePath)) Storage::disk('public')->delete($bundlePath);
            return back()->withInput()->withErrors(['msg' => $e->getMessage()]);
        }
    }

    public function show(Track $track)
    {
        $track->load('genre');
        $licenses = SoundLicense::orderBy('sort_order', 'asc')->get();
        return view('tracks.show', compact('track', 'licenses'));
    }

    public function edit(Track $track)
    {
        $genres = Genre::orderBy('name')->get();
        return view('tracks.edit', compact('track', 'genres'));
    }

    public function update(Request $request, Track $track)
    {
        // Update validasi juga: izinkan format lain
        $request->validate([
            'title'       => 'required|string|max:255',
            'artist'      => 'required|string|max:255',
            'genre_id'    => 'required|exists:genres,id',
            'bundle_file' => 'nullable|mimes:wav,mp3,ogg,flac,aiff|max:51200',
            'cover_path'  => 'nullable|image|max:5120',
        ]);

        $data = $request->only(['title', 'artist', 'genre_id', 'bpm', 'musical_key', 'mood', 'tags', 'description', 'release_date', 'is_published']);

        DB::beginTransaction();
        try {
            // Logic Ganti Audio (Copy dari Store, sesuaikan delete)
            if ($request->hasFile('bundle_file')) {
                if ($track->bundle_path) Storage::disk('public')->delete($track->bundle_path);
                if ($track->preview_path) Storage::disk('public')->delete($track->preview_path);

                $datePath = date('Y/m');
                $file = $request->file('bundle_file');
                $ext = $file->getClientOriginalExtension();
                $bundleName = "{$track->slug}_v".time().".{$ext}";
                
                $pathBundles  = "tracks/bundles/{$datePath}";
                $pathPreviews = "tracks/previews/{$datePath}";
                Storage::disk('public')->makeDirectory($pathBundles);
                Storage::disk('public')->makeDirectory($pathPreviews);

                $bundlePath = Storage::disk('public')->putFileAs($pathBundles, $file, $bundleName);
                $absolutePath = Storage::disk('public')->path($bundlePath);

                $previewName = "{$track->slug}_preview_v".time().".mp3";
                $previewRel = "{$pathPreviews}/{$previewName}";
                $previewAbs = Storage::disk('public')->path($previewRel);
                
                shell_exec("ffmpeg -y -i " . escapeshellarg($absolutePath) . " -c:a libmp3lame -b:a 128k -ac 2 -ar 44100 " . escapeshellarg($previewAbs) . " 2>&1");

                // Update Durasi & Coba baca Metadata lagi
                $jsonMeta = shell_exec("ffprobe -v quiet -print_format json -show_format " . escapeshellarg($absolutePath));
                $metaData = json_decode($jsonMeta, true);
                
                if (isset($metaData['format']['duration'])) {
                    $data['duration_seconds'] = (float) $metaData['format']['duration'];
                }

                // Cek tags jika user tidak input manual di update form
                $tags = $metaData['format']['tags'] ?? [];
                if(!$request->filled('bpm')) {
                    if (isset($tags['TBPM'])) $data['bpm'] = (int)$tags['TBPM'];
                    elseif (isset($tags['bpm'])) $data['bpm'] = (int)$tags['bpm'];
                }
                if(!$request->filled('musical_key')) {
                    if (isset($tags['TKEY'])) $data['musical_key'] = $tags['TKEY'];
                    elseif (isset($tags['initial_key'])) $data['musical_key'] = $tags['initial_key'];
                }

                $data['bundle_path'] = $bundlePath;
                $data['preview_path'] = $previewRel;
            }

            if ($request->hasFile('cover_path')) {
                if ($track->cover_path) Storage::disk('public')->delete($track->cover_path);
                $pathCovers = "tracks/covers/" . date('Y/m');
                $data['cover_path'] = $request->file('cover_path')->store($pathCovers, 'public');
            }

            $track->update($data);
            DB::commit();
            return redirect()->route('tracks.index')->with('success', 'Track updated successfully!');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['msg' => 'Update failed: ' . $e->getMessage()]);
        }
    }

    public function destroy(Track $track)
    {
        if ($track->bundle_path) Storage::disk('public')->delete($track->bundle_path);
        if ($track->preview_path) Storage::disk('public')->delete($track->preview_path);
        if ($track->cover_path) Storage::disk('public')->delete($track->cover_path);
        $track->delete();
        return redirect()->route('tracks.index')->with('success', 'Track deleted.');
    }

    public function publish(Track $track)
    {
        $track->is_published = !$track->is_published;
        $track->save();
        
        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_published' => (bool)$track->is_published
            ]);
        }
        return back()->with('success', 'Status changed.');
    }
    
    public function bulkImport() { return view('tracks.bulk'); }
    public function bulkImportStore() { return back(); }
    public function download() { return back(); }
    public function search(Request $request) {
        $q = $request->q;
        $data = Track::where('title', 'like', "%$q%")->limit(10)->get(['id', 'title', 'artist']);
        return response()->json($data);
    }
}