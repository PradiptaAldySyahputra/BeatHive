@extends('layouts.master')

@section('title', $track->title . ' – Detail | BeatHive')

@section('content')
<div class="container content-wrapper">
    {{-- Tombol Back --}}
    <div class="mb-4">
        <a href="{{ route('tracks.index') }}" class="btn btn-sm btn-light">
            <i class="bi bi-arrow-left"></i> Back to Library
        </a>
    </div>

    <div class="row">
        {{-- BAGIAN KIRI: Cover, Player & Tombol Beli --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-3">
                    {{-- Cover Image (Pakai Accessor) --}}
                    <img src="{{ $track->cover_url }}" 
                         class="img-fluid rounded w-100 mb-3 shadow-sm" 
                         style="aspect-ratio: 1/1; object-fit: cover;"
                         alt="{{ $track->title }}">
                    
                    {{-- Audio Player --}}
                    @if($track->preview_url)
                        <div class="mb-3 p-3 bg-light rounded border">
                            <label class="fw-bold small mb-2 text-uppercase text-muted">
                                <i class="bi bi-play-circle-fill me-1"></i> Preview
                            </label>
                            <audio controls src="{{ $track->preview_url }}" class="w-100"></audio>
                        </div>
                    @else
                        <div class="alert alert-secondary text-center small py-2 mb-3">
                            Preview not available
                        </div>
                    @endif

                    {{-- Tombol Trigger Modal Cart --}}
                    <div class="d-grid">
                        <button class="btn btn-warning fw-bold py-2 text-dark" data-bs-toggle="modal" data-bs-target="#licenseModal">
                            <i class="bi bi-cart-plus me-2"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- BAGIAN KANAN: Informasi Detail --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    {{-- Judul & Artis --}}
                    <h1 class="display-6 fw-bold mb-0">{{ $track->title }}</h1>
                    <p class="text-muted fs-4 mb-4">{{ $track->artist }}</p>
                    
                    {{-- Metadata Grid --}}
                    <div class="row mb-4 g-3">
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-light rounded text-center h-100 border">
                                <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.7rem;">Genre</small>
                                <span class="fw-bold text-primary">{{ optional($track->genre)->name ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-light rounded text-center h-100 border">
                                <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.7rem;">BPM</small>
                                <span class="fw-bold">{{ $track->bpm ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-light rounded text-center h-100 border">
                                <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.7rem;">Key</small>
                                <span class="fw-bold">{{ $track->musical_key ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-light rounded text-center h-100 border">
                                <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.7rem;">Duration</small>
                                <span class="fw-bold">{{ gmdate("i:s", $track->duration_seconds) }}</span>
                            </div>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25">

                    {{-- Deskripsi & Tags --}}
                    <h5 class="mb-2">Description</h5>
                    <p class="text-secondary mb-4">{{ $track->description ?? 'No description provided for this track.' }}</p>

                    @if($track->tags)
                        <h5 class="mb-2 fs-6 text-muted">Tags</h5>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach(explode(',', $track->tags) as $tag)
                                <span class="badge bg-secondary fw-normal px-3 py-2">{{ trim($tag) }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- MODAL CART / LICENSE SELECTION (INLINE) --}}
{{-- ========================================== --}}
<div class="modal fade" id="licenseModal" tabindex="-1" aria-labelledby="licenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark text-white shadow-lg">
            
            {{-- Modal Header --}}
            <div class="modal-header border-secondary">
                <h5 class="modal-title" id="licenseModalLabel">
                    <i class="bi bi-cart-check me-2 text-warning"></i> Select License
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Modal Body (Form Cart) --}}
            <div class="modal-body p-0">
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    {{-- ID Track yang akan dibeli --}}
                    <input type="hidden" name="track_id" value="{{ $track->id }}">
                    
                    <div class="list-group list-group-flush">
                        @forelse($licenses as $lic)
                            <label class="list-group-item list-group-item-action bg-dark text-white border-secondary p-4 d-flex align-items-center justify-content-between" style="cursor: pointer; transition: 0.2s;">
                                
                                {{-- Kiri: Radio & Info --}}
                                <div class="d-flex align-items-start gap-3">
                                    <input class="form-check-input mt-1" type="radio" name="license_id" value="{{ $lic->id }}" {{ $loop->first ? 'checked' : '' }} style="transform: scale(1.3);">
                                    
                                    <div>
                                        <h5 class="mb-1 text-warning fw-bold">{{ $lic->name }}</h5>
                                        <div class="text-white-50 small mb-2">{{ $lic->description }}</div>
                                        
                                        {{-- Fitur Bullet Points (Jika ada kolom features JSON) --}}
                                        @if(!empty($lic->features) && is_array($lic->features))
                                            <ul class="small text-secondary ps-3 mb-0" style="list-style-type: disc;">
                                                @foreach($lic->features as $feature)
                                                    <li>{{ $feature }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </div>

                                {{-- Kanan: Harga --}}
                                <div class="text-end ms-3">
                                    <h3 class="mb-0 fw-bold">{{ $lic->price_formatted }}</h3>
                                    <small class="text-muted d-block mt-1">one-time fee</small>
                                </div>
                            </label>
                        @empty
                            <div class="p-4 text-center text-muted">
                                <i class="bi bi-exclamation-circle fs-1 d-block mb-2"></i>
                                No licenses available yet. Please contact admin.
                            </div>
                        @endforelse
                    </div>

                    {{-- Modal Footer --}}
                    <div class="modal-footer border-secondary bg-black bg-opacity-25">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                        @if($licenses->count() > 0)
                            <button type="submit" class="btn btn-warning fw-bold text-dark px-4">
                                Add to Cart <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection