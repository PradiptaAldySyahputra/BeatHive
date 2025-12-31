@extends('layouts.master')

@section('title', 'Admin Dashboard')
@section('heading', 'Dashboard Overview')
@section('subheading', 'Ringkasan statistik sistem dan performa marketplace.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/iconly.css') }}">
    <style>
        .card { border: none; border-radius: 0.75rem; box-shadow: 0 4px 20px 0 rgba(0,0,0,0.05); }
        .stats-icon { width: 3rem; height: 3rem; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; }
        .chart-btn { font-size: 0.8rem; padding: 4px 12px; }
        .chart-btn.active { background-color: #435ebe; color: #fff; }
        .avatar-xl img { width: 100%; height: 100%; object-fit: cover; }
    </style>
@endpush

@section('content')
<div class="page-content">
    <section class="row">
        
        {{-- KOLOM UTAMA (KIRI) --}}
        <div class="col-12 col-lg-9">
            
            {{-- 1. KPI CARDS --}}
            <div class="row">
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-3 py-4">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon purple mb-2"><i class="iconly-boldProfile"></i></div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Users</h6>
                                    <h6 class="font-extrabold mb-0">{{ number_format($kpi['users']) }}</h6>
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
                                    <div class="stats-icon blue mb-2"><i class="iconly-boldPaper"></i></div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Assets</h6>
                                    <h6 class="font-extrabold mb-0">{{ number_format($kpi['total_assets']) }}</h6>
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
                                    <h6 class="text-muted font-semibold">Revenue</h6>
                                    <h6 class="font-extrabold mb-0 text-success">Rp {{ number_format($kpi['revenue']/1000000, 1) }}M</h6>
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
                                    <div class="stats-icon red mb-2"><i class="iconly-boldTime-Circle"></i></div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Pending</h6>
                                    <h6 class="font-extrabold mb-0">{{ number_format($kpi['pending']) }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. MAIN CHART --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 id="chart-title">Revenue Analytics</h4>
                            <div class="btn-group btn-group-sm">
                                <button onclick="updateChart('revenue')" class="btn chart-btn active" id="btn-revenue">Revenue</button>
                                <button onclick="updateChart('users')" class="btn chart-btn" id="btn-users">Users</button>
                                <button onclick="updateChart('tracks')" class="btn chart-btn" id="btn-tracks">Tracks</button>
                                <button onclick="updateChart('sfx')" class="btn chart-btn" id="btn-sfx">SFX</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="admin-main-chart" style="height: 320px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. SPLIT TABLES (TRANSACTIONS & UPLOADS) --}}
            <div class="row">
                {{-- Recent Orders --}}
                <div class="col-12 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>Recent Transactions</h4>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="bg-transparent text-muted">
                                        <tr>
                                            <th class="ps-4">User</th>
                                            <th>Plan</th>
                                            <th class="text-end pe-4">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentOrders as $order)
                                            <tr>
                                                <td class="ps-4 fw-bold">{{ $order->user->name ?? 'Guest' }}</td>
                                                <td><span class="badge bg-light-info text-info">{{ ucfirst($order->package) }}</span></td>
                                                <td class="text-end pe-4">Rp {{ number_format($order->amount, 0, ',', '.') }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="text-center p-3 text-muted">No transactions yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Recent Uploads --}}
                <div class="col-12 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>Recent Uploads</h4>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="bg-transparent text-muted">
                                        <tr>
                                            <th class="ps-4">Title</th>
                                            <th>Type</th>
                                            <th class="text-end pe-4">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentUploads as $item)
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm me-2">
                                                            @if($item->img) <img src="{{ asset('storage/'.$item->img) }}" class="rounded">
                                                            @else <div class="avatar-content bg-warning rounded text-white"><i class="bi bi-soundwave"></i></div> @endif
                                                        </div>
                                                        <span class="font-bold text-sm">{{ Str::limit($item->title, 15) }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($item->type == 'Music') <span class="badge bg-light-primary text-primary">Music</span>
                                                    @else <span class="badge bg-light-warning text-warning">SFX</span> @endif
                                                </td>
                                                <td class="text-end pe-4">
                                                    <span class="badge {{ $item->status == 'Live' ? 'bg-success' : 'bg-secondary' }}">{{ $item->status }}</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="text-center p-3 text-muted">No uploads yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM SIDEBAR (KANAN) --}}
        <div class="col-12 col-lg-3">
            {{-- Profile --}}
            <div class="card">
                <div class="card-body py-4 px-4 text-center">
                    <div class="avatar avatar-xl mb-3">
                        {{-- LOGIKA FOTO PROFIL DINAMIS --}}
                        @if(Auth::user()->avatar && file_exists(public_path('storage/'.Auth::user()->avatar)))
                            <img src="{{ asset('storage/'.Auth::user()->avatar) }}" alt="Avatar" class="rounded-circle">
                        @else
                            <img src="{{ asset('assets/compiled/jpg/1.jpg') }}" alt="Default" class="rounded-circle">
                        @endif
                        <span class="avatar-status bg-success"></span>
                    </div>
                    <h5 class="font-bold mb-1">{{ Auth::user()->name }}</h5>
                    <p class="text-muted text-sm mb-3">System Administrator</p>
                    <button class="btn btn-primary btn-sm w-100">Settings</button>
                </div>
            </div>

            {{-- Top Genres --}}
            <div class="card">
                <div class="card-header">
                    <h4>Top Genres</h4>
                </div>
                <div class="card-body">
                    <div id="chart-genre" style="min-height: 250px;"></div>
                </div>
            </div>

            {{-- Top Artists --}}
            <div class="card">
                <div class="card-header">
                    <h4>Top Artists</h4>
                </div>
                <div class="card-content pb-4">
                    @foreach($topArtists as $a)
                        <div class="recent-message d-flex px-4 py-3 align-items-center">
                            <div class="avatar avatar-lg bg-light-primary me-3 d-flex align-items-center justify-content-center text-primary font-bold">
                                {{ substr($a->artist, 0, 1) }}
                            </div>
                            <div class="name">
                                <h6 class="mb-1">{{ $a->artist }}</h6>
                                <span class="text-muted text-sm">{{ $a->total }} Uploads</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/extensions/apexcharts/apexcharts.min.js') }}"></script>
<script>
    const dbRevenue = @json($chartRevenue);
    const dbUsers   = @json($chartUsers);
    const dbTracks  = @json($chartTracks);
    const dbSFX     = @json($chartSFX);

    var options = {
        series: [{ name: 'Revenue', data: dbRevenue.series }],
        chart: { height: 320, type: 'area', toolbar: { show: false } },
        colors: ['#435ebe'],
        stroke: { curve: 'smooth', width: 2 },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.5, opacityTo: 0.1 } },
        xaxis: { categories: dbRevenue.labels },
        yaxis: { labels: { formatter: (val) => 'Rp ' + (val/1000000).toFixed(1) + 'M' } },
        dataLabels: { enabled: false }
    };
    var mainChart = new ApexCharts(document.querySelector("#admin-main-chart"), options);
    mainChart.render();

    window.updateChart = function(type) {
        document.querySelectorAll('.chart-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('btn-' + type).classList.add('active');

        let title, chartType, colors, dataSeries, yFormat;

        if (type === 'revenue') {
            title = 'Revenue Analytics'; chartType = 'area'; colors = ['#435ebe'];
            dataSeries = [{ name: 'Revenue', data: dbRevenue.series }];
            yFormat = (val) => 'Rp ' + (val/1000000).toFixed(1) + 'M';
        } else if (type === 'users') {
            title = 'User Growth'; chartType = 'bar'; colors = ['#9694ff'];
            dataSeries = [{ name: 'New Users', data: dbUsers.series }];
            yFormat = (val) => val;
        } else if (type === 'tracks') {
            title = 'Track Uploads'; chartType = 'bar'; colors = ['#57caeb'];
            dataSeries = [{ name: 'Tracks', data: dbTracks.series }];
            yFormat = (val) => val;
        } else {
            title = 'SFX Uploads'; chartType = 'bar'; colors = ['#ffc107'];
            dataSeries = [{ name: 'SFX', data: dbSFX.series }];
            yFormat = (val) => val;
        }

        document.getElementById('chart-title').innerText = title;
        mainChart.updateOptions({
            chart: { type: chartType },
            colors: colors,
            series: dataSeries,
            yaxis: { labels: { formatter: yFormat } }
        });
    }

    var genreOptions = {
        series: @json($chartGenre['series']),
        labels: @json($chartGenre['labels']),
        chart: { type: 'donut', height: 260 },
        legend: { position: 'bottom' },
        colors: ['#435ebe', '#55c6e8', '#4ecdc4', '#ff6b6b', '#ff9f43']
    };
    new ApexCharts(document.querySelector("#chart-genre"), genreOptions).render();
</script>
@endpush