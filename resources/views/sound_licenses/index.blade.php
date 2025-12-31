@extends('layouts.master')

@section('title', 'Pricing – BeatHive')
@section('heading', 'Pricing')
@section('subheading', 'Simple plans for creators and teams.')

@section('content')
<div class="page-content">

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @php
    use Illuminate\Support\Str;

    // Helper format harga singkat (K)
    $fmtShort = function ($price) {
        if (!$price || $price == 0) return "FREE";
        $th = $price / 1000;
        $short = $th >= 100
            ? number_format($th, 0)
            : rtrim(rtrim(number_format($th, 1, '.', ''), '0'), '.');
        return "Rp {$short}k";
    };

    // Helper format harga penuh
    $fmtFull = function ($price) {
        if (!$price || $price == 0) return "Free";
        return "Rp " . number_format($price, 0, ',', '.');
    };
  @endphp

  <section class="section">
    <div class="row justify-content-center">
      <div class="col-12 col-xl-10">

        {{-- Add New Button (Admin Only) --}}
        @if(auth()->check() && auth()->user()->role == 1)
        <div class="text-end mb-4">
            <a href="{{ route('sound_licenses.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add New License
            </a>
        </div>
        @endif

        <div class="row g-4 justify-content-center">

          @forelse($licenses as $lic)
            <div class="col-md-4 d-flex">

              {{-- Highlight Card Logic (misal: 'personal' di tengah atau highlight=1) --}}
              @php 
                $isHighlight = ($lic->type === 'personal'); // Contoh logika highlight
              @endphp

              <div class="card w-100 h-100 shadow-lg pricing-card d-flex flex-column {{ $isHighlight ? 'border-primary' : '' }}" 
                   style="{{ $isHighlight ? 'transform: scale(1.05); z-index: 2;' : '' }}">
                
                {{-- HEADER --}}
                <div class="card-header text-center py-3 {{ $isHighlight ? 'bg-primary text-white' : 'bg-white' }}">
                  
                  <h4 class="card-title mb-1 {{ $isHighlight ? 'text-white' : '' }}">{{ $lic->name }}</h4>
                  <p class="mb-0 small {{ $isHighlight ? 'text-white-50' : 'text-muted' }}">
                    {{ $lic->description ?? 'License Plan' }}
                  </p>

                  {{-- ADMIN ACTION --}}
                  @if(auth()->check() && auth()->user()->role == 1)
                    <div class="position-absolute top-0 end-0 m-2">
                      <a href="{{ route('sound_licenses.edit', $lic->id) }}"
                         class="btn btn-warning btn-sm me-1" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; font-size: .75rem;">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form action="{{ route('sound_licenses.destroy', $lic->id) }}" 
                            method="POST" class="d-inline"
                            onsubmit="return confirm('Delete this license?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; font-size: .75rem;">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </div>
                  @endif

                </div>

                {{-- BODY --}}
                <div class="card-body text-center py-4 d-flex flex-column">

                  <h1 class="price mb-3">
                    {{ $fmtShort($lic->price) }}
                  </h1>
                  <small class="text-muted mb-4 d-block">per track</small>

                  {{-- FEATURES LIST --}}
                  @if(!empty($lic->features) && is_array($lic->features))
                    <ul class="text-start small mb-0 list-unstyled mx-auto" style="max-width: 80%;">
                      @foreach($lic->features as $feature)
                        <li class="mb-2 d-flex align-items-start">
                          <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                          <span>{{ $feature }}</span>
                        </li>
                      @endforeach
                    </ul>
                  @else
                    <p class="text-muted small fst-italic">No features listed.</p>
                  @endif

                </div>

                {{-- FOOTER --}}
                <div class="card-footer bg-transparent border-0 mt-auto py-3">
                  <button class="btn {{ $isHighlight ? 'btn-primary' : 'btn-outline-primary' }} w-100">
                    Select Plan
                  </button>
                </div>

              </div>
            </div>

          @empty
            <div class="col-12 text-center text-muted py-5">
              <i class="bi bi-inbox fs-1 d-block mb-3"></i>
              No licenses found. Please add one.
            </div>
          @endforelse

        </div>

        {{-- Pagination --}}
        <div class="mt-4 d-flex justify-content-center">
          {{ $licenses->links() }}
        </div>

      </div>
    </div>
  </section>

</div>
@endsection

@push('styles')
<style>
  .pricing-card {
    border-radius: 1rem;
    transition: transform 0.3s;
  }
  .pricing-card:hover {
    transform: translateY(-5px);
  }
  .pricing-card .price {
    font-size: 2.5rem;
    font-weight: 800;
  }
</style>
@endpush