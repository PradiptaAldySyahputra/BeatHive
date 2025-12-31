<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BeatHive - Royalty-Free Music & Sound Effects</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation (Simplified for Landing Page) -->
    <nav class="bh-nav">
        <div class="bh-container">
            <div class="bh-nav-inner">
                <a href="/" class="bh-logo">
                    <i class="fas fa-headphones-alt"></i>
                    <span>Beat<span class="bh-logo-accent">Hive</span></span>
                </a>
                
                <div class="bh-nav-links">
                    <a href="#music" class="bh-nav-link">Music</a>
                    <a href="#sound-fx" class="bh-nav-link">Sound Effects</a>
                    <a href="#pricing" class="bh-nav-link">Pricing</a>
                    <a href="#features" class="bh-nav-link">Features</a>
                </div>
                
                <div class="bh-nav-actions">
                    <a href="/login" class="bh-btn bh-btn-text">Log in</a>
                    <a href="/register" class="bh-btn bh-btn-primary">Start Free Trial</a>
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
                <h1 class="bh-hero-title">Professional Music & Sound Effects for Creators</h1>
                <p class="bh-hero-subtitle">
                    Access thousands of royalty-free tracks, soundscoring, ambience, foley, and soundscapes. 
                    Everything you need for your creative projects.
                </p>
                
                <div class="bh-hero-stats">
                    <div class="bh-stat">
                        <div class="bh-stat-number" data-count="10000">10,000+</div>
                        <div class="bh-stat-label">Music Tracks</div>
                    </div>
                    <div class="bh-stat">
                        <div class="bh-stat-number" data-count="25000">25,000+</div>
                        <div class="bh-stat-label">Sound Effects</div>
                    </div>
                    <div class="bh-stat">
                        <div class="bh-stat-number" data-count="50000">50,000+</div>
                        <div class="bh-stat-label">Creators</div>
                    </div>
                </div>
                
                <div class="bh-hero-actions">
                    <a href="/register" class="bh-btn bh-btn-primary bh-btn-lg">
                        <i class="fas fa-play-circle"></i> Start Free Trial
                    </a>
                    <a href="#music" class="bh-btn bh-btn-outline bh-btn-lg">
                        <i class="fas fa-music"></i> Browse Library
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Music Section -->
    <section id="music" class="bh-section">
        <div class="bh-container">
            <div class="bh-section-header">
                <div class="bh-section-title-group">
                    <h2 class="bh-section-title">Featured Music</h2>
                    <p class="bh-section-subtitle">Curated tracks from our extensive library</p>
                </div>
                <a href="/tracks" class="bh-link">
                    View All Music <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="bh-tracks-grid">
                <!-- Track 1 -->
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
                
                <!-- Track 2 -->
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
                
                <!-- Track 3 -->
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
                
                <!-- Track 4 -->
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
            </div>
        </div>
    </section>

    <!-- Sound Effects Categories -->
    <section id="sound-fx" class="bh-section bh-section-dark">
        <div class="bh-container">
            <div class="bh-section-header bh-text-center">
                <h2 class="bh-section-title">Professional Sound Effects</h2>
                <p class="bh-section-subtitle">Specialized categories for every creative need</p>
            </div>
            
            <div class="bh-categories-grid">
                <div class="bh-category-card">
                    <div class="bh-category-icon">
                        <i class="fas fa-file-audio"></i>
                    </div>
                    <h3>Soundscoring</h3>
                    <p>Cinematic scores and musical effects for video production</p>
                    <a href="/soundscoring" class="bh-link">Explore</a>
                </div>
                
                <div class="bh-category-card">
                    <div class="bh-category-icon">
                        <i class="fas fa-cloud-sun"></i>
                    </div>
                    <h3>Ambience</h3>
                    <p>Environmental sounds and atmospheric backgrounds</p>
                    <a href="/ambience" class="bh-link">Explore</a>
                </div>
                
                <div class="bh-category-card">
                    <div class="bh-category-icon">
                        <i class="fas fa-globe-americas"></i>
                    </div>
                    <h3>Soundscape</h3>
                    <p>Complete environmental audio experiences</p>
                    <a href="/soundscape" class="bh-link">Explore</a>
                </div>
                
                <div class="bh-category-card">
                    <div class="bh-category-icon">
                        <i class="fas fa-ear"></i>
                    </div>
                    <h3>Foley</h3>
                    <p>Everyday sound effects for film and media</p>
                    <a href="/foley" class="bh-link">Explore</a>
                </div>
            </div>
            
            <div class="bh-text-center mt-4">
                <a href="/sound_effects" class="bh-btn bh-btn-outline">
                    <i class="fas fa-soundwave"></i> Browse All SFX
                </a>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="bh-section">
        <div class="bh-container">
            <div class="bh-section-header bh-text-center">
                <h2 class="bh-section-title">Why Choose BeatHive</h2>
                <p class="bh-section-subtitle">Professional tools for creative professionals</p>
            </div>
            
            <div class="bh-features-grid">
                <div class="bh-feature-card">
                    <div class="bh-feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Worry-Free Licensing</h3>
                    <p>Use our music and sound effects anywhere - YouTube, social media, commercials, and more. All included in your subscription.</p>
                </div>
                
                <div class="bh-feature-card">
                    <div class="bh-feature-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Curated Quality</h3>
                    <p>Every track and sound effect is professionally produced and quality-checked by our audio experts.</p>
                </div>
                
                <div class="bh-feature-card">
                    <div class="bh-feature-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>Smart Search</h3>
                    <p>Find the perfect sound with advanced filters for mood, genre, BPM, duration, and key.</p>
                </div>
                
                <div class="bh-feature-card">
                    <div class="bh-feature-icon">
                        <i class="fas fa-download"></i>
                    </div>
                    <h3>Unlimited Downloads</h3>
                    <p>Download as much as you need. No limits, no extra fees. Everything included in your plan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing -->
    <section id="pricing" class="bh-section bh-section-alt">
        <div class="bh-container">
            <div class="bh-section-header bh-text-center">
                <h2 class="bh-section-title">Simple, Transparent Pricing</h2>
                <p class="bh-section-subtitle">Choose the plan that fits your creative workflow</p>
            </div>
            
            <div class="bh-pricing-grid">
                <div class="bh-pricing-card">
                    <div class="bh-pricing-header">
                        <h3>Personal</h3>
                        <div class="bh-price">
                            <span class="bh-price-amount">$15</span>
                            <span class="bh-price-period">/month</span>
                        </div>
                        <p>For individual creators</p>
                    </div>
                    
                    <ul class="bh-feature-list">
                        <li><i class="fas fa-check"></i> All music tracks</li>
                        <li><i class="fas fa-check"></i> Basic sound effects</li>
                        <li><i class="fas fa-check"></i> Commercial use</li>
                        <li><i class="fas fa-times"></i> Premium SFX library</li>
                        <li><i class="fas fa-times"></i> Team collaboration</li>
                    </ul>
                    
                    <a href="/register" class="bh-btn bh-btn-outline bh-btn-block">Start Free Trial</a>
                </div>
                
                <div class="bh-pricing-card bh-pricing-card-featured">
                    <div class="bh-pricing-badge">Most Popular</div>
                    <div class="bh-pricing-header">
                        <h3>Creator</h3>
                        <div class="bh-price">
                            <span class="bh-price-amount">$25</span>
                            <span class="bh-price-period">/month</span>
                        </div>
                        <p>For professional creators</p>
                    </div>
                    
                    <ul class="bh-feature-list">
                        <li><i class="fas fa-check"></i> Everything in Personal</li>
                        <li><i class="fas fa-check"></i> Full SFX library</li>
                        <li><i class="fas fa-check"></i> Soundscoring & Foley</li>
                        <li><i class="fas fa-check"></i> High-quality WAV files</li>
                        <li><i class="fas fa-check"></i> Priority support</li>
                    </ul>
                    
                    <a href="/register" class="bh-btn bh-btn-primary bh-btn-block">Start Free Trial</a>
                </div>
                
                <div class="bh-pricing-card">
                    <div class="bh-pricing-header">
                        <h3>Team</h3>
                        <div class="bh-price">
                            <span class="bh-price-amount">$50</span>
                            <span class="bh-price-period">/month</span>
                        </div>
                        <p>For teams & agencies</p>
                    </div>
                    
                    <ul class="bh-feature-list">
                        <li><i class="fas fa-check"></i> Everything in Creator</li>
                        <li><i class="fas fa-check"></i> 5 team members</li>
                        <li><i class="fas fa-check"></i> Central billing</li>
                        <li><i class="fas fa-check"></i> Custom licensing</li>
                        <li><i class="fas fa-check"></i> Dedicated support</li>
                    </ul>
                    
                    <a href="/contact" class="bh-btn bh-btn-outline bh-btn-block">Contact Sales</a>
                </div>
            </div>
            
            <div class="bh-pricing-footer bh-text-center">
                <p>All plans include a 30-day free trial. No credit card required to start.</p>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="bh-section bh-cta-section">
        <div class="bh-container">
            <div class="bh-cta-content">
                <h2 class="bh-cta-title">Ready to elevate your audio?</h2>
                <p class="bh-cta-subtitle">Join thousands of creators using BeatHive for their music and sound effects.</p>
                <div class="bh-cta-actions">
                    <a href="/register" class="bh-btn bh-btn-primary bh-btn-lg">
                        <i class="fas fa-play-circle"></i> Start Free Trial
                    </a>
                    <a href="#music" class="bh-btn bh-btn-outline bh-btn-lg">
                        <i class="fas fa-music"></i> Browse Library
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bh-footer">
        <div class="bh-container">
            <div class="bh-footer-content">
                <div class="bh-footer-main">
                    <div class="bh-footer-brand">
                        <a href="/" class="bh-logo">
                            <i class="fas fa-headphones-alt"></i>
                            <span>Beat<span class="bh-logo-accent">Hive</span></span>
                        </a>
                        <p class="bh-footer-desc">
                            Professional royalty-free music and sound effects for creators worldwide.
                        </p>
                    </div>
                    
                    <div class="bh-footer-links">
                        <div class="bh-footer-column">
                            <h4>Product</h4>
                            <ul>
                                <li><a href="#music">Music</a></li>
                                <li><a href="#sound-fx">Sound Effects</a></li>
                                <li><a href="/pricing">Pricing</a></li>
                                <li><a href="/features">Features</a></li>
                            </ul>
                        </div>
                        
                        <div class="bh-footer-column">
                            <h4>Company</h4>
                            <ul>
                                <li><a href="/about">About</a></li>
                                <li><a href="/blog">Blog</a></li>
                                <li><a href="/careers">Careers</a></li>
                                <li><a href="/contact">Contact</a></li>
                            </ul>
                        </div>
                        
                        <div class="bh-footer-column">
                            <h4>Legal</h4>
                            <ul>
                                <li><a href="/privacy">Privacy</a></li>
                                <li><a href="/terms">Terms</a></li>
                                <li><a href="/cookies">Cookies</a></li>
                                <li><a href="/licensing">Licensing</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="bh-footer-bottom">
                    <div class="bh-copyright">
                        <p>&copy; {{ now()->year }} BeatHive. All rights reserved.</p>
                    </div>
                    <div class="bh-footer-extra">
                        <p>Crafted with <span class="bh-heart"><i class="fas fa-heart"></i></span> by <a href="#">BeatHive</a></p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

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
        /* ===== CSS VARIABLES ===== */
        :root {
            /* Colors */
            --bh-primary: #667eea;
            --bh-primary-dark: #5a67d8;
            --bh-secondary: #764ba2;
            --bh-accent: #f59e0b;
            --bh-success: #10b981;
            
            /* Background */
            --bh-bg-dark: #0a0a0a;
            --bh-bg-darker: #111111;
            --bh-bg-card: rgba(26, 26, 26, 0.8);
            
            /* Text */
            --bh-text-primary: rgba(255, 255, 255, 0.95);
            --bh-text-secondary: rgba(255, 255, 255, 0.7);
            --bh-text-tertiary: rgba(255, 255, 255, 0.5);
            
            /* Borders */
            --bh-border: rgba(255, 255, 255, 0.1);
            --bh-border-light: rgba(255, 255, 255, 0.05);
            
            /* Gradients */
            --bh-gradient: linear-gradient(135deg, var(--bh-primary) 0%, var(--bh-secondary) 100%);
            --bh-gradient-dark: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%);
            
            /* Spacing */
            --bh-spacing-xs: 0.5rem;
            --bh-spacing-sm: 1rem;
            --bh-spacing-md: 2rem;
            --bh-spacing-lg: 3rem;
            --bh-spacing-xl: 4rem;
            --bh-spacing-2xl: 6rem;
            
            /* Shadows */
            --bh-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --bh-shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.2);
            --bh-shadow-xl: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        /* ===== BASE STYLES ===== */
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
        
        .bh-section-alt {
            background: var(--bh-bg-darker);
        }
        
        /* ===== TYPOGRAPHY ===== */
        h1, h2, h3, h4 {
            font-weight: 600;
            line-height: 1.2;
        }
        
        .bh-hero-title {
            font-size: 3.5rem;
            margin-bottom: var(--bh-spacing-md);
        }
        
        .bh-hero-subtitle {
            font-size: 1.25rem;
            color: var(--bh-text-secondary);
            margin-bottom: var(--bh-spacing-lg);
            max-width: 700px;
        }
        
        .bh-section-title {
            font-size: 2.5rem;
            margin-bottom: var(--bh-spacing-sm);
        }
        
        .bh-section-subtitle {
            font-size: 1.125rem;
            color: var(--bh-text-secondary);
            margin-bottom: var(--bh-spacing-lg);
        }
        
        .bh-cta-title {
            font-size: 2.5rem;
            margin-bottom: var(--bh-spacing-sm);
        }
        
        .bh-cta-subtitle {
            font-size: 1.125rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: var(--bh-spacing-lg);
        }
        
        .bh-text-center {
            text-align: center;
        }
        
        .mt-4 {
            margin-top: var(--bh-spacing-md);
        }
        
        /* ===== BUTTONS ===== */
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
            box-shadow: var(--bh-shadow-lg);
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
        
        .bh-btn-block {
            width: 100%;
            justify-content: center;
        }
        
        /* ===== NAVIGATION ===== */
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
            gap: 2rem;
            align-items: center;
        }
        
        .bh-nav-link {
            color: var(--bh-text-secondary);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .bh-nav-link:hover {
            color: var(--bh-text-primary);
        }
        
        .bh-nav-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .bh-menu-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--bh-text-primary);
            font-size: 1.25rem;
            cursor: pointer;
        }
        
        /* ===== HERO ===== */
        .bh-hero {
            padding: 140px 0 80px;
            background: linear-gradient(135deg, rgba(10, 10, 10, 0.95), rgba(10, 10, 10, 0.9)),
                        url('https://images.unsplash.com/photo-1511379938547-c1f69419868d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
        }
        
        .bh-hero-content {
            max-width: 800px;
        }
        
        .bh-hero-stats {
            display: flex;
            gap: var(--bh-spacing-xl);
            margin-bottom: var(--bh-spacing-xl);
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
        
        /* ===== SECTION HEADER ===== */
        .bh-section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: var(--bh-spacing-xl);
        }
        
        .bh-section-title-group {
            flex: 1;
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
        
        /* ===== TRACKS ===== */
        .bh-tracks-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--bh-spacing-md);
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
            box-shadow: var(--bh-shadow-xl);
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
        
        /* ===== CATEGORIES ===== */
        .bh-categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--bh-spacing-md);
            margin-bottom: var(--bh-spacing-xl);
        }
        
        .bh-category-card {
            background: var(--bh-bg-card);
            border: 1px solid var(--bh-border);
            border-radius: 12px;
            padding: var(--bh-spacing-lg);
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .bh-category-card:hover {
            border-color: var(--bh-primary);
            transform: translateY(-2px);
        }
        
        .bh-category-icon {
            width: 60px;
            height: 60px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto var(--bh-spacing-md);
            font-size: 1.5rem;
            color: var(--bh-primary);
        }
        
        .bh-category-card h3 {
            margin-bottom: 0.5rem;
        }
        
        .bh-category-card p {
            color: var(--bh-text-secondary);
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }
        
        /* ===== FEATURES ===== */
        .bh-features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--bh-spacing-md);
        }
        
        .bh-feature-card {
            background: var(--bh-bg-card);
            border: 1px solid var(--bh-border);
            border-radius: 12px;
            padding: var(--bh-spacing-lg);
            transition: all 0.3s ease;
        }
        
        .bh-feature-card:hover {
            border-color: var(--bh-primary);
        }
        
        .bh-feature-icon {
            width: 48px;
            height: 48px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: var(--bh-spacing-sm);
            font-size: 1.25rem;
            color: var(--bh-primary);
        }
        
        .bh-feature-card h3 {
            margin-bottom: 0.5rem;
        }
        
        .bh-feature-card p {
            color: var(--bh-text-secondary);
            font-size: 0.95rem;
        }
        
        /* ===== PRICING ===== */
        .bh-pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--bh-spacing-lg);
            margin-bottom: var(--bh-spacing-xl);
        }
        
        .bh-pricing-card {
            background: var(--bh-bg-card);
            border: 1px solid var(--bh-border);
            border-radius: 12px;
            padding: var(--bh-spacing-xl);
            position: relative;
            transition: all 0.3s ease;
        }
        
        .bh-pricing-card:hover {
            border-color: rgba(102, 126, 234, 0.3);
        }
        
        .bh-pricing-card-featured {
            border-color: var(--bh-primary);
            transform: scale(1.05);
        }
        
        .bh-pricing-badge {
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--bh-gradient);
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        
        .bh-pricing-header {
            text-align: center;
            margin-bottom: var(--bh-spacing-lg);
        }
        
        .bh-pricing-header h3 {
            font-size: 1.5rem;
            margin-bottom: var(--bh-spacing-sm);
        }
        
        .bh-price {
            margin: var(--bh-spacing-md) 0;
        }
        
        .bh-price-amount {
            font-size: 3rem;
            font-weight: 700;
            background: var(--bh-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .bh-price-period {
            color: var(--bh-text-secondary);
            font-size: 1rem;
        }
        
        .bh-feature-list {
            list-style: none;
            margin-bottom: var(--bh-spacing-lg);
        }
        
        .bh-feature-list li {
            padding: 0.75rem 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--bh-text-secondary);
            border-bottom: 1px solid var(--bh-border-light);
        }
        
        .bh-feature-list li:last-child {
            border-bottom: none;
        }
        
        .bh-feature-list li i.fa-check {
            color: var(--bh-success);
        }
        
        .bh-feature-list li i.fa-times {
            color: var(--bh-text-tertiary);
        }
        
        .bh-pricing-footer {
            color: var(--bh-text-secondary);
        }
        
        /* ===== CTA ===== */
        .bh-cta-section {
            background: var(--bh-gradient);
            text-align: center;
        }
        
        .bh-cta-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .bh-cta-actions {
            display: flex;
            gap: var(--bh-spacing-md);
            justify-content: center;
        }
        
        /* ===== FOOTER ===== */
        .bh-footer {
            background: var(--bh-bg-darker);
            border-top: 1px solid var(--bh-border);
            padding: var(--bh-spacing-xl) 0 var(--bh-spacing-lg);
        }
        
        .bh-footer-main {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: var(--bh-spacing-xl);
            margin-bottom: var(--bh-spacing-xl);
        }
        
        .bh-footer-brand {
            max-width: 300px;
        }
        
        .bh-footer-desc {
            color: var(--bh-text-secondary);
            margin-top: var(--bh-spacing-sm);
        }
        
        .bh-footer-links {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: var(--bh-spacing-lg);
        }
        
        .bh-footer-column h4 {
            font-size: 1rem;
            margin-bottom: var(--bh-spacing-md);
        }
        
        .bh-footer-column ul {
            list-style: none;
        }
        
        .bh-footer-column li {
            margin-bottom: 0.75rem;
        }
        
        .bh-footer-column a {
            color: var(--bh-text-secondary);
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }
        
        .bh-footer-column a:hover {
            color: var(--bh-primary);
        }
        
        .bh-footer-bottom {
            padding-top: var(--bh-spacing-lg);
            border-top: 1px solid var(--bh-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .bh-copyright {
            color: var(--bh-text-tertiary);
            font-size: 0.9rem;
        }
        
        .bh-heart {
            color: #ef4444;
        }
        
        .bh-footer-extra {
            color: var(--bh-text-secondary);
            font-size: 0.9rem;
        }
        
        .bh-footer-extra a {
            color: var(--bh-primary);
            text-decoration: none;
        }
        
        /* ===== AUDIO PLAYER ===== */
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
            gap: var(--bh-spacing-lg);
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
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .bh-hero-title {
                font-size: 2.5rem;
            }
            
            .bh-section-title {
                font-size: 2rem;
            }
            
            .bh-pricing-card-featured {
                transform: none;
            }
            
            .bh-footer-main {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .bh-nav-links {
                display: none;
            }
            
            .bh-menu-toggle {
                display: block;
            }
            
            .bh-hero-title {
                font-size: 2rem;
            }
            
            .bh-hero-stats {
                flex-direction: column;
                gap: var(--bh-spacing-lg);
            }
            
            .bh-hero-actions,
            .bh-cta-actions {
                flex-direction: column;
            }
            
            .bh-section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: var(--bh-spacing-sm);
            }
            
            .bh-footer-links {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .bh-footer-bottom {
                flex-direction: column;
                gap: var(--bh-spacing-sm);
                text-align: center;
            }
        }
        
        @media (max-width: 480px) {
            .bh-container {
                padding: 0 var(--bh-spacing-sm);
            }
            
            .bh-hero-title {
                font-size: 1.75rem;
            }
            
            .bh-section-title {
                font-size: 1.5rem;
            }
            
            .bh-tracks-grid,
            .bh-categories-grid,
            .bh-features-grid {
                grid-template-columns: 1fr;
            }
            
            .bh-footer-links {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Audio player
            const audioPlayer = document.getElementById('audioPlayer');
            const playBtn = document.getElementById('playBtn');
            const closePlayer = document.getElementById('closePlayer');
            
            // Animated counters
            const counters = document.querySelectorAll('.bh-stat-number');
            counters.forEach(counter => {
                const target = parseInt(counter.dataset.count);
                const increment = target / 100;
                let current = 0;
                
                const updateCounter = () => {
                    if (current < target) {
                        current += increment;
                        counter.textContent = Math.floor(current).toLocaleString() + '+';
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target.toLocaleString() + '+';
                    }
                };
                
                updateCounter();
            });
            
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
                });
            });
            
            // Play/pause button
            playBtn.addEventListener('click', function() {
                const icon = this.querySelector('i');
                if (icon.classList.contains('fa-play')) {
                    icon.classList.remove('fa-play');
                    icon.classList.add('fa-pause');
                } else {
                    icon.classList.remove('fa-pause');
                    icon.classList.add('fa-play');
                }
            });
            
            // Close player
            closePlayer.addEventListener('click', function() {
                audioPlayer.classList.remove('active');
                playBtn.innerHTML = '<i class="fas fa-play"></i>';
            });
            
            // Smooth scroll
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
                    }
                });
            });
            
            // Nav scroll effect
            const nav = document.querySelector('.bh-nav');
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    nav.style.background = 'rgba(10, 10, 10, 0.98)';
                } else {
                    nav.style.background = 'rgba(10, 10, 10, 0.95)';
                }
            });
        });
    </script>
</body>
</html>