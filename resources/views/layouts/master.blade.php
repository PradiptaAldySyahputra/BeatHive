<!-- layouts/master.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.head', ['title' => trim($__env->yieldContent('title', 'BeatHive – Stock Music Admin'))])
    @stack('head')
    @stack('styles')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/beathive-ui.css') }}">
</head>

<body>
    <script src="{{ asset('assets/static/js/initTheme.js') }}"></script>

    <div id="app">
        @php
            use Illuminate\Support\Facades\Auth;
            $user = Auth::user();
            $isAdminOrAuthor = $user && in_array($user->role, [1,2]);
        @endphp

        <!-- Background ambient -->
        <div class="bh-ambient-bg"></div>
        
        <!-- Pilih navigasi berdasarkan role -->
        @if($isAdminOrAuthor)
            <!-- ADMIN/AUTHOR: Pakai Sidebar -->
            @include('partials.sidebar')
            <div id="main" class="layout-vertical">
               
        @else
            <!-- USER REGULAR: Pakai Navbar -->
            <div id="main" class="layout-horizontal">
                <header class="mb-5">
                    @include('partials.header')
                    @include('partials.navbar') <!-- Navbar untuk user biasa -->
                </header>
        @endif
            
            <!-- Main Content (Sama untuk semua) -->
            <div class="content-wrapper container">
                <div class="page-heading">  
                    @hasSection('page-heading')
                        @yield('page-heading')
                    @else
                        <h3>@yield('heading', 'Dashboard – Stock Music')</h3>
                        <p class="text-muted">@yield('subheading', 'Ringkasan performa marketplace BeatHive kamu.')</p>
                    @endif
                </div>

                <div class="page-content">
                    @yield('content')
                </div>
            </div>

            <!-- Footer -->
            @include('partials.footer')
        </div>
    </div>

    <!-- Scripts -->
    @include('partials.scripts')
    @stack('scripts')
</body>
</html>