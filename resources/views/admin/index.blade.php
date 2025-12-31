@extends('layouts.master')
@section('title', 'Pricing Plans')

@section('content')
<div class="container content-wrapper text-center">
    <h2 class="fw-bold mb-3">Simple Pricing</h2>
    <p class="text-muted mb-5">Choose the plan that fits your needs.</p>

    <div class="row justify-content-center">
        @foreach($plans as $plan)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0 {{ $plan->slug == 'professional' ? 'border-primary border-2' : '' }}">
                <div class="card-body p-5">
                    <h4 class="fw-bold">{{ $plan->name }}</h4>
                    <h1 class="display-5 fw-bold my-3">
                        @if($plan->price == 0) Free @else Rp {{ number_format($plan->price/1000, 0) }}k @endif
                        <small class="fs-6 text-muted fw-normal">/mo</small>
                    </h1>
                    
                    <ul class="list-unstyled text-start mb-4">
                        @if($plan->features)
                            @foreach($plan->features as $feature)
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> {{ $feature }}</li>
                            @endforeach
                        @endif
                    </ul>

                    <form action="{{ route('checkout') }}" method="POST">
                        @csrf
                        <input type="hidden" name="package" value="{{ $plan->slug }}">
                        
                        @if(auth()->user() && auth()->user()->package == $plan->slug && auth()->user()->hasActivePackage())
                            <button type="button" class="btn btn-secondary w-100" disabled>Current Plan</button>
                        @else
                            <button type="submit" class="btn {{ $plan->slug == 'professional' ? 'btn-primary' : 'btn-outline-primary' }} w-100">
                                {{ $plan->price == 0 ? 'Get Started' : 'Subscribe' }}
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection