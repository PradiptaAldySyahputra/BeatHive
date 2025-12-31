@extends('layouts.master')
@section('title', 'Shopping Cart')

@section('content')
<div class="container content-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Shopping Cart</h3>
        <a href="{{ route('tracks.index') }}" class="btn btn-outline-secondary btn-sm">Continue Shopping</a>
    </div>
    
    @if(empty($cart) || count($cart) == 0)
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-cart-x fs-1 d-block mb-3"></i>
            <h5>Your cart is empty</h5>
        </div>
    @else
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 mb-3">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Item</th>
                                    <th>License</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach($cart as $id => $item)
                                @php $total += $item['price']; @endphp
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ $item['cover_url'] }}" class="rounded" width="50" height="50" style="object-fit:cover">
                                            <div>
                                                <div class="fw-bold">{{ $item['title'] }}</div>
                                                <div class="small text-muted">{{ ucfirst($item['item_type']) }} by {{ $item['artist'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $item['license_name'] }}</td>
                                    <td class="text-end fw-bold">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                    <td class="text-end pe-4">
                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button class="btn btn-link text-danger p-0"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Summary</h5>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fs-5 fw-bold">Total</span>
                            <span class="fs-5 fw-bold text-success">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        
                        <form action="{{ route('checkout') }}" method="POST">
                            @csrf
                            {{-- Tidak ada input 'package' menandakan ini pembelian Cart --}}
                            <button type="submit" class="btn btn-success w-100 btn-lg">
                                Checkout Now <i class="bi bi-arrow-right"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection