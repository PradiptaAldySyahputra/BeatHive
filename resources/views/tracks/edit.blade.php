@extends('layouts.master')
@section('title', 'Edit Track')

@section('content')
<div class="container content-wrapper">
  <div class="page-heading">
      <h3>Edit Track: {{ $track->title }}</h3>
      <p class="text-muted">Slug: {{ $track->slug }}</p>
  </div>

  <form action="{{ route('tracks.update', $track) }}" method="POST" enctype="multipart/form-data" class="card shadow-sm">
    @csrf @method('PUT')
    
    <div class="card-body">
      <div class="row">
        {{-- Metadata Form --}}
        <div class="col-md-7 border-end">
            <h5 class="mb-3">Metadata</h5>
            
            <div class="row mb-3">
                <div class="col-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $track->title) }}" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Artist</label>
                    <input type="text" name="artist" class="form-control" value="{{ old('artist', $track->artist) }}" required>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-4">
                    <label class="form-label">Genre</label>
                    <select name="genre_id" class="form-select" required>
                        @foreach($genres as $g)
                            <option value="{{ $g->id }}" @selected($track->genre_id == $g->id)>{{ $g->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4">
                    <label class="form-label">BPM</label>
                    <input type="number" name="bpm" class="form-control" value="{{ old('bpm', $track->bpm) }}">
                </div>
                <div class="col-4">
                    <label class="form-label">Key</label>
                    <input type="text" name="musical_key" class="form-control" value="{{ old('musical_key', $track->musical_key) }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Tags</label>
                <input type="text" name="tags" class="form-control" value="{{ old('tags', $track->tags) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $track->description) }}</textarea>
            </div>

            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1" {{ $track->is_published ? 'checked' : '' }}>
                <label class="form-check-label" for="is_published">Published</label>
            </div>
        </div>

        {{-- File Replacement --}}
        <div class="col-md-5">
            <h5 class="mb-3">Media & Files</h5>

            <div class="mb-4 text-center p-3 border rounded">
                <label class="d-block mb-2 fw-bold text-start">Current Cover</label>
                {{-- Gunakan Accessor --}}
                <img src="{{ $track->cover_url }}" class="img-thumbnail mb-2" style="height:150px; object-fit: cover;">
                <input type="file" name="cover_path" class="form-control form-control-sm" accept="image/*">
                <small class="text-muted">Upload to replace cover.</small>
            </div>

            <div class="mb-3 p-3 bg-light border rounded">
                <label class="fw-bold mb-1">Audio Source</label>
                
                {{-- Gunakan Accessor --}}
                @if($track->preview_url)
                    <div class="mb-2">
                        <small class="text-muted">Current Preview:</small>
                        <audio src="{{ $track->preview_url }}" controls class="w-100 mt-1" style="height: 30px;"></audio>
                    </div>
                @endif

                <label class="form-label small fw-bold mt-2">Replace Main File</label>
                <input type="file" name="bundle_file" class="form-control form-control-sm" accept=".wav,.mp3,.ogg,.flac,.aiff">
                <small class="text-muted d-block mt-1 lh-sm">
                    <i class="bi bi-exclamation-circle"></i> Uploading a new file will automatically regenerate metadata & preview.
                </small>
            </div>
        </div>

        <div class="col-12 mt-4 text-end border-top pt-3">
            <a href="{{ route('tracks.index') }}" class="btn btn-light me-2">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save Changes</button>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection