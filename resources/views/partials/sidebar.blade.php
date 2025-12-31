{{-- PARTIALS/SIDEBAR.BLADE.PHP --}}
@php
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Facades\Auth;

    // Helper function untuk cek route aktif
    $is = fn (...$patterns) => request()->routeIs($patterns);
    $user = Auth::user();
    $role = (int) ($user->role ?? 3); // Default user

    // Role constants
    $ROLE_ADMIN  = 1;
    $ROLE_AUTHOR = 2;

    // Role check
    $isAdmin  = $user && $role === $ROLE_ADMIN;
    $isAuthor = $user && $role === $ROLE_AUTHOR;
    
    // Permission logic
    $canManageMusic = $isAdmin || $isAuthor;
    $canManageSfx   = $isAdmin || $isAuthor;
    
    // Active states
    $activeMusic = $is('tracks.*', 'genres.*', 'albums.*', 'music.*');
    $activeSoundscoring = $is('soundscoring');
    $activeAmbience     = $is('ambience');
    $activeSoundscape   = $is('soundscape');
    $activeFoley        = $is('foley');
    $activeSfx          = $is('sound_effects.*', 'sound_effects.category', 'sound_categories.*', 'sound_tags.*', 'sound_licenses.*', 'sound_subcategories.*');
@endphp

<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <!-- Sidebar Header -->
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">
                <!-- Logo -->
                <div class="logo">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('assets/compiled/svg/logo.svg') }}" alt="BeatHive Logo" class="logo-img">
                    </a>
                </div>
                
                <!-- Theme Toggle -->
                <div class="theme-toggle d-flex gap-2 align-items-center mt-2">
                    <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" class="iconify iconify--system-uicons" width="20" height="20" preserveAspectRatio="xMidYMid meet" viewBox="0 0 21 21">
                        <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2" opacity=".3"></path>
                            <g transform="translate(-210 -1)">
                                <path d="M220.5 2.5v2m6.5.5l-1.5 1.5"></path>
                                <circle cx="220.5" cy="11.5" r="4"></circle>
                                <path d="m214 5l1.5 1.5m5 14v-2m6.5-.5l-1.5-1.5M214 18l1.5-1.5m-4-5h2m14 0h2"></path>
                            </g>
                        </g>
                    </svg>
                    
                    <div class="form-check form-switch fs-6">
                        <input class="form-check-input me-0" type="checkbox" id="toggle-dark" style="cursor: pointer">
                        <label class="form-check-label"></label>
                    </div>
                    
                    <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" class="iconify iconify--mdi" width="20" height="20" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                        <path fill="currentColor" d="m17.75 4.09l-2.53 1.94l.91 3.06l-2.63-1.81l-2.63 1.81l.91-3.06l-2.53-1.94L12.44 4l1.06-3l1.06 3l3.19.09m3.5 6.91l-1.64 1.25l.59 1.98l-1.7-1.17l-1.7 1.17l.59-1.98L15.75 11l2.06-.05L18.5 9l.69 1.95l2.06.05m-2.28 4.95c.83-.08 1.72 1.1 1.19 1.85c-.32.45-.66.87-1.08 1.27C15.17 23 8.84 23 4.94 19.07c-3.91-3.9-3.91-10.24 0-14.14c.4-.4.82-.76 1.27-1.08c.75-.53 1.93.36 1.85 1.19c-.27 2.86.69 5.83 2.89 8.02a9.96 9.96 0 0 0 8.02 2.89m-1.64 2.02a12.08 12.08 0 0 1-7.8-3.47c-2.17-2.19-3.33-5-3.49-7.82c-2.81 3.14-2.7 7.96.31 10.98c3.02 3.01 7.84 3.12 10.98.31Z"></path>
                    </svg>
                </div>
                
                <!-- Sidebar Toggler (Mobile) -->
                <div class="sidebar-toggler x">
                    <a href="#" class="sidebar-hide d-xl-none d-block">
                        <i class="bi bi-x bi-middle"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>

                <!-- Dashboard -->
                <li class="sidebar-item {{ $is('home', 'dashboard') ? 'active' : '' }}">
                    <a href="{{ Route::has('index') ? route('index') : url('/dashboard') }}" class='sidebar-link'>
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- =====================[ MUSIC MANAGEMENT ]===================== -->
                @if($canManageMusic)
                    <li class="sidebar-title">Music</li>

                    <li class="sidebar-item has-sub {{ $activeMusic ? 'active' : '' }}">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-music-note-list"></i>
                            <span>Manage Music</span>
                        </a>
                        <ul class="submenu {{ $activeMusic ? 'active' : '' }}">
                            <li class="submenu-item {{ $is('tracks.index') ? 'active' : '' }}">
                                <a href="{{ Route::has('tracks.index') ? route('tracks.index') : '#' }}" class="submenu-link">All Tracks</a>
                            </li>
                            <li class="submenu-item {{ $is('tracks.create') ? 'active' : '' }}">
                                <a href="{{ Route::has('tracks.create') ? route('tracks.create') : '#' }}" class="submenu-link">Add Music</a>
                            </li>
                            <li class="submenu-item {{ $is('genres.*') ? 'active' : '' }}">
                                <a href="{{ Route::has('genres.index') ? route('genres.index') : '#' }}" class="submenu-link">Genres</a>
                            </li>
                            <li class="submenu-item {{ $is('albums.*') ? 'active' : '' }}">
                                <a href="{{ Route::has('albums.index') ? route('albums.index') : '#' }}" class="submenu-link">Moods & Themes</a>
                            </li>
                        </ul>
                    </li>
                @endif

                <!-- =====================[ SFX & AUDIO MANAGEMENT ]===================== -->
                @if($canManageSfx)
                    <li class="sidebar-title">SFX & Audio</li>

                    <!-- Soundscoring -->
                    <li class="sidebar-item has-sub {{ $activeSoundscoring ? 'active' : '' }}">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-file-earmark-music"></i>
                            <span>Soundscoring</span>
                        </a>
                        <ul class="submenu {{ $activeSoundscoring ? 'active' : '' }}">
                            <li class="submenu-item {{ $is('soundscoring') ? 'active' : '' }}">
                                <a href="{{ Route::has('soundscoring') ? route('soundscoring') : '#' }}" class="submenu-link">All Soundscoring</a>
                            </li>
                            <li class="submenu-item {{ $is('sound_effects.create') && request('category') == 'soundscoring' ? 'active' : '' }}">
                                <a href="{{ Route::has('sound_effects.create') ? route('sound_effects.create', ['category' => 'soundscoring']) : '#' }}" class="submenu-link">Add New</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Ambience -->
                    <li class="sidebar-item has-sub {{ $activeAmbience ? 'active' : '' }}">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-cloud-sun"></i>
                            <span>Ambience</span>
                        </a>
                        <ul class="submenu {{ $activeAmbience ? 'active' : '' }}">
                            <li class="submenu-item {{ $is('ambience') ? 'active' : '' }}">
                                <a href="{{ Route::has('ambience') ? route('ambience') : '#' }}" class="submenu-link">All Ambience</a>
                            </li>
                            <li class="submenu-item {{ $is('sound_effects.create') && request('category') == 'ambience' ? 'active' : '' }}">
                                <a href="{{ Route::has('sound_effects.create') ? route('sound_effects.create', ['category' => 'ambience']) : '#' }}" class="submenu-link">Add New</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Soundscape -->
                    <li class="sidebar-item has-sub {{ $activeSoundscape ? 'active' : '' }}">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-globe-americas"></i>
                            <span>Soundscape</span>
                        </a>
                        <ul class="submenu {{ $activeSoundscape ? 'active' : '' }}">
                            <li class="submenu-item {{ $is('soundscape') ? 'active' : '' }}">
                                <a href="{{ Route::has('soundscape') ? route('soundscape') : '#' }}" class="submenu-link">All Soundscape</a>
                            </li>
                            <li class="submenu-item {{ $is('sound_effects.create') && request('category') == 'soundscape' ? 'active' : '' }}">
                                <a href="{{ Route::has('sound_effects.create') ? route('sound_effects.create', ['category' => 'soundscape']) : '#' }}" class="submenu-link">Add New</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Foley -->
                    <li class="sidebar-item has-sub {{ $activeFoley ? 'active' : '' }}">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-ear"></i>
                            <span>Foley</span>
                        </a>
                        <ul class="submenu {{ $activeFoley ? 'active' : '' }}">
                            <li class="submenu-item {{ $is('foley') ? 'active' : '' }}">
                                <a href="{{ Route::has('foley') ? route('foley') : '#' }}" class="submenu-link">All Foley</a>
                            </li>
                            <li class="submenu-item {{ $is('sound_effects.create') && request('category') == 'foley' ? 'active' : '' }}">
                                <a href="{{ Route::has('sound_effects.create') ? route('sound_effects.create', ['category' => 'foley']) : '#' }}" class="submenu-link">Add New</a>
                            </li>
                        </ul>
                    </li>

                    <!-- General SFX & Master Data -->
                    <li class="sidebar-item has-sub {{ $activeSfx ? 'active' : '' }}">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-soundwave"></i>
                            <span>General SFX</span>
                        </a>
                        <ul class="submenu {{ $activeSfx ? 'active' : '' }}">
                            <li class="submenu-item {{ $is('sound_effects.index') ? 'active' : '' }}">
                                <a href="{{ Route::has('sound_effects.index') ? route('sound_effects.index') : '#' }}" class="submenu-link">Browse All</a>
                            </li>
                            <li class="submenu-item {{ $is('sound_effects.create') && !request('category') ? 'active' : '' }}">
                                <a href="{{ Route::has('sound_effects.create') ? route('sound_effects.create') : '#' }}" class="submenu-link">Add SFX</a>
                            </li>
                            
                            <!-- MASTER DATA (Admin Only) -->
                            @if($isAdmin)
                                <li class="submenu-item mt-2">
                                    <hr class="dropdown-divider">
                                </li>
                                <li class="submenu-item">
                                    <h6 class="dropdown-header">Master Data</h6>
                                </li>
                                
                                <li class="submenu-item {{ $is('sound_categories.*') ? 'active' : '' }}">
                                    <a href="{{ Route::has('sound_categories.index') ? route('sound_categories.index') : '#' }}" class="submenu-link">Categories</a>
                                </li>
                                <li class="submenu-item {{ $is('sound_tags.*') ? 'active' : '' }}">
                                    <a href="{{ Route::has('sound_tags.index') ? route('sound_tags.index') : '#' }}" class="submenu-link">Tags</a>
                                </li>
                                <li class="submenu-item {{ $is('sound_licenses.*') ? 'active' : '' }}">
                                    <a href="{{ Route::has('sound_licenses.index') ? route('sound_licenses.index') : '#' }}" class="submenu-link">Licenses</a>
                                </li>
                                <li class="submenu-item {{ $is('sound_subcategories.*') ? 'active' : '' }}">
                                    <a href="{{ Route::has('sound_subcategories.index') ? route('sound_subcategories.index') : '#' }}" class="submenu-link">Subcategories</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                <!-- =====================[ ADMIN ONLY SYSTEM ]===================== -->
                @if($isAdmin)
                    <li class="sidebar-title">System</li>
                    
                    <li class="sidebar-item {{ $is('author.*') ? 'active' : '' }}">
                        <a href="{{ Route::has('author.index') ? route('author.index') : '#' }}" class='sidebar-link'>
                            <i class="bi bi-people-fill"></i>
                            <span>Manage Authors</span>
                        </a>
                    </li>
                @endif

                <!-- =====================[ ACCOUNT ]===================== -->
                <li class="sidebar-title">Account</li>
                
                <li class="sidebar-item">
                    <form method="POST" action="{{ route('logout') }}" id="logout-form">
                        @csrf
                        <a href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
                           class='sidebar-link text-danger'>
                            <i class="bi bi-box-arrow-left"></i>
                            <span>Logout</span>
                        </a>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>