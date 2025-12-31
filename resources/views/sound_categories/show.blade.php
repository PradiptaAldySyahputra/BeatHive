{{-- resources/views/sound_effects/show.blade.php --}}
@extends('layouts.app')

@section('title', $category->name . ' - BeatHive')

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="category-hero p-5 rounded" style="background: linear-gradient(135deg, {{ $category->bg_color }}20, {{ $category->bg_color }}40)">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="display-4 fw-bold mb-3">{{ $category->name }}</h1>
                        <p class="lead mb-4">
                            @if($category->slug == 'soundscoring')
                                Original music scores for films, games, and media projects
                            @elseif($category->slug == 'ambience')
                                Atmospheric background sounds and environmental audio
                            @elseif($category->slug == 'soundscape')
                                Immersive audio environments and spatial sound design
                            @elseif($category->slug == 'foley')
                                Custom recorded sound effects for film and animation
                            @endif
                        </p>
                        <div class="d-flex gap-3">
                            <span class="badge bg-dark fs-6">{{ $soundEffects->total() }} Sounds</span>
                            <span class="badge bg-secondary fs-6">Royalty Free</span>
                            <span class="badge bg-secondary fs-6">24-bit Quality</span>
                        </div>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="category-icon display-1" style="color: {{ $category->bg_color }}">
                            @if($category->slug == 'soundscoring') 🎬
                            @elseif($category->slug == 'ambience') 🌳
                            @elseif($category->slug == 'soundscape') 🎧
                            @elseif($category->slug == 'foley') 👣
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="GET" action="{{ url()->current() }}">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="search" class="form-control form-control-lg" 
                                       placeholder="Search {{ $category->name }}..." 
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <select name="duration" class="form-select form-select-lg">
                                    <option value="">All Durations</option>
                                    <option value="0-30" {{ request('duration') == '0-30' ? 'selected' : '' }}>Under 30s</option>
                                    <option value="30-60" {{ request('duration') == '30-60' ? 'selected' : '' }}>30-60s</option>
                                    <option value="60+" {{ request('duration') == '60+' ? 'selected' : '' }}>Over 60s</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="bi bi-search"></i> Filter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Sound Grid -->
    <div class="row g-4">
        @forelse($soundEffects as $sfx)
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card h-100 sound-card border-0 shadow-sm">
                <!-- Waveform Preview -->
                <div class="waveform-container position-relative">
                    <img src="{{ asset($sfx->waveform_image) }}" class="card-img-top" alt="Waveform" style="height: 100px; object-fit: cover;">
                    <div class="position-absolute top-50 start-50 translate-middle">
                        <button class="btn btn-primary btn-sm rounded-circle play-btn" 
                                data-audio="{{ asset($sfx->preview_path) }}">
                            <i class="bi bi-play-fill"></i>
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <h5 class="card-title">{{ $sfx->title }}</h5>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-light text-dark">
                            <i class="bi bi-clock"></i> {{ $sfx->duration_seconds }}s
                        </span>
                        <span class="badge bg-light text-dark">
                            <i class="bi bi-file-earmark"></i> {{ $sfx->size_mb }}MB
                        </span>
                    </div>
                    <p class="card-text small text-muted">
                        <i class="bi bi-headphones"></i> {{ $sfx->play_count }} plays
                    </p>
                </div>
                
                <div class="card-footer bg-white border-0 pt-0">
                    <div class="d-grid gap-2">
                        <a href="{{ route('sound-effects.show', $sfx->slug) }}" 
                           class="btn btn-outline-primary">
                            <i class="bi bi-info-circle"></i> Details
                        </a>
                        @auth
                        <button class="btn btn-success download-btn" 
                                data-sfx-id="{{ $sfx->id }}">
                            <i class="bi bi-download"></i> Download
                        </button>
                        @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-lock"></i> Login to Download
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="bi bi-music-note-beamed display-1 text-muted"></i>
                <h3 class="mt-3">No {{ $category->name }} sounds found</h3>
                <p class="text-muted">Check back later or try a different search</p>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($soundEffects->hasPages())
    <div class="row mt-5">
        <div class="col-12">
            <nav>
                {{ $soundEffects->links() }}
            </nav>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
// Audio player for preview
document.querySelectorAll('.play-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const audioUrl = this.dataset.audio;
        const audio = new Audio(audioUrl);
        audio.play();
        
        // Toggle play/pause icon
        const icon = this.querySelector('i');
        if (icon.classList.contains('bi-play-fill')) {
            icon.classList.remove('bi-play-fill');
            icon.classList.add('bi-pause-fill');
            audio.onended = () => {
                icon.classList.remove('bi-pause-fill');
                icon.classList.add('bi-play-fill');
            };
        } else {
            audio.pause();
            icon.classList.remove('bi-pause-fill');
            icon.classList.add('bi-play-fill');
        }
    });
});
</script>
@endpush