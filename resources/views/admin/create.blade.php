@extends('layouts.master')
@section('content')
<div class="container content-wrapper">
    <div class="d-flex justify-content-between mb-4">
        <h3>Manage Subscription Plans</h3>
        <a href="{{ route('admin.plans.create') }}" class="btn btn-primary">Create Plan</a>
    </div>

    <div class="card border-0 shadow-sm">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Price</th>
                    <th>Duration</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plans as $plan)
                <tr>
                    <td>{{ $plan->name }}</td>
                    <td>{{ $plan->slug }}</td>
                    <td>Rp {{ number_format($plan->price, 0) }}</td>
                    <td>{{ $plan->duration_days }} Days</td>
                    <td>
                        <a href="{{ route('admin.plans.edit', $plan->id) }}" class="btn btn-sm btn-info text-white">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection