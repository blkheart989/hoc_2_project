@extends('frontend.layouts.master')

@section('title', 'Mining Gallery - See Our Real Crypto Mining Operations | HOC Mining')
@section('description', 'Take a virtual tour of our state-of-the-art mining facilities. See 10,000+ mining rigs, professional team, advanced cooling systems.')
@section('keywords', 'crypto mining gallery, bitcoin mining farm, mining rigs, HOC mining facility')

@section('content')
<div class="gallery-container">
    
    <!-- Header -->
    <div class="gallery-header">
        <h1><i class="fas fa-images"></i> Our Real Mining Operations Gallery</h1>
        <p>See the actual facilities where your crypto mining returns are generated.</p>
    </div>
    
    <!-- Stats Counter -->
    <div class="mining-stats">
        <div class="stat-box">
            <div class="stat-number">24/7</div>
            <div class="stat-label">Non-stop Mining</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">10,000+</div>
            <div class="stat-label">Active Mining Rigs</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">50+</div>
            <div class="stat-label">Expert Engineers</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">99.9%</div>
            <div class="stat-label">Uptime Record</div>
        </div>
    </div>
    
    <!-- Category Tabs -->
    <div class="gallery-tabs">
        <button class="tab-btn active" onclick="filterGallery('all')">📸 All Photos</button>
        <button class="tab-btn" onclick="filterGallery('mining')">⚡ Mining Rigs</button>
        <button class="tab-btn" onclick="filterGallery('team')">👥 Our Team</button>
        <button class="tab-btn" onclick="filterGallery('facility')">🏭 Facilities</button>
        <button class="tab-btn" onclick="filterGallery('technology')">💻 Technology</button>
    </div>
    
    <!-- Gallery Grid -->
    <div class="gallery-grid" id="galleryGrid">
        @foreach($gallery as $image)
        <div class="gallery-item" data-category="{{ $image->category }}">
            <div class="gallery-image" onclick="openLightbox('{{ asset($image->image_path) }}', '{{ $image->title }}', '{{ $image->description }}')">
                <img src="{{ asset($image->image_path) }}" 
                     alt="{{ $image->title }} - HOC Mining Facility" 
                     title="{{ $image->title }}"
                     loading="lazy"
                     onerror="this.src='https://placehold.co/600x400/2266CC/white?text=' + encodeURIComponent('{{ $image->title }}')">
                <div class="gallery-overlay">
                    <i class="fas fa-search-plus"></i>
                </div>
            </div>
            <div class="gallery-caption">
                <h4>{{ $image->title }}</h4>
                <p>{{ $image->description }}</p>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Video Section -->
    <div class="video-section">
        <h2><i class="fas fa-video"></i> Mining Farm Virtual Tour</h2>
        <div class="video-container">
            <div class="video-wrapper">
                <div id="videoPlayer" class="video-thumbnail" onclick="playVideo()">
                    <img id="videoThumbnail" src="https://img.youtube.com/vi/dQw4w9WgXcQ/maxresdefault.jpg" alt="HOC Mining Facility Tour">
                    <div class="play-button">
                        <i class="fas fa-play-circle"></i>
                    </div>
                </div>
                <div id="youtubePlayer" class="youtube-player" style="display:none;">
                    <iframe id="youtubeFrame" width="100%" height="400" src="" frameborder="0" allowfullscreen></iframe>
                </div>
            </div>
            <div class="video-description">
                <h3>See How We Generate Daily Returns</h3>
                <p>Watch this exclusive tour of our state-of-the-art mining facility. See our advanced mining rigs, cooling systems, and professional team in action.</p>
                <ul class="video-features">
                    <li><i class="fas fa-check-circle"></i> 10,000+ Active Mining Rigs</li>
                    <li><i class="fas fa-check-circle"></i> Advanced Liquid Cooling</li>
                    <li><i class="fas fa-check-circle"></i> 24/7 Security Monitoring</li>
                    <li><i class="fas fa-check-circle"></i> Professional Engineering Team</li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Trust Indicators -->
    <div class="trust-section">
        <h3><i class="fas fa-shield-alt"></i> Why Trust Our Mining Operations?</h3>
        <div class="trust-grid">
            <div class="trust-item"><i class="fas fa-map-marker-alt"></i> Located in India's Green Energy Zone</div>
            <div class="trust-item"><i class="fas fa-chart-line"></i> Consistent Returns Since 2020</div>
            <div class="trust-item"><i class="fas fa-users"></i> 50,000+ Happy Investors</div>
            <div class="trust-item"><i class="fas fa-trophy"></i> Award-Winning Mining Technology</div>
        </div>
    </div>
</div>

<!-- Lightbox Modal -->
<div id="lightboxModal" class="lightbox" onclick="closeLightbox()">
    <span class="close-lightbox" onclick="event.stopPropagation(); closeLightbox()">&times;</span>
    <div class="lightbox-content" onclick="event.stopPropagation()">
        <img id="lightboxImage" src="">
        <div class="lightbox-caption">
            <h4 id="lightboxTitle"></h4>
            <p id="lightboxDesc"></p>
        </div>
    </div>
</div>

<!-- Bottom Navigation -->
<div class="bottom-nav">
    <div class="nav-item" onclick="loadPage('{{ url('/') }}')"><i class="fas fa-home"></i><span>Home</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/mining') }}')"><i class="fas fa-hard-hat"></i><span>Mining area</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/my-investments') }}')"><i class="fas fa-chart-line"></i><span>My mining</span></div>
    <div class="nav-item active" onclick="loadPage('{{ url('/gallery') }}')"><i class="fas fa-images"></i><span>Gallery</span></div>
    <div class="nav-item" onclick="loadPage('{{ url('/profile') }}')"><i class="fas fa-user"></i><span>Me</span></div>
</div>

<style>
.gallery-container { padding-bottom: 20px; }
.gallery-header { text-align: center; margin-bottom: 30px; }
.gallery-header h1 { font-size: 1.5rem; color: #1E293B; }
.gallery-header p { color: #6F7D95; font-size: 0.85rem; }

.mining-stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 15px; margin-bottom: 30px; }
.stat-box { background: white; border-radius: 20px; padding: 20px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
.stat-number { font-size: 1.5rem; font-weight: 800; color: #2266CC; }
.stat-label { font-size: 0.7rem; color: #6F7D95; margin-top: 5px; }

.gallery-tabs { display: flex; gap: 10px; margin-bottom: 25px; flex-wrap: wrap; justify-content: center; }
.tab-btn { padding: 8px 20px; background: #F2F4F8; border: none; border-radius: 50px; font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: 0.3s; }
.tab-btn.active, .tab-btn:hover { background: #2266CC; color: white; }

.gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-bottom: 40px; }
.gallery-item { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); cursor: pointer; transition: all 0.3s ease; }
.gallery-item:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
.gallery-image { position: relative; height: 220px; overflow: hidden; cursor: pointer; }
.gallery-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }
.gallery-item:hover .gallery-image img { transform: scale(1.05); }
.gallery-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; opacity: 0; transition: 0.3s; }
.gallery-item:hover .gallery-overlay { opacity: 1; }
.gallery-overlay i { font-size: 2rem; color: white; }
.gallery-caption { padding: 15px; }
.gallery-caption h4 { font-size: 1rem; margin-bottom: 5px; color: #1E293B; }
.gallery-caption p { font-size: 0.75rem; color: #6F7D95; }

.video-section { background: white; border-radius: 24px; padding: 25px; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
.video-section h2 { font-size: 1.2rem; margin-bottom: 20px; color: #1E293B; }
.video-container { display: flex; gap: 25px; flex-wrap: wrap; }
.video-wrapper { flex: 1; min-width: 280px; }
.video-thumbnail { position: relative; cursor: pointer; border-radius: 20px; overflow: hidden; }
.video-thumbnail img { width: 100%; border-radius: 20px; }
.play-button { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }
.play-button i { font-size: 4rem; color: white; text-shadow: 0 0 10px rgba(0,0,0,0.5); transition: 0.3s; cursor: pointer; }
.play-button:hover i { transform: scale(1.1); }
.youtube-player { border-radius: 20px; overflow: hidden; }
.youtube-player iframe { width: 100%; height: 350px; border-radius: 20px; }
.video-description { flex: 1; }
.video-description h3 { font-size: 1.1rem; margin-bottom: 10px; color: #1E293B; }
.video-description p { font-size: 0.85rem; color: #6F7D95; margin-bottom: 15px; }
.video-features { list-style: none; padding: 0; }
.video-features li { padding: 8px 0; font-size: 0.8rem; color: #1E293B; }
.video-features li i { color: #2CC1A0; margin-right: 10px; }

.trust-section { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 24px; padding: 25px; margin-bottom: 30px; color: white; text-align: center; }
.trust-section h3 { margin-bottom: 20px; font-size: 1.1rem; }
.trust-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 15px; }
.trust-item { display: flex; align-items: center; justify-content: center; gap: 10px; font-size: 0.75rem; background: rgba(255,255,255,0.15); padding: 10px; border-radius: 15px; }

.lightbox { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); z-index: 100000; align-items: center; justify-content: center; cursor: pointer; }
.lightbox-content { max-width: 90%; max-height: 90%; cursor: default; }
.lightbox-content img { width: 100%; height: auto; max-height: 80vh; border-radius: 20px; object-fit: contain; }
.lightbox-caption { text-align: center; color: white; margin-top: 15px; }
.lightbox-caption h4 { font-size: 1.1rem; margin-bottom: 5px; }
.lightbox-caption p { font-size: 0.85rem; opacity: 0.8; }
.close-lightbox { position: absolute; top: 20px; right: 35px; color: white; font-size: 40px; cursor: pointer; transition: 0.3s; z-index: 100001; }
.close-lightbox:hover { color: #ccc; }

.bottom-nav { display: flex; justify-content: space-around; background: #F8FAFE; padding: 12px; border-radius: 48px; margin-top: 20px; border: 1px solid #E9EDF2; }
.nav-item { text-align: center; cursor: pointer; flex: 1; color: #7E8EA8; font-size: 0.7rem; padding: 8px; border-radius: 30px; text-decoration: none; }
.nav-item.active { color: #2266CC; background: #EAF2FF; }
.nav-item i { display: block; font-size: 1.3rem; margin-bottom: 4px; }

@media (max-width: 768px) {
    .mining-stats { grid-template-columns: repeat(2,1fr); }
    .gallery-grid { grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); }
    .video-container { flex-direction: column; }
    .trust-grid { grid-template-columns: repeat(2,1fr); }
    .youtube-player iframe { height: 250px; }
}
</style>

<script>
// Gallery Filter Function
function filterGallery(category) {
    var items = document.querySelectorAll('.gallery-item');
    var btns = document.querySelectorAll('.tab-btn');
    
    btns.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    items.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Lightbox Functions
function openLightbox(imagePath, title, description) {
    var modal = document.getElementById('lightboxModal');
    var img = document.getElementById('lightboxImage');
    var titleEl = document.getElementById('lightboxTitle');
    var descEl = document.getElementById('lightboxDesc');
    
    img.src = imagePath;
    titleEl.innerText = title;
    descEl.innerText = description;
    modal.style.display = 'flex';
}

function closeLightbox() {
    document.getElementById('lightboxModal').style.display = 'none';
}

// YouTube Video Functions
var isVideoPlaying = false;

function playVideo() {
    var videoThumbnail = document.getElementById('videoPlayer');
    var youtubePlayer = document.getElementById('youtubePlayer');
    var youtubeFrame = document.getElementById('youtubeFrame');
    
    // Replace with your actual YouTube video ID
    var videoId = 'dQw4w9WgXcQ'; // Replace with your HOC Mining video ID
    
    if (!isVideoPlaying) {
        videoThumbnail.style.display = 'none';
        youtubePlayer.style.display = 'block';
        youtubeFrame.src = 'https://www.youtube.com/embed/' + videoId + '?autoplay=1&rel=0';
        isVideoPlaying = true;
    }
}

// Close lightbox with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

// Add YouTube video ID for HOC Mining (Replace with your actual video)
// For demo, using placeholder. Replace 'dQw4w9WgXcQ' with your actual HOC Mining video ID
</script>
@endsection