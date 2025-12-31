@extends('layouts.master')

@section('title', 'Author Dashboard – BeatHive')
@section('heading', 'My Studio')
@section('subheading', 'Selamat datang! Pantau performa karya dan pendapatan Anda.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/iconly.css') }}">
    <style>
        .card { border: none; border-radius: 0.75rem; box-shadow: 0 4px 20px 0 rgba(0,0,0,0.05); }
        .stats-icon { width: 3rem; height: 3rem; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; }
        .chart-tab { cursor: pointer; padding: 0.5rem 1rem; color: #6c757d; border-bottom: 2px solid transparent; transition: all 0.2s; }
        .chart-tab.active { color: #435ebe; border-bottom: 2px solid #435ebe; font-weight: 700; }
        .avatar-xl img { width: 100%; height: 100%; object-fit: cover; }
    </style>
@endpush

@section('content')
<div class="page-content">
    <section class="row">
        
        {{-- KOLOM UTAMA --}}
        <div class="col-12 col-lg-9">
            
            {{-- KPI CARDS --}}
            <div class="row">
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-3 py-4">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon blue mb-2"><i class="iconly-boldVoice"></i></div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Tracks</h6>
                                    <h6 class="font-extrabold mb-0">{{ number_format($myTracksCount) }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-3 py-4">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon orange mb-2"><i class="bi bi-soundwave text-white"></i></div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Sound FX</h6>
                                    <h6 class="font-extrabold mb-0">{{ number_format($mySFXCount) }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-3 py-4">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon purple mb-2"><i class="iconly-boldShow"></i></div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Interactions</h6>
                                    <h6 class="font-extrabold mb-0">{{ number_format($totalInteractions) }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-3 py-4">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon green mb-2"><i class="iconly-boldWallet"></i></div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Earnings</h6>
                                    <h6 class="font-extrabold mb-0 text-success">Rp {{ number_format($myRevenue/1000, 0) }}k</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- DYNAMIC CHART --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center pb-0 border-bottom-0">
                            <div class="d-flex gap-3">
                                <span class="chart-tab active" onclick="switchAuthChart('earnings')" id="tab-earnings">Earnings</span>
                                <span class="chart-tab" onclick="switchAuthChart('uploads')" id="tab-uploads">Productivity</span>
                            </div>
                            <small class="text-muted">Last 12 Months</small>
                        </div>
                        <div class="card-body mt-3">
                            <div id="author-main-chart" style="height: 320px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RECENT TABLE --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Recent Uploads</h4>
                        </div>
                        <div class="card-body px-0 pb-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="bg-transparent text-muted">
                                        <tr>
                                            <th class="ps-4">Title</th>
                                            <th>Type</th>
                                            <th>Genre</th>
                                            <th>Price</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentUploads as $item)
                                            <tr>
                                                <td class="ps-4 fw-bold">{{ Str::limit($item->title, 30) }}</td>
                                                <td>
                                                    @if($item->type == 'Music') <span class="badge bg-light-primary text-primary">Music</span>
                                                    @else <span class="badge bg-light-warning text-warning">SFX</span> @endif
                                                </td>
                                                <td>{{ $item->genre }}</td>
                                                <td class="{{ $item->price_display == 'Free' ? 'text-muted' : 'text-success fw-bold' }}">
                                                    {{ $item->price_display }}
                                                </td>
                                                <td>
                                                    @if($item->status == 'Live') <span class="badge bg-success">Live</span>
                                                    @else <span class="badge bg-secondary">Draft</span> @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center p-4 text-muted">No uploads yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN --}}
        <div class="col-12 col-lg-3">
            {{-- Profile --}}
            <div class="card">
                <div class="card-body py-4 px-4 text-center">
                    <div class="avatar avatar-xl mb-3">
                        @if(Auth::user()->avatar && file_exists(public_path('storage/'.Auth::user()->avatar)))
                            <img src="{{ asset('storage/'.Auth::user()->avatar) }}" alt="Avatar" class="rounded-circle">
                        @else
                            <img src="{{ asset('assets/compiled/jpg/1.jpg') }}" alt="Default" class="rounded-circle">
                        @endif
                        <span class="avatar-status bg-info"></span>
                    </div>
                    <h5 class="font-bold mb-1">{{ Auth::user()->name }}</h5>
                    <p class="text-muted text-sm mb-3">Content Creator</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('tracks.create') }}" class="btn btn-primary btn-sm">Upload Track</a>
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-sm">Edit Profile</a>
                    </div>
                </div>
            </div>

            {{-- Status Pie Chart --}}
            <div class="card">
                <div class="card-header">
                    <h4>Portfolio Status</h4>
                </div>
                <div class="card-body">
                    <div id="chart-status" style="min-height: 250px;"></div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/extensions/apexcharts/apexcharts.min.js') }}"></script>
<script>
    const dataEarnings = @json($chartMyEarnings);
    const dataProductivity = @json($chartProductivity);

    // Initial Chart
    var options = {
        series: [{ name: 'Earnings', data: dataEarnings.series }],
        chart: { height: 320, type: 'area', toolbar: { show: false } },
        colors: ['#435ebe'],
        stroke: { curve: 'smooth', width: 2 },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.5, opacityTo: 0.1 } },
        xaxis: { categories: dataEarnings.labels },
        yaxis: { labels: { formatter: (val) => 'Rp ' + (val/1000).toFixed(0) + 'k' } },
        dataLabels: { enabled: false }
    };
    var mainChart = new ApexCharts(document.querySelector("#author-main-chart"), options);
    mainChart.render();

    window.switchAuthChart = function(type) {
        document.querySelectorAll('.chart-tab').forEach(t => t.classList.remove('active'));
        document.getElementById('tab-' + type).classList.add('active');

        if (type === 'earnings') {
            mainChart.updateOptions({
                chart: { type: 'area' },
                colors: ['#435ebe'],
                series: [{ name: 'Earnings', data: dataEarnings.series }],
                yaxis: { labels: { formatter: (val) => 'Rp ' + (val/1000).toFixed(0) + 'k' } }
            });
        } else {
            mainChart.updateOptions({
                chart: { type: 'bar' },
                colors: ['#57caeb'],
                series: [{ name: 'Uploads', data: dataProductivity.series }],
                yaxis: { labels: { formatter: (val) => val } }
            });
        }
    }

    var statusOptions = {
        series: @json($statusDistribution['series']),
        labels: @json($statusDistribution['labels']),
        chart: { type: 'donut', height: 250 },
        legend: { position: 'bottom' },
        colors: ['#5ddab4', '#ff7976']
    };
    new ApexCharts(document.querySelector("#chart-status"), statusOptions).render();
</script>
@endpush