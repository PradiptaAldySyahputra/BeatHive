{{-- PARTIALS/NAVBAR.BLADE.PHP --}}
@php
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Facades\Auth;

    // Helper: cocokkan rute aktif
    $is = fn (...$patterns) => request()->routeIs($patterns);

    // Role constants
    $ROLE_ADMIN  = 1;
    $ROLE_AUTHOR = 2;
    $ROLE_USER   = 3;

    $user = Auth::user();
    $role = (int) ($user->role ?? $ROLE_USER);

    $isAdmin  = $user && $role === $ROLE_ADMIN;
    $isAuthor = $user && $role === $ROLE_AUTHOR;
    $isRegularUser = $user && $role === $ROLE_USER;

    // Permissions
    $canManageMusic = $isAdmin || $isAuthor;
    $canManageSfx   = $isAdmin || $isAuthor;

    // Active flags
    $activeDashboard = $is('home', 'dashboard');
    $activeMusic       = $is('tracks.*', 'genres.*', 'albums.*', 'music.*');
    $activeSoundscoring = $is('soundscoring');
    $activeAmbience    = $is('ambience');
    $activeSoundscape  = $is('soundscape');
    $activeFoley       = $is('foley');
    $activeSfx         = $is('sound_effects.*', 'sound_effects.category');
    $activeSfxMaster   = $is('sound_categories.*', 'sound_tags.*', 'sound_licenses.*', 'sound_subcategories.*');
    $activeSaved   = $is('saved.*', 'favorites.*');

    // Active classes
    $activeLi   = 'active';
    $activeLink = 'is-active';
@endphp

<nav class="main-navbar">
    <div class="container">
        <ul class="nav-menu">
            <!-- DASHBOARD -->
            <li class="menu-item {{ $activeDashboard ? $activeLi : '' }}">
                <a href="{{ Route::has('index') ? route('index') : url('/dashboard') }}"
                   class="menu-link {{ $activeDashboard ? $activeLink : '' }}">
                    <span><i class="bi bi-grid-fill"></i> Dashboard</span>
                </a>
            </li>

            <!-- MUSIC -->
            @if($canManageMusic)
                <!-- ADMIN/AUTHOR: Dropdown Menu -->
                <li class="menu-item has-sub {{ $activeMusic ? $activeLi : '' }}">
                    <a href="#" class="menu-link {{ $activeMusic ? $activeLink : '' }}">
                        <span><i class="bi bi-music-note-list"></i> Music</span>
                        <i class="bi bi-chevron-down dropdown-icon"></i>
                    </a>
                    <div class="submenu">
                        <div class="submenu-group-wrapper">
                            <ul class="submenu-group">
                                <li class="submenu-item">
                                    <a href="{{ Route::has('tracks.index') ? route('tracks.index') : '#' }}"
                                       class="submenu-link {{ $is('tracks.index','tracks.show','tracks.edit') ? $activeLink : '' }}">
                                        <i class="bi bi-music-note-beamed me-1"></i> All Music Tracks
                                    </a>
                                </li>
                                <li class="submenu-item">
                                    <a href="{{ Route::has('tracks.create') ? route('tracks.create') : '#' }}"
                                       class="submenu-link {{ $is('tracks.create') ? $activeLink : '' }}">
                                        <i class="bi bi-plus-circle me-1"></i> Add Music
                                    </a>
                                </li>
                                <li class="submenu-item">
                                    <a href="{{ Route::has('genres.index') ? route('genres.index') : '#' }}"
                                       class="submenu-link {{ $is('genres.*') ? $activeLink : '' }}">
                                        <i class="bi bi-tags me-1"></i> Genres
                                    </a>
                                </li>
                                <li class="submenu-item">
                                    <a href="{{ Route::has('albums.index') ? route('albums.index') : '#' }}"
                                       class="submenu-link {{ $is('albums.*') ? $activeLink : '' }}">
                                        <i class="bi bi-emoji-smile me-1"></i> Moods
                                    </a>
                                </li>
                                <li class="submenu-item">
                                    <a href="{{ Route::has('albums.index') ? route('albums.index') : '#' }}"
                                       class="submenu-link {{ $is('albums.*') ? $activeLink : '' }}">
                                        <i class="bi bi-palette me-1"></i> Themes
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </li>
            @else
                <!-- USER REGULAR: Single Link -->
                <li class="menu-item {{ $activeMusic ? $activeLi : '' }}">
                    <a href="{{ Route::has('tracks.index') ? route('tracks.index') : '#' }}"
                       class="menu-link {{ $activeMusic ? $activeLink : '' }}">
                        <span><i class="bi bi-music-note-list"></i> Music</span>
                    </a>
                </li>
            @endif

            <!-- SOUND FX CATEGORIES -->
            
            <!-- Soundscoring -->
            @if($canManageSfx)
                <li class="menu-item has-sub {{ $activeSoundscoring ? $activeLi : '' }}">
                    <a href="#" class="menu-link {{ $activeSoundscoring ? $activeLink : '' }}">
                        <span><i class="bi bi-file-earmark-music"></i> Soundscoring</span>
                        <i class="bi bi-chevron-down dropdown-icon"></i>
                    </a>
                    <div class="submenu">
                        <ul class="submenu-group">
                            <li class="submenu-item">
                                <a href="{{ Route::has('soundscoring') ? route('soundscoring') : '#' }}"
                                   class="submenu-link {{ $is('soundscoring') ? $activeLink : '' }}">
                                    <i class="bi bi-collection me-1"></i> All Soundscoring
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ Route::has('sound_effects.create') ? route('sound_effects.create', ['category' => 'soundscoring']) : '#' }}"
                                   class="submenu-link {{ $is('sound_effects.create') ? $activeLink : '' }}">
                                    <i class="bi bi-plus-circle me-1"></i> Add Soundscoring
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @else
                <li class="menu-item {{ $activeSoundscoring ? $activeLi : '' }}">
                    <a href="{{ Route::has('soundscoring') ? route('soundscoring') : '#' }}"
                       class="menu-link {{ $activeSoundscoring ? $activeLink : '' }}">
                        <span><i class="bi bi-file-earmark-music"></i> Soundscoring</span>
                    </a>
                </li>
            @endif

            <!-- Ambience -->
            @if($canManageSfx)
                <li class="menu-item has-sub {{ $activeAmbience ? $activeLi : '' }}">
                    <a href="#" class="menu-link {{ $activeAmbience ? $activeLink : '' }}">
                        <span><i class="bi bi-cloud-sun"></i> Ambience</span>
                        <i class="bi bi-chevron-down dropdown-icon"></i>
                    </a>
                    <div class="submenu">
                        <ul class="submenu-group">
                            <li class="submenu-item">
                                <a href="{{ Route::has('ambience') ? route('ambience') : '#' }}"
                                   class="submenu-link {{ $is('ambience') ? $activeLink : '' }}">
                                    <i class="bi bi-collection me-1"></i> All Ambience
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ Route::has('sound_effects.create') ? route('sound_effects.create', ['category' => 'ambience']) : '#' }}"
                                   class="submenu-link {{ $is('sound_effects.create') ? $activeLink : '' }}">
                                    <i class="bi bi-plus-circle me-1"></i> Add Ambience
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @else
                <li class="menu-item {{ $activeAmbience ? $activeLi : '' }}">
                    <a href="{{ Route::has('ambience') ? route('ambience') : '#' }}"
                       class="menu-link {{ $activeAmbience ? $activeLink : '' }}">
                        <span><i class="bi bi-cloud-sun"></i> Ambience</span>
                    </a>
                </li>
            @endif

            <!-- Soundscape -->
            @if($canManageSfx)
                <li class="menu-item has-sub {{ $activeSoundscape ? $activeLi : '' }}">
                    <a href="#" class="menu-link {{ $activeSoundscape ? $activeLink : '' }}">
                        <span><i class="bi bi-globe-americas"></i> Soundscape</span>
                        <i class="bi bi-chevron-down dropdown-icon"></i>
                    </a>
                    <div class="submenu">
                        <ul class="submenu-group">
                            <li class="submenu-item">
                                <a href="{{ Route::has('soundscape') ? route('soundscape') : '#' }}"
                                   class="submenu-link {{ $is('soundscape') ? $activeLink : '' }}">
                                    <i class="bi bi-collection me-1"></i> All Soundscape
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ Route::has('sound_effects.create') ? route('sound_effects.create', ['category' => 'soundscape']) : '#' }}"
                                   class="submenu-link {{ $is('sound_effects.create') ? $activeLink : '' }}">
                                    <i class="bi bi-plus-circle me-1"></i> Add Soundscape
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @else
                <li class="menu-item {{ $activeSoundscape ? $activeLi : '' }}">
                    <a href="{{ Route::has('soundscape') ? route('soundscape') : '#' }}"
                       class="menu-link {{ $activeSoundscape ? $activeLink : '' }}">
                        <span><i class="bi bi-globe-americas"></i> Soundscape</span>
                    </a>
                </li>
            @endif

            <!-- Foley -->
            @if($canManageSfx)
                <li class="menu-item has-sub {{ $activeFoley ? $activeLi : '' }}">
                    <a href="#" class="menu-link {{ $activeFoley ? $activeLink : '' }}">
                        <span><i class="bi bi-ear"></i> Foley</span>
                        <i class="bi bi-chevron-down dropdown-icon"></i>
                    </a>
                    <div class="submenu">
                        <ul class="submenu-group">
                            <li class="submenu-item">
                                <a href="{{ Route::has('foley') ? route('foley') : '#' }}"
                                   class="submenu-link {{ $is('foley') ? $activeLink : '' }}">
                                    <i class="bi bi-collection me-1"></i> All Foley
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ Route::has('sound_effects.create') ? route('sound_effects.create', ['category' => 'foley']) : '#' }}"
                                   class="submenu-link {{ $is('sound_effects.create') ? $activeLink : '' }}">
                                    <i class="bi bi-plus-circle me-1"></i> Add Foley
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @else
                <li class="menu-item {{ $activeFoley ? $activeLi : '' }}">
                    <a href="{{ Route::has('foley') ? route('foley') : '#' }}"
                       class="menu-link {{ $activeFoley ? $activeLink : '' }}">
                        <span><i class="bi bi-ear"></i> Foley</span>
                    </a>
                </li>
            @endif

            <!-- ALL SFX (General) -->
            @if($canManageSfx)
                <li class="menu-item has-sub {{ $activeSfx ? $activeLi : '' }}">
                    <a href="#" class="menu-link {{ $activeSfx ? $activeLink : '' }}">
                        <span><i class="bi bi-soundwave"></i> All SFX</span>
                        <i class="bi bi-chevron-down dropdown-icon"></i>
                    </a>
                    <div class="submenu">
                        <ul class="submenu-group">
                            <li class="submenu-item">
                                <a href="{{ Route::has('sound_effects.index') ? route('sound_effects.index') : '#' }}"
                                   class="submenu-link {{ $is('sound_effects.index','sound_effects.show','sound_effects.edit') ? $activeLink : '' }}">
                                    <i class="bi bi-collection me-1"></i> Browse All SFX
                                </a>
                            </li>
                            <li class="submenu-item">
                                <a href="{{ Route::has('sound_effects.create') ? route('sound_effects.create') : '#' }}"
                                   class="submenu-link {{ $is('sound_effects.create') ? $activeLink : '' }}">
                                    <i class="bi bi-plus-circle me-1"></i> Add New SFX
                                </a>
                            </li>
                            
                            @if($isAdmin)
                                <li class="submenu-item">
                                    <a href="{{ Route::has('sound_categories.index') ? route('sound_categories.index') : '#' }}"
                                       class="submenu-link {{ $is('sound_categories.*') ? $activeLink : '' }}">
                                        <i class="bi bi-folder-fill me-1"></i> SFX Categories
                                    </a>
                                </li>
                                <li class="submenu-item">
                                    <a href="{{ Route::has('sound_tags.index') ? route('sound_tags.index') : '#' }}"
                                       class="submenu-link {{ $is('sound_tags.*') ? $activeLink : '' }}">
                                        <i class="bi bi-tags-fill me-1"></i> SFX Tags
                                    </a>
                                </li>
                                <li class="submenu-item">
                                    <a href="{{ Route::has('sound_licenses.index') ? route('sound_licenses.index') : '#' }}"
                                       class="submenu-link {{ $is('sound_licenses.*') ? $activeLink : '' }}">
                                        <i class="bi bi-award-fill me-1"></i> Licenses
                                    </a>
                                </li>
                                <li class="submenu-item">
                                    <a href="{{ Route::has('sound_subcategories.index') ? route('sound_subcategories.index') : '#' }}"
                                       class="submenu-link {{ $is('sound_subcategories.*') ? $activeLink : '' }}">
                                        <i class="bi bi-diagram-3-fill me-1"></i> Subcategories
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </li>
            @else
                <li class="menu-item {{ $activeSfx ? $activeLi : '' }}">
                    <a href="{{ Route::has('sound_effects.index') ? route('sound_effects.index') : '#' }}"
                       class="menu-link {{ $activeSfx ? $activeLink : '' }}">
                        <span><i class="bi bi-soundwave"></i> All SFX</span>
                    </a>
                </li>
            @endif

            <!-- ADMIN ONLY -->
            @if($isAdmin)
                <li class="menu-item {{ request()->routeIs('author.*') ? $activeLi : '' }}">
                    <a href="{{ route('author.index') }}"
                      class="menu-link {{ request()->routeIs('author.*') ? $activeLink : '' }}">
                        <span><i class="bi bi-people-fill"></i> Authors</span>
                    </a>
                </li>
            @endif

            <!-- USER ONLY MENU -->
            @if($isRegularUser)
                <li class="menu-item {{ $activeSaved ? $activeLi : '' }}">
                    <a href="{{ Route::has('saved.index')
                                ? route('saved.index')
                                : (Route::has('favorites.index') ? route('favorites.index') : '#') }}"
                       class="menu-link {{ $activeSaved ? $activeLink : '' }}">
                        <span><i class="bi bi-bookmark-heart-fill"></i> Saved</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>
</nav>