@extends('layouts.master')

@section('title', 'Add License – BeatHive')
@section('heading', 'Add License')

@section('content')
<div class="page-content">
  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('sound_licenses.store') }}">
        @csrf

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="name" class="form-label">License Name <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="e.g. Personal, Commercial"
                   value="{{ old('name') }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-md-6 mb-3">
            <label for="type" class="form-label">System Type <span class="text-danger">*</span></label>
            <input type="text" id="type" name="type"
                   class="form-control @error('type') is-invalid @enderror"
                   placeholder="e.g. personal, commercial"
                   value="{{ old('type') }}" required>
            <small class="text-muted">Digunakan untuk logika sistem (huruf kecil, tanpa spasi).</small>
            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="price" class="form-label">Price (IDR) <span class="text-danger">*</span></label>
            <input type="number" step="1" min="0" id="price" name="price"
                   class="form-control @error('price') is-invalid @enderror"
                   placeholder="e.g. 150000"
                   value="{{ old('price', 0) }}">
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-md-6 mb-3">
            <label for="sort_order" class="form-label">Sort Order</label>
            <input type="number" id="sort_order" name="sort_order"
                   class="form-control @error('sort_order') is-invalid @enderror"
                   value="{{ old('sort_order', 0) }}">
            <small class="text-muted">Urutan tampilan (1 = paling kiri/atas).</small>
            @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="mb-3">
          <label for="description" class="form-label">Short Description</label>
          <input type="text" id="description" name="description"
                 class="form-control @error('description') is-invalid @enderror"
                 placeholder="Singkat, untuk subtitle."
                 value="{{ old('description') }}">
          @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label for="features" class="form-label">Features List</label>
          <textarea id="features" name="features"
                    class="form-control @error('features') is-invalid @enderror"
                    rows="5" placeholder="Tulis satu fitur per baris.&#10;Contoh:&#10;YouTube Monetization&#10;Unlimited Projects&#10;No Attribution">{{ old('features') }}</textarea>
          <small class="text-muted">Pisahkan setiap poin fitur dengan baris baru (Enter).</small>
          @error('features') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save License</button>
            <a href="{{ route('sound_licenses.index') }}" class="btn btn-light">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection