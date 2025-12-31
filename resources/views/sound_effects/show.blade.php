@extends('layouts.master')

@section('title', $sound->title . ' – BeatHive')
@section('heading', 'Sound effect')

@section('content')
<div class="bh-detail-container">
  {{-- Detail Hero --}}
  <div class="bh-detail-hero">
    <div class="bh-detail-header">
      <div class="bh-detail-subtitle">
        <i class="bi bi-music-note-beamed"></i>
        Sound Effect
      </div>
      <h1 class="bh-detail-title">{{ $sound->title }}</h1>
      
      <div class="bh-detail-actions">
        <button class="bh-detail-action-btn">
          <i class="bi bi-heart"></i>
          Favorite
        </button>
        <button class="bh-detail-action-btn">
          <i class="bi bi-download"></i>
          Download
        </button>
        <button class="bh-detail-action-btn">
          <i class="bi bi-cart"></i>
          Add to Cart
        </button>
        <button class="bh-detail-action-btn">
          <i class="bi bi-share"></i>
          Share
        </button>
      </div>
    </div>
    
    {{-- Big Player --}}
    <div class="bh-big-player">
      <div class="bh-player-controls">
        <button class="bh-play-button" id="bh-detail-play" data-audio-src="{{ asset($sound->preview_path ?? $sound->file_path) }}">
          <i class="bi bi-play-fill"></i>
        </button>
        <div class="bh-player-info">
          <div class="bh-player-title">Now Playing: {{ $sound->title }}</div>
          <div class="bh-player-meta">
            <span><i class="bi bi-clock"></i> {{ format_duration($sound->duration_seconds) }}</span>
            <span><i class="bi bi-tag"></i> {{ optional($sound->category)->name }}</span>
          </div>
        </div>
      </div>
      
      <div class="bh-big-waveform" id="bh-big-waveform">
        @if($sound->waveform_image)
          <img src="{{ asset($sound->waveform_image) }}" alt="Waveform">
        @endif
        <div class="bh-waveform-progress" id="bh-waveform-progress"></div>
      </div>
    </div>
  </div>

  {{-- Similar Tracks --}}
  <section class="bh-similar-section">
    <h2 class="bh-section-title">
      <i class="bi bi-soundwave"></i>
      Similar Tracks
    </h2>
    
    <div class="bh-similar-tracks">
      @forelse($similar as $track)
        <a href="{{ route('sound_effects.show', $track->id) }}" class="bh-track-row">
          <div class="bh-track-icon">
            <i class="bi bi-music-note-beamed"></i>
          </div>
          <div class="bh-track-info">
            <div class="bh-track-title">{{ $track->title }}</div>
            <div class="bh-track-category">{{ optional($track->category)->name }}</div>
          </div>
          @if($track->waveform_image)
            <div class="bh-track-waveform">
              <img src="{{ asset($track->waveform_image) }}" alt="Waveform">
            </div>
          @endif
          <div class="bh-track-duration">{{ format_duration($track->duration_seconds) }}</div>
        </a>
      @empty
        <div class="text-center py-5 text-muted">
          <i class="bi bi-music-note-list fs-1"></i>
          <p class="mt-3">No similar tracks found</p>
        </div>
      @endforelse
    </div>
  </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const audio = new Audio();
  const playBtn = document.getElementById('bh-detail-play');
  const waveform = document.getElementById('bh-big-waveform');
  const progress = document.getElementById('bh-waveform-progress');
  
  if (playBtn) {
    playBtn.addEventListener('click', function() {
      const src = this.dataset.audioSrc;
      
      if (audio.src !== src) {
        audio.src = src;
      }
      
      if (audio.paused) {
        audio.play();
        this.innerHTML = '<i class="bi bi-pause-fill"></i>';
      } else {
        audio.pause();
        this.innerHTML = '<i class="bi bi-play-fill"></i>';
      }
    });
  }
  
  // Update waveform progress
  if (audio && waveform && progress) {
    audio.addEventListener('timeupdate', function() {
      if (audio.duration) {
        const percent = (audio.currentTime / audio.duration) * 100;
        progress.style.width = percent + '%';
      }
    });
    
    // Click on waveform to seek
    waveform.addEventListener('click', function(e) {
      if (audio.duration) {
        const rect = this.getBoundingClientRect();
        const percent = (e.clientX - rect.left) / rect.width;
        audio.currentTime = percent * audio.duration;
      }
    });
  }
  
  audio.addEventListener('ended', function() {
    if (playBtn) {
      playBtn.innerHTML = '<i class="bi bi-play-fill"></i>';
    }
    if (progress) {
      progress.style.width = '0%';
    }
  });
});
</script>
@endpush
@endsection