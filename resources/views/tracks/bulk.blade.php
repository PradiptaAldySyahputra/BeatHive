@extends('layouts.master')
@section('title', 'Bulk Import Tracks')

@section('content')
<div class="container content-wrapper">
    <div class="page-heading d-flex justify-content-between align-items-center">
        <div>
            <h3>Bulk Import Tracks</h3>
            <p class="text-muted">Upload file CSV untuk mengimpor banyak data track sekaligus.</p>
        </div>
        <a href="{{ route('tracks.index') }}" class="btn btn-sm btn-light">Back</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            
            <div class="alert alert-info d-flex align-items-start">
                <i class="bi bi-info-circle-fill me-3 fs-4"></i>
                <div>
                    <strong>Format CSV yang Dibutuhkan:</strong><br>
                    File CSV harus memiliki header kolom berikut (urutan tidak masalah):<br>
                    <code>title, artist, genre_id, bpm, musical_key, tags, description</code>
                </div>
            </div>
            
            <form action="{{ route('tracks.bulk.import.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Choose CSV File</label>
                    <input type="file" name="file" class="form-control form-control-lg" accept=".csv, .txt" required>
                    @error('file') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('tracks.index') }}" class="btn btn-light">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload"></i> Import Data
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection