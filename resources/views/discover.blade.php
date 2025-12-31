<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BeatHive - Discover Music & Sound Effects</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="bh-nav">
        <div class="bh-container">
            <div class="bh-nav-inner">
                <a href="{{ route('discover') }}" class="bh-logo">
                    <i class="fas fa-headphones-alt"></i>
                    <span>Beat<span class="bh-logo-accent">Hive</span></span>
                </a>
                
                <div class="bh-nav-links">
                    <a href="#music" class="bh-nav-link">Music</a>
                    <a href="#soundscoring" class="bh-nav-link">Soundscoring</a>
                    <a href="#ambience" class="bh-nav-link">Ambience</a>
                    <a href="#soundscape" class="bh-nav-link">Soundscape</a>
                    <a href="#foley" class="bh-nav-link">Foley</a>
                    <a href="#sfx" class="bh-nav-link">SFX</a>
                </div>
                
                <div class="bh-nav-actions">
                    <div class="bh-search-bar">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search tracks, effects..." id="globalSearch">
                    </div>
                    <a href="{{ route('profile.index') }}" class="bh-btn bh-btn-text">
                        <i class="fas fa-user-circle"></i>
                    </a>
                </div>
                
                <button class="bh-menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bh-hero">
        <div class="bh-container">
            <div class="bh-hero-content">
                <h1 class="bh-hero-title">Welcome to Your Audio Library</h1>
                <p class="bh-hero-subtitle">
                    Browse thousands of professional music tracks and sound effects. 
                    Everything you need for your creative projects.
                </p>
                
                <div class="bh-hero-stats">
                    <div class="bh-stat">
                        <div class="bh-stat-number">{{ $totalTracks ?? '10,000' }}+</div>
                        <div class="bh-stat-label">Music Tracks</div>
                    </div>
                    <div class="bh-stat">
                        <div class="bh-stat-number">25,000+</div>
                        <div class="bh-stat-label">Sound Effects</div>
                    </div>
                    <div class="bh-stat">
                        <div class="bh-stat-number">Unlimited</div>
                        <div class="bh-stat-label">Downloads</div>
                    </div>
                </div>
                
                <div class="bh-hero-actions">
                    <a href="#music" class="bh-btn bh-btn-primary bh-btn-lg">
                        <i class="fas fa-music"></i> Browse Music
                    </a>
                    <a href="#sfx" class="bh-btn bh-btn-outline bh-btn-lg">
                        <i class="fas fa-soundwave"></i> Browse SFX
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Categories -->
    <section class="bh-quick-categories">
        <div class="bh-container">
            <div class="bh-categories-grid">
                <a href="{{ route('tracks.index') }}" class="bh-category-card">
                    <div class="bh-category-icon">
                        <i class="fas fa-music"></i>
                    </div>
                    <h3>Music</h3>
                    <p>Royalty-free tracks for any project</p>
                    <span class="bh-category-count">{{ $totalTracks ?? '10,000' }}+ tracks</span>
                </a>
                
                <a href="{{ route('soundscoring') }}" class="bh-category-card">
                    <div class="bh-category-icon">
                        <i class="fas fa-file-audio"></i>
                    </div>
                    <h3>Soundscoring</h3>
                    <p>Cinematic scores and effects</p>
                    <span class="bh-category-count">1,240+ files</span>
                </a>
                
                <a href="{{ route('ambience') }}" class="bh-category-card">
                    <div class="bh-category-icon">
                        <i class="fas fa-cloud-sun"></i>
                    </div>
                    <h3>Ambience</h3>
                    <p>Environmental backgrounds</p>
                    <span class="bh-category-count">3,450+ files</span>
                </a>
                
                <a href="{{ route('soundscape') }}" class="bh-category-card">
                    <div class="bh-category-icon">
                        <i class="fas fa-globe-americas"></i>
                    </div>
                    <h3>Soundscape</h3>
                    <p>Complete audio environments</p>
                    <span class="bh-category-count">890+ files</span>
                </a>
                
                <a href="{{ route('foley') }}" class="bh-category-card">
                    <div class="bh-category-icon">
                        <i class="fas fa-ear"></i>
                    </div>
                    <h3>Foley</h3>
                    <p>Everyday sound effects</p>
                    <span class="bh-category-count">5,670+ files</span>
                </a>
                
                <a href="{{ route('sound_effects.index') }}" class="bh-category-card">
                    <div class="bh-category-icon">
                        <i class="fas fa-soundwave"></i>
                    </div>
                    <h3>All SFX</h3>
                    <p>Complete sound effects library</p>
                    <span class="bh-category-count">25,000+ files</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Music Section -->
    <section id="music" class="bh-section">
        <div class="bh-container">
            <div class="bh-section-header">
                <div class="bh-section-title-group">
                    <h2 class="bh-section-title">Featured Music</h2>
                    <p class="bh-section-subtitle">Popular tracks from our library</p>
                </div>
                <a href="{{ route('tracks.index') }}" class="bh-link">
                    View All Music <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="bh-tracks-grid">
                @forelse($tracks as $track)
                <div class="bh-track-card">
                    <div class="bh-track-image">
                        <img src="{{ $track->cover_image ?? 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80' }}" alt="{{ $track->title }}">
                        <button class="bh-play-btn">
                            <i class="fas fa-play"></i>
                        </button>
                    </div>
                    <div class="bh-track-content">
                        <div class="bh-track-header">
                            <span class="bh-track-badge">{{ $track->genre->name ?? 'Unknown' }}</span>
                            <span class="bh-track-time">{{ $track->duration ?? '3:45' }}</span>
                        </div>
                        <h3 class="bh-track-title">{{ $track->title }}</h3>
                        <p class="bh-track-artist">{{ $track->artist }}</p>
                    </div>
                </div>
                @empty
                <!-- Fallback tracks -->
                <div class="bh-track-card">
                    <div class="bh-track-image">
                        <img src="https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Lo-Fi music">
                        <button class="bh-play-btn">
                            <i class="fas fa-play"></i>
                        </button>
                    </div>
                    <div class="bh-track-content">
                        <div class="bh-track-header">
                            <span class="bh-track-badge">Lo-Fi</span>
                            <span class="bh-track-time">3:42</span>
                        </div>
                        <h3 class="bh-track-title">Urban Dreams</h3>
                        <p class="bh-track-artist">Echo Wave</p>
                    </div>
                </div>
                
                <div class="bh-track-card">
                    <div class="bh-track-image">
                        <img src="https://images.unsplash.com/photo-1511379938547-c1f69419868d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Synthwave music">
                        <button class="bh-play-btn">
                            <i class="fas fa-play"></i>
                        </button>
                    </div>
                    <div class="bh-track-content">
                        <div class="bh-track-header">
                            <span class="bh-track-badge">Synthwave</span>
                            <span class="bh-track-time">4:20</span>
                        </div>
                        <h3 class="bh-track-title">Midnight Drive</h3>
                        <p class="bh-track-artist">Synth Collective</p>
                    </div>
                </div>
                
                <div class="bh-track-card">
                    <div class="bh-track-image">
                        <img src="https://images.unsplash.com/photo-1470225620780-dba8ba36b745?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Ambient music">
                        <button class="bh-play-btn">
                            <i class="fas fa-play"></i>
                        </button>
                    </div>
                    <div class="bh-track-content">
                        <div class="bh-track-header">
                            <span class="bh-track-badge">Ambient</span>
                            <span class="bh-track-time">5:22</span>
                        </div>
                        <h3 class="bh-track-title">Coastal Breeze</h3>
                        <p class="bh-track-artist">Ocean Echo</p>
                    </div>
                </div>
                
                <div class="bh-track-card">
                    <div class="bh-track-image">
                        <img src="https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Electronic music">
                        <button class="bh-play-btn">
                            <i class="fas fa-play"></i>
                        </button>
                    </div>
                    <div class="bh-track-content">
                        <div class="bh-track-header">
                            <span class="bh-track-badge">Electronic</span>
                            <span class="bh-track-time">3:58</span>
                        </div>
                        <h3 class="bh-track-title">Digital Dawn</h3>
                        <p class="bh-track-artist">Neon Future</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Sound Effects Sections -->
    <section id="sfx" class="bh-section bh-section-dark">
        <div class="bh-container">
            <div class="bh-section-header bh-text-center">
                <h2 class="bh-section-title">Sound Effects Library</h2>
                <p class="bh-section-subtitle">Professional SFX for your projects</p>
            </div>
            
            <div class="bh-sfx-grid">
                <div id="soundscoring" class="bh-sfx-category">
                    <div class="bh-sfx-header">
                        <div class="bh-sfx-icon">
                            <i class="fas fa-file-audio"></i>
                        </div>
                        <div class="bh-sfx-info">
                            <h3>Soundscoring</h3>
                            <p>Cinematic scores and musical effects</p>
                        </div>
                    </div>
                    <div class="bh-sfx-content">
                        <p>Perfect for film, video games, and trailers. Epic orchestral scores to subtle ambient textures.</p>
                        <a href="{{ route('soundscoring') }}" class="bh-btn bh-btn-outline">
                            Browse Soundscoring
                        </a>
                    </div>
                </div>
                
                <div id="ambience" class="bh-sfx-category">
                    <div class="bh-sfx-header">
                        <div class="bh-sfx-icon">
                            <i class="fas fa-cloud-sun"></i>
                        </div>
                        <div class="bh-sfx-info">
                            <h3>Ambience</h3>
                            <p>Environmental and atmospheric sounds</p>
                        </div>
                    </div>
                    <div class="bh-sfx-content">
                        <p>City streets, forest trails, coffee shops, rain storms. Set the perfect atmosphere for any scene.</p>
                        <a href="{{ route('ambience') }}" class="bh-btn bh-btn-outline">
                            Browse Ambience
                        </a>
                    </div>
                </div>
                
                <div id="soundscape" class="bh-sfx-category">
                    <div class="bh-sfx-header">
                        <div class="bh-sfx-icon">
                            <i class="fas fa-globe-americas"></i>
                        </div>
                        <div class="bh-sfx-info">
                            <h3>Soundscape</h3>
                            <p>Complete environmental audio</p>
                        </div>
                    </div>
                    <div class="bh-sfx-content">
                        <p>Immersive audio environments from tropical rainforests to bustling marketplaces.</p>
                        <a href="{{ route('soundscape') }}" class="bh-btn bh-btn-outline">
                            Browse Soundscape
                        </a>
                    </div>
                </div>
                
                <div id="foley" class="bh-sfx-category">
                    <div class="bh-sfx-header">
                        <div class="bh-sfx-icon">
                            <i class="fas fa-ear"></i>
                        </div>
                        <div class="bh-sfx-info">
                            <h3>Foley</h3>
                            <p>Everyday sound effects</p>
                        </div>
                    </div>
                    <div class="bh-sfx-content">
                        <p>Footsteps, door creaks, glass breaking, paper rustling. All the details that bring scenes to life.</p>
                        <a href="{{ route('foley') }}" class="bh-btn bh-btn-outline">
                            Browse Foley
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="bh-text-center mt-4">
                <a href="{{ route('sound_effects.index') }}" class="bh-btn bh-btn-primary">
                    <i class="fas fa-soundwave"></i> Browse All SFX Library
                </a>
            </div>
        </div>
    </section>

    <!-- Recently Added -->
    <section class="bh-section">
        <div class="bh-container">
            <div class="bh-section-header">
                <h2 class="bh-section-title">Recently Added</h2>
                <a href="{{ route('tracks.index') }}?sort=newest" class="bh-link">
                    View All New <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="bh-recent-grid">
                @forelse($tracks->take(3) as $track)
                <div class="bh-recent-item">
                    <div class="bh-recent-image">
                        <img src="{{ $track->cover_image ?? 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80' }}" alt="{{ $track->title }}">
                    </div>
                    <div class="bh-recent-content">
                        <span class="bh-recent-badge">New</span>
                        <h3>{{ $track->title }}</h3>
                        <p>{{ $track->artist }} • {{ $track->genre->name ?? 'Unknown' }}</p>
                        <div class="bh-recent-actions">
                            <button class="bh-btn bh-btn-text">
                                <i class="fas fa-play"></i> Preview
                            </button>
                            <button class="bh-btn bh-btn-primary btn-sm">
                                <i class="fas fa-download"></i> Download
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <!-- Fallback recent items -->
                <div class="bh-recent-item">
                    <div class="bh-recent-image">
                        <img src="https://images.unsplash.com/photo-1470225620780-dba8ba36b745?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Track">
                    </div>
                    <div class="bh-recent-content">
                        <span class="bh-recent-badge">New</span>
                        <h3>Ocean Waves</h3>
                        <p>Nature Sounds • Ambience</p>
                        <div class="bh-recent-actions">
                            <button class="bh-btn bh-btn-text">
                                <i class="fas fa-play"></i> Preview
                            </button>
                            <button class="bh-btn bh-btn-primary btn-sm">
                                <i class="fas fa-download"></i> Download
                            </button>
                        </div>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Audio Player -->
    <div class="bh-audio-player" id="audioPlayer">
        <div class="bh-player-content">
            <div class="bh-player-info">
                <div class="bh-player-title">Select a track to play</div>
                <div class="bh-player-artist">BeatHive</div>
            </div>
            
            <div class="bh-player-controls">
                <button class="bh-player-btn" id="prevBtn">
                    <i class="fas fa-step-backward"></i>
                </button>
                <button class="bh-player-btn bh-player-btn-primary" id="playBtn">
                    <i class="fas fa-play"></i>
                </button>
                <button class="bh-player-btn" id="nextBtn">
                    <i class="fas fa-step-forward"></i>
                </button>
            </div>
            
            <div class="bh-player-progress">
                <div class="bh-progress-bar">
                    <div class="bh-progress-fill" id="progressFill"></div>
                </div>
                <div class="bh-time-display">
                    <span id="currentTime">0:00</span>
                    <span id="totalTime">0:00</span>
                </div>
            </div>
            
            <button class="bh-player-close" id="closePlayer">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <style>
        /* ===== SIMPLE DISCOVERY STYLES ===== */
        :root {
            --bh-primary: #667eea;
            --bh-primary-dark: #5a67d8;
            --bh-secondary: #764ba2;
            --bh-accent: #f59e0b;
            --bh-success: #10b981;
            --bh-bg-dark: #0a0a0a;
            --bh-bg-darker: #111111;
            --bh-bg-card: rgba(26, 26, 26, 0.8);
            --bh-text-primary: rgba(255, 255, 255, 0.95);
            --bh-text-secondary: rgba(255, 255, 255, 0.7);
            --bh-text-tertiary: rgba(255, 255, 255, 0.5);
            --bh-border: rgba(255, 255, 255, 0.1);
            --bh-border-light: rgba(255, 255, 255, 0.05);
            --bh-gradient: linear-gradient(135deg, var(--bh-primary) 0%, var(--bh-secondary) 100%);
            --bh-gradient-dark: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%);
            --bh-spacing-xs: 0.5rem;
            --bh-spacing-sm: 1rem;
            --bh-spacing-md: 2rem;
            --bh-spacing-lg: 3rem;
            --bh-spacing-xl: 4rem;
            --bh-spacing-2xl: 6rem;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bh-bg-dark);
            color: var(--bh-text-primary);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        .bh-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 var(--bh-spacing-md);
        }
        
        .bh-section {
            padding: var(--bh-spacing-2xl) 0;
        }
        
        .bh-section-dark {
            background: var(--bh-gradient-dark);
        }
        
        /* Navigation */
        .bh-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            padding: 1rem 0;
            border-bottom: 1px solid var(--bh-border);
        }
        
        .bh-nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .bh-logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--bh-text-primary);
            text-decoration: none;
        }
        
        .bh-logo i {
            color: var(--bh-primary);
        }
        
        .bh-logo-accent {
            color: var(--bh-primary);
        }
        
        .bh-nav-links {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }
        
        .bh-nav-link {
            color: var(--bh-text-secondary);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: color 0.3s ease;
            padding: 0.5rem 0;
        }
        
        .bh-nav-link:hover {
            color: var(--bh-text-primary);
        }
        
        .bh-nav-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .bh-search-bar {
            position: relative;
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 0.5rem 1rem;
            min-width: 200px;
        }
        
        .bh-search-bar i {
            color: var(--bh-text-tertiary);
            margin-right: 0.5rem;
        }
        
        .bh-search-bar input {
            background: transparent;
            border: none;
            color: var(--bh-text-primary);
            width: 100%;
            outline: none;
            font-size: 0.9rem;
        }
        
        .bh-search-bar input::placeholder {
            color: var(--bh-text-tertiary);
        }
        
        .bh-menu-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--bh-text-primary);
            font-size: 1.25rem;
            cursor: pointer;
        }
        
        /* Hero */
        .bh-hero {
            padding: 140px 0 80px;
            background: linear-gradient(135deg, rgba(10, 10, 10, 0.95), rgba(10, 10, 10, 0.9)),
                        url('https://images.unsplash.com/photo-1518609878373-06d740f60d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
        }
        
        .bh-hero-content {
            max-width: 800px;
        }
        
        .bh-hero-title {
            font-size: 3rem;
            margin-bottom: var(--bh-spacing-md);
            line-height: 1.2;
        }
        
        .bh-hero-subtitle {
            font-size: 1.25rem;
            color: var(--bh-text-secondary);
            margin-bottom: var(--bh-spacing-lg);
            max-width: 600px;
        }
        
        .bh-hero-stats {
            display: flex;
            gap: var(--bh-spacing-xl);
            margin-bottom: var(--bh-spacing-xl);
        }
        
        .bh-stat {
            text-align: center;
        }
        
        .bh-stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--bh-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
        }
        
        .bh-stat-label {
            font-size: 0.9rem;
            color: var(--bh-text-tertiary);
            margin-top: 0.5rem;
        }
        
        .bh-hero-actions {
            display: flex;
            gap: var(--bh-spacing-sm);
        }
        
        /* Quick Categories */
        .bh-quick-categories {
            padding: var(--bh-spacing-lg) 0;
            background: var(--bh-bg-darker);
        }
        
        .bh-categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }
        
        .bh-category-card {
            background: var(--bh-bg-card);
            border: 1px solid var(--bh-border);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
            color: var(--bh-text-primary);
            display: block;
        }
        
        .bh-category-card:hover {
            border-color: var(--bh-primary);
            transform: translateY(-2px);
            background: rgba(26, 26, 26, 0.9);
        }
        
        .bh-category-icon {
            width: 60px;
            height: 60px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: var(--bh-primary);
        }
        
        .bh-category-card h3 {
            margin-bottom: 0.5rem;
            font-size: 1.125rem;
        }
        
        .bh-category-card p {
            color: var(--bh-text-secondary);
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }
        
        .bh-category-count {
            color: var(--bh-primary);
            font-size: 0.875rem;
            font-weight: 600;
        }
        
        /* Section Header */
        .bh-section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: var(--bh-spacing-xl);
        }
        
        .bh-section-title-group {
            flex: 1;
        }
        
        .bh-section-title {
            font-size: 2rem;
            margin-bottom: var(--bh-spacing-sm);
        }
        
        .bh-section-subtitle {
            font-size: 1.125rem;
            color: var(--bh-text-secondary);
        }
        
        .bh-text-center {
            text-align: center;
        }
        
        .mt-4 {
            margin-top: var(--bh-spacing-md);
        }
        
        /* Buttons */
        .bh-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            font-size: 0.95rem;
            font-weight: 500;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .bh-btn-primary {
            background: var(--bh-gradient);
            color: white;
        }
        
        .bh-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        .bh-btn-outline {
            background: transparent;
            color: var(--bh-text-primary);
            border: 1px solid var(--bh-border);
        }
        
        .bh-btn-outline:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--bh-primary);
        }
        
        .bh-btn-text {
            background: transparent;
            color: var(--bh-text-primary);
            padding: 0.5rem 1rem;
        }
        
        .bh-btn-text:hover {
            color: var(--bh-primary);
        }
        
        .bh-btn-lg {
            padding: 1rem 2rem;
            font-size: 1.125rem;
        }
        
        .bh-btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
        
        .bh-link {
            color: var(--bh-primary);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: gap 0.3s ease;
        }
        
        .bh-link:hover {
            gap: 0.75rem;
        }
        
        /* Tracks Grid */
        .bh-tracks-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        
        .bh-track-card {
            background: var(--bh-bg-card);
            border: 1px solid var(--bh-border);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .bh-track-card:hover {
            transform: translateY(-4px);
            border-color: rgba(102, 126, 234, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        .bh-track-image {
            position: relative;
            height: 180px;
            overflow: hidden;
        }
        
        .bh-track-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .bh-play-btn {
            position: absolute;
            bottom: 1rem;
            right: 1rem;
            width: 44px;
            height: 44px;
            background: white;
            border: none;
            border-radius: 50%;
            color: var(--bh-primary);
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .bh-play-btn:hover {
            transform: scale(1.1);
        }
        
        .bh-track-content {
            padding: 1.5rem;
        }
        
        .bh-track-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
        }
        
        .bh-track-badge {
            background: rgba(102, 126, 234, 0.1);
            color: var(--bh-primary);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .bh-track-time {
            color: var(--bh-text-tertiary);
            font-size: 0.875rem;
        }
        
        .bh-track-title {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .bh-track-artist {
            color: var(--bh-text-tertiary);
            font-size: 0.875rem;
        }
        
        /* SFX Grid */
        .bh-sfx-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: var(--bh-spacing-xl);
        }
        
        .bh-sfx-category {
            background: var(--bh-bg-card);
            border: 1px solid var(--bh-border);
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .bh-sfx-category:hover {
            border-color: var(--bh-primary);
        }
        
        .bh-sfx-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .bh-sfx-icon {
            width: 50px;
            height: 50px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: var(--bh-primary);
        }
        
        .bh-sfx-info h3 {
            margin-bottom: 0.25rem;
        }
        
        .bh-sfx-info p {
            color: var(--bh-text-secondary);
            font-size: 0.875rem;
        }
        
        .bh-sfx-content p {
            margin-bottom: 1rem;
            color: var(--bh-text-secondary);
        }
        
        /* Recent Grid */
        .bh-recent-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 1.5rem;
        }
        
        .bh-recent-item {
            background: var(--bh-bg-card);
            border: 1px solid var(--bh-border);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .bh-recent-item:hover {
            transform: translateY(-2px);
        }
        
        .bh-recent-image {
            height: 150px;
            overflow: hidden;
        }
        
        .bh-recent-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .bh-recent-content {
            padding: 1.5rem;
        }
        
        .bh-recent-badge {
            display: inline-block;
            background: var(--bh-accent);
            color: #000;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }
        
        .bh-recent-content h3 {
            margin-bottom: 0.25rem;
        }
        
        .bh-recent-content p {
            color: var(--bh-text-secondary);
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
        
        .bh-recent-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        /* Audio Player */
        .bh-audio-player {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #1a1a1a;
            border-top: 1px solid var(--bh-border);
            padding: 1rem 0;
            transform: translateY(100%);
            transition: transform 0.3s ease;
            z-index: 999;
        }
        
        .bh-audio-player.active {
            transform: translateY(0);
        }
        
        .bh-player-content {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 var(--bh-spacing-md);
        }
        
        .bh-player-info {
            flex: 1;
        }
        
        .bh-player-title {
            font-weight: 500;
            margin-bottom: 0.25rem;
        }
        
        .bh-player-artist {
            color: var(--bh-text-secondary);
            font-size: 0.875rem;
        }
        
        .bh-player-controls {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .bh-player-btn {
            width: 36px;
            height: 36px;
            background: none;
            border: none;
            color: var(--bh-text-secondary);
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .bh-player-btn:hover {
            color: var(--bh-text-primary);
        }
        
        .bh-player-btn-primary {
            width: 44px;
            height: 44px;
            background: white;
            color: var(--bh-primary);
            border-radius: 50%;
        }
        
        .bh-player-progress {
            flex: 2;
            max-width: 400px;
        }
        
        .bh-progress-bar {
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            cursor: pointer;
            position: relative;
            margin-bottom: 0.5rem;
        }
        
        .bh-progress-fill {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            background: var(--bh-primary);
            border-radius: 2px;
            width: 0%;
        }
        
        .bh-time-display {
            display: flex;
            justify-content: space-between;
            color: var(--bh-text-tertiary);
            font-size: 0.875rem;
        }
        
        .bh-player-close {
            background: none;
            border: none;
            color: var(--bh-text-secondary);
            cursor: pointer;
            padding: 0.5rem;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .bh-hero-title {
                font-size: 2.5rem;
            }
            
            .bh-section-title {
                font-size: 1.75rem;
            }
            
            .bh-categories-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .bh-nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: rgba(10, 10, 10, 0.98);
                flex-direction: column;
                padding: 1rem;
                gap: 1rem;
                border-bottom: 1px solid var(--bh-border);
            }
            
            .bh-nav-links.show {
                display: flex;
            }
            
            .bh-menu-toggle {
                display: block;
            }
            
            .bh-search-bar {
                display: none;
            }
            
            .bh-hero-title {
                font-size: 2rem;
            }
            
            .bh-hero-subtitle {
                font-size: 1rem;
            }
            
            .bh-hero-stats {
                flex-direction: column;
                gap: 1.5rem;
            }
            
            .bh-hero-actions {
                flex-direction: column;
            }
            
            .bh-categories-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .bh-section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
        
        @media (max-width: 480px) {
            .bh-container {
                padding: 0 1rem;
            }
            
            .bh-hero-title {
                font-size: 1.75rem;
            }
            
            .bh-categories-grid {
                grid-template-columns: 1fr;
            }
            
            .bh-tracks-grid,
            .bh-sfx-grid,
            .bh-recent-grid {
                grid-template-columns: 1fr;
            }
            
            .bh-player-content {
                flex-wrap: wrap;
                gap: 1rem;
            }
            
            .bh-player-progress {
                order: 3;
                flex: 1 0 100%;
                max-width: none;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Audio Player
            const audioPlayer = document.getElementById('audioPlayer');
            const playBtn = document.getElementById('playBtn');
            const closePlayer = document.getElementById('closePlayer');
            
            // Play track
            document.querySelectorAll('.bh-play-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const trackCard = this.closest('.bh-track-card');
                    const title = trackCard.querySelector('.bh-track-title').textContent;
                    const artist = trackCard.querySelector('.bh-track-artist').textContent;
                    
                    // Update player info
                    document.querySelector('.bh-player-title').textContent = title;
                    document.querySelector('.bh-player-artist').textContent = artist;
                    
                    // Show player
                    audioPlayer.classList.add('active');
                    
                    // Update play button
                    playBtn.innerHTML = '<i class="fas fa-pause"></i>';
                    
                    // Simulate audio playback
                    simulateAudioPlay();
                });
            });
            
            // Play/pause button
            playBtn.addEventListener('click', function() {
                const icon = this.querySelector('i');
                if (icon.classList.contains('fa-play')) {
                    icon.classList.remove('fa-play');
                    icon.classList.add('fa-pause');
                    simulateAudioPlay();
                } else {
                    icon.classList.remove('fa-pause');
                    icon.classList.add('fa-play');
                    simulateAudioPause();
                }
            });
            
            // Close player
            closePlayer.addEventListener('click', function() {
                audioPlayer.classList.remove('active');
                playBtn.innerHTML = '<i class="fas fa-play"></i>';
                simulateAudioPause();
            });
            
            // Global search
            const globalSearch = document.getElementById('globalSearch');
            if (globalSearch) {
                globalSearch.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter' && this.value.trim()) {
                        window.location.href = `{{ route('tracks.index') }}?search=${encodeURIComponent(this.value)}`;
                    }
                });
            }
            
            // Mobile menu toggle
            const menuToggle = document.querySelector('.bh-menu-toggle');
            const navLinks = document.querySelector('.bh-nav-links');
            
            if (menuToggle && navLinks) {
                menuToggle.addEventListener('click', function() {
                    navLinks.classList.toggle('show');
                });
                
                // Close menu when clicking outside
                document.addEventListener('click', function(event) {
                    if (!navLinks.contains(event.target) && !menuToggle.contains(event.target)) {
                        navLinks.classList.remove('show');
                    }
                });
            }
            
            // Smooth scroll for navigation
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                        
                        // Close mobile menu if open
                        if (navLinks && navLinks.classList.contains('show')) {
                            navLinks.classList.remove('show');
                        }
                    }
                });
            });
            
            // Nav scroll effect
            const nav = document.querySelector('.bh-nav');
            if (nav) {
                window.addEventListener('scroll', function() {
                    if (window.scrollY > 50) {
                        nav.style.background = 'rgba(10, 10, 10, 0.98)';
                    } else {
                        nav.style.background = 'rgba(10, 10, 10, 0.95)';
                    }
                });
            }
            
            // Download buttons
            document.querySelectorAll('.bh-btn-primary').forEach(btn => {
                if (btn.innerHTML.includes('fa-download')) {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        alert('Track downloaded! (This is a demo)');
                    });
                }
            });
            
            // Preview buttons
            document.querySelectorAll('.bh-btn-text').forEach(btn => {
                if (btn.innerHTML.includes('fa-play') && !btn.closest('.bh-player-controls')) {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        const trackCard = this.closest('.bh-recent-item');
                        const title = trackCard.querySelector('h3').textContent;
                        const artist = trackCard.querySelector('p').textContent;
                        
                        // Update player info
                        document.querySelector('.bh-player-title').textContent = title;
                        document.querySelector('.bh-player-artist').textContent = artist.split(' • ')[0];
                        
                        // Show player
                        audioPlayer.classList.add('active');
                        playBtn.innerHTML = '<i class="fas fa-pause"></i>';
                        simulateAudioPlay();
                    });
                }
            });
            
            // Simulate audio functions
            function simulateAudioPlay() {
                console.log('Audio playing...');
                
                // Animate progress bar
                const progressFill = document.getElementById('progressFill');
                let progress = 0;
                const interval = setInterval(() => {
                    if (progress >= 100) {
                        clearInterval(interval);
                        playBtn.innerHTML = '<i class="fas fa-play"></i>';
                        return;
                    }
                    progress += 0.5;
                    progressFill.style.width = progress + '%';
                    
                    // Update time display
                    const currentTime = document.getElementById('currentTime');
                    const totalTime = document.getElementById('totalTime');
                    
                    // Calculate time based on progress
                    const totalSeconds = 225; // 3:45 in seconds
                    const currentSeconds = Math.floor((progress / 100) * totalSeconds);
                    
                    const currentMinutes = Math.floor(currentSeconds / 60);
                    const currentSecs = currentSeconds % 60;
                    const totalMinutes = Math.floor(totalSeconds / 60);
                    const totalSecs = totalSeconds % 60;
                    
                    currentTime.textContent = `${currentMinutes}:${currentSecs.toString().padStart(2, '0')}`;
                    totalTime.textContent = `${totalMinutes}:${totalSecs.toString().padStart(2, '0')}`;
                }, 100);
                
                // Store interval for pausing
                window.audioInterval = interval;
            }
            
            function simulateAudioPause() {
                console.log('Audio paused...');
                
                // Clear progress animation
                if (window.audioInterval) {
                    clearInterval(window.audioInterval);
                }
            }
        });
    </script>
</body>
</html>