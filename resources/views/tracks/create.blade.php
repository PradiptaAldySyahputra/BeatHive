@extends('layouts.master')
@section('title', 'Upload Track')

@section('content')
<div class="container content-wrapper">
  <div class="page-heading d-flex justify-content-between align-items-center">
    <h3>Upload New Track</h3>
    <a href="{{ route('tracks.index') }}" class="btn btn-sm btn-light">Back</a>
  </div>

  <form action="{{ route('tracks.store') }}" method="POST" enctype="multipart/form-data" class="card shadow-sm">
    @csrf
    <div class="card-body">
      <div class="row">
        
        {{-- Metadata Form --}}
        <div class="col-md-7 border-end">
            <h5 class="card-title mb-4">Track Information</h5>
            
            <div class="row mb-3">
                <div class="col-6">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-6">
                    <label class="form-label">Artist <span class="text-danger">*</span></label>
                    <input type="text" name="artist" class="form-control @error('artist') is-invalid @enderror" value="{{ old('artist') }}" required>
                    @error('artist') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-4">
                    <label class="form-label">Genre <span class="text-danger">*</span></label>
                    <select name="genre_id" class="form-select @error('genre_id') is-invalid @enderror" required>
                        <option value="">Select Genre</option>
                        @foreach($genres as $g)
                            <option value="{{ $g->id }}" @selected(old('genre_id') == $g->id)>{{ $g->name }}</option>
                        @endforeach
                    </select>
                    @error('genre_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-4">
                    <label class="form-label">BPM</label>
                    <input type="number" name="bpm" class="form-control" placeholder="Auto" value="{{ old('bpm') }}">
                    <small class="text-muted" style="font-size: 0.7rem;">Leave empty to auto-detect</small>
                </div>
                <div class="col-4">
                    <label class="form-label">Key</label>
                    <input type="text" name="musical_key" class="form-control" placeholder="e.g. Cm" value="{{ old('musical_key') }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Tags</label>
                <input type="text" name="tags" class="form-control" placeholder="cinematic, dark, piano" value="{{ old('tags') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>
        </div>

        {{-- File Upload --}}
        <div class="col-md-5">
            <h5 class="card-title mb-4">Media Files</h5>
            
            <div class="card bg-light border-0 mb-3">
                <div class="card-body">
                    <label class="form-label fw-bold">Audio File <span class="text-danger">*</span></label>
                    {{-- Update accept attribute agar sesuai controller --}}
                    <input type="file" name="bundle_file" class="form-control @error('bundle_file') is-invalid @enderror" accept=".wav,.mp3,.ogg,.flac,.aiff" required>
                    <small class="text-muted d-block mt-1">
                        Supported: WAV, MP3, OGG, FLAC, AIFF. Max 50MB.
                    </small>
                    @error('bundle_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Cover Artwork</label>
                <input type="file" name="cover_path" class="form-control @error('cover_path') is-invalid @enderror" accept="image/*">
                @error('cover_path') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="form-check form-switch mt-4">
                <input class="form-check-input" type="checkbox" id="publish" name="is_published" value="1" checked>
                <label class="form-check-label" for="publish">Publish Immediately</label>
            </div>
        </div>

        <div class="col-12 mt-4 text-end border-top pt-3">
            <a href="{{ route('tracks.index') }}" class="btn btn-light me-2">Cancel</a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-cloud-upload"></i> Upload & Process
            </button>
        </div>

      </div>
    </div>
  </form>
</div>
@endsection