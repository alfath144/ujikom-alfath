@extends('layouts.admin')

@section('title', 'FYP - For You Page')
@section('page-title', 'FYP - For You Page')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    :root {
        --glass-bg: rgba(255, 255, 255, 0.06);
        --glass-border: rgba(255, 255, 255, 0.18);
        --glass-border-strong: rgba(255, 255, 255, 0.28);
        --glow: 0 12px 60px rgba(80, 120, 255, 0.25);
        --accent: #79a8ff;
        --accent-2: #b26cff;
    }
    body {
        font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
        background:
          radial-gradient(1200px 800px at 10% 5%, rgba(149, 114, 252, .14), transparent 55%),
          radial-gradient(1000px 700px at 90% 20%, rgba(80, 120, 255, .16), transparent 60%),
          linear-gradient(180deg, #0a0e1a 0%, #0a0c14 40%, #080a12 100%);
        color: #e8ebf1;
    }
    .fyp-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 24px;
    }
    
    .filter-tabs {
        display: flex;
        justify-content: center;
        margin-bottom: 30px;
        background: white;
        border-radius: 15px;
        padding: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .filter-tab {
        padding: 12px 24px;
        margin: 0 5px;
        border: none;
        background: transparent;
        border-radius: 10px;
        font-weight: 500;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .filter-tab.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .filter-tab:hover:not(.active) {
        background: #f8f9fa;
        transform: translateY(-1px);
    }
    
    .feed-grid {
        display: flex;
        flex-direction: column;
        gap: 40px;
        margin: 0 auto 60px;
        perspective: 1200px;
        perspective-origin: 50% 25%;
    }
    
    .feed-card {
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        backdrop-filter: blur(18px) saturate(120%);
        -webkit-backdrop-filter: blur(18px) saturate(120%);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.35);
        transition: transform 420ms cubic-bezier(.2,.8,.2,1), box-shadow 420ms ease, filter 300ms ease, opacity 300ms ease;
        position: relative;
        transform-origin: center center;
        will-change: transform, filter, opacity;
    }
    
    .feed-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.45), var(--glow);
    }
    .feed-card::after { content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: linear-gradient(105deg, rgba(255,255,255,0) 40%, rgba(255,255,255,0.07) 50%, rgba(255,255,255,0) 60%); transform: translateX(-100%) rotate(0.001deg); transition: opacity 0.4s ease; opacity: 0; pointer-events: none; }
    .feed-card:hover::after { opacity: 1; animation: lightSweep 1.6s ease forwards; }
    @keyframes lightSweep { to { transform: translateX(50%) rotate(0.001deg); } }
    
    .feed-media { position: relative; overflow: hidden; height: 64vh; max-height: 760px; min-height: 420px; }
    .feed-image { width: 100%; height: 100%; object-fit: cover; will-change: transform, opacity; transform: scale(1.03) rotate(.001deg); transition: transform 650ms cubic-bezier(.2,.8,.2,1), opacity 320ms ease, filter 320ms ease; }
    .feed-card.active .feed-image { transform: scale(1.09) rotate(.001deg); filter: saturate(1.05) contrast(1.02); }
    .feed-card.dim { opacity: 0.52; filter: blur(1.2px) saturate(0.9); }
    
    .feed-actions {
        display: flex;
        gap: 10px;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }
    
    .action-btn {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 12px;
        padding: 8px 12px;
        color: #e8ebf1;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.9rem;
        min-width: 60px;
        justify-content: center;
        white-space: nowrap;
        pointer-events: auto;
        z-index: 10;
        position: relative;
    }
    
    .interaction-btn { type: button; }
    
    .action-btn:hover { background: rgba(255,255,255,0.12); border-color: rgba(255,255,255,0.35); transform: translateY(-1px); box-shadow: 0 6px 18px rgba(0,0,0,0.25); }
    
    .action-btn.liked {
        color: #e74c3c;
    }
    
    .action-btn.bookmarked {
        color: #f39c12;
    }
    
    .action-btn.shared {
        color: #3498db;
    }
    
    .feed-info {
        padding: 20px;
    }
    
    .feed-title { font-size: 1.25rem; font-weight: 600; margin-bottom: 10px; color: #e8ebf1; letter-spacing: .2px; }
    
    .feed-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        font-size: 0.9rem;
        color: #b9c0cf;
    }
    
    .feed-stats {
        display: flex;
        gap: 20px;
        margin-top: 15px;
    }
    
    .stat-item {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #666;
        font-size: 0.9rem;
    }
    
    .loading {
        display: none;
    }
    
    .loading.show {
        display: inline-block;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #b9c0cf;
    }
    
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 20px;
        color: #ddd;
    }
    
    .report-modal .modal-content {
        border-radius: 15px;
        border: none;
    }
    
    .report-modal .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px 15px 0 0;
    }
    
    .report-modal .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }
    
    .report-modal .btn-primary:hover { background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%); }
    /* Carousel + controls */
    .carousel-controls { position: absolute; top: 50%; left: 0; right: 0; display: flex; justify-content: space-between; padding: 0 10px; transform: translateY(-50%); opacity: 0; transition: opacity .3s ease; pointer-events: none; z-index: 3; }
    .feed-card:hover .carousel-controls, .feed-card.active .carousel-controls { opacity: 1; pointer-events: auto; }
    .carousel-btn { width: 44px; height: 44px; display: grid; place-items: center; border-radius: 50%; background: rgba(8,10,18,0.46); border: 1px solid rgba(255,255,255,0.28); color: #fff; backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); cursor: pointer; transition: transform .22s ease, background .22s ease, box-shadow .22s ease; box-shadow: 0 6px 16px rgba(0,0,0,.35), inset 0 1px 0 rgba(255,255,255,.06); }
    .carousel-btn:hover { transform: scale(1.07); background: rgba(8,10,18,0.56); box-shadow: 0 10px 26px rgba(0,0,0,.45); }
    .carousel-track { width: 100%; height: 100%; position: relative; }
    .carousel-slide { position: absolute; inset: 0; opacity: 0; transform: scale(1.02); transition: opacity .45s ease, transform .55s cubic-bezier(.2,.8,.2,1); }
    .carousel-slide.active { opacity: 1; transform: scale(1); }
    .carousel-slide img { width: 100%; height: 100%; object-fit: cover; }
    /* Indicators when overlaying media */
    .feed-media .carousel-indicators { position: absolute; bottom: 12px; left: 50%; transform: translateX(-50%); display: flex; gap: 8px; pointer-events: none; z-index: 2; }
    /* Indicators when placed in info box */
    .feed-info .carousel-indicators { position: relative; bottom: 0; left: 0; transform: none; display: flex; gap: 8px; justify-content: center; pointer-events: none; z-index: 1; margin: 2px 0 10px; }
    .carousel-indicators .dot { width: 10px; height: 10px; border-radius: 8px; background: rgba(255,255,255,0.28); border: 1px solid rgba(255,255,255,0.55); box-shadow: 0 2px 6px rgba(0,0,0,0.35); }
    .carousel-indicators .dot.active { background: linear-gradient(135deg, var(--accent), var(--accent-2)); border-color: transparent; box-shadow: 0 0 14px rgba(124,167,255,.6); }

    /* Comments drawer */
    .comments-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.4); backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px); opacity: 0; pointer-events: none; transition: opacity .25s ease; z-index: 1000; }
    .comments-overlay.show { opacity: 1; pointer-events: auto; }
    .comments-drawer { position: fixed; top: 0; right: 0; height: 100vh; width: 56vw; max-width: 880px; min-width: 360px; background: linear-gradient(180deg, rgba(18,22,34,.98), rgba(12,15,24,.98)); border-left: 1px solid rgba(255,255,255,.08); box-shadow: -20px 0 60px rgba(0,0,0,.4); transform: translateX(100%); transition: transform .35s cubic-bezier(.2,.8,.2,1); z-index: 1001; display: flex; flex-direction: column; }
    .comments-drawer.show { transform: translateX(0); }
    .drawer-header { display: flex; align-items: center; justify-content: space-between; padding: 14px 18px; border-bottom: 1px solid rgba(255,255,255,.08); color: #e8ebf1; }
    .drawer-body { flex: 1; overflow-y: auto; padding: 16px 18px; }
    .drawer-footer { padding: 12px 18px; border-top: 1px solid rgba(255,255,255,.08); }
    .drawer-close { background: transparent; border: 1px solid rgba(255,255,255,.25); color: #e8ebf1; border-radius: 10px; padding: 6px 10px; cursor: pointer; }
    .comment-item { border: 1px solid rgba(255,255,255,.08); border-radius: 10px; padding: 10px 12px; margin-bottom: 10px; background: rgba(255,255,255,.02); }
    .drawer-title { font-weight: 700; letter-spacing: .2px; }
    .drawer-sub { font-size: .85rem; color: #b9c0cf; }
    .drawer-form textarea { width: 100%; min-height: 64px; resize: vertical; background: rgba(255,255,255,.04); color: #e8ebf1; border: 1px solid rgba(255,255,255,.12); border-radius: 10px; padding: 8px 10px; }
    .drawer-form .send-btn { margin-top: 8px; background: linear-gradient(135deg, #667eea, #764ba2); border: none; color: #fff; padding: 8px 12px; border-radius: 10px; }
    .feed-card.commenting { transform: translateX(-18%) scale(.98); transition: transform .35s cubic-bezier(.2,.8,.2,1); }
</style>
@endsection

@section('content')
<div class="fyp-container">
    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <button class="filter-tab {{ $filter === 'all' ? 'active' : '' }}" onclick="changeFilter('all')">
            <i class="fas fa-globe me-2"></i>All Content
        </button>
        <button class="filter-tab {{ $filter === 'photos' ? 'active' : '' }}" onclick="changeFilter('photos')">
            <i class="fas fa-images me-2"></i>Photos
        </button>
        <button class="filter-tab {{ $filter === 'galleries' ? 'active' : '' }}" onclick="changeFilter('galleries')">
            <i class="fas fa-folder me-2"></i>Galleries
        </button>
    </div>
    
    <!-- Loading State -->
    <div id="fyp-loading" class="text-center py-5" style="display: none;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-3 text-muted">Loading content...</p>
    </div>

    <!-- Feed Grid -->
    <div id="fyp-content" class="feed-grid">
        @if($content->count() > 0)
                @foreach($content as $item)
                <div class="feed-card" data-original-type="{{ $item['type'] }}">
                            <div class="feed-media">
                            @if($item['type'] === 'photo')
                        @php
                            $imageUrl = $item['data']->image_url;
                            if (!$imageUrl) {
                                // Fallback: try to construct URL manually
                                $filePath = $item['data']->file_path ?: $item['data']->file;
                                if ($filePath) {
                                    $imageUrl = asset('storage/' . ltrim($filePath, '/'));
                                } else {
                                    $imageUrl = asset('images/default-photo.jpg');
                                }
                            }
                        @endphp
                        <img src="{{ $imageUrl }}" 
                                     alt="{{ $item['data']->judul }}" 
                                     class="feed-image"
                                     loading="lazy"
                             onerror="this.src='{{ asset('images/default-photo.jpg') }}'">
                            @else
                        @php
                            $coverUrl = $item['data']->cover_image_url;
                            if (!$coverUrl) {
                                // Fallback: try to construct URL manually
                                $coverPath = $item['data']->cover_image;
                                if ($coverPath) {
                                    $coverUrl = asset('storage/' . ltrim($coverPath, '/'));
                                } else {
                                    $coverUrl = asset('images/default-gallery.jpg');
                                }
                            }
                        @endphp
                        <div class="carousel-track">
                            @php $galleryFotos = $item['data']->fotos ?? collect(); @endphp
                            @if($galleryFotos->count() > 0)
                                @foreach($galleryFotos as $idx => $foto)
                                    @php $slideUrl = $foto->image_url ?? $coverUrl; @endphp
                                    <div class="carousel-slide {{ $loop->first ? 'active' : '' }}">
                                        <img src="{{ $slideUrl }}" 
                                                 alt="{{ $item['data']->nama }}" 
                                                 class="feed-image"
                                                 loading="lazy"
                                                 onerror="this.src='{{ asset('images/default-gallery.jpg') }}'">
                                    </div>
                                @endforeach
                            @else
                                <div class="carousel-slide active">
                                    <img src="{{ $coverUrl }}" 
                                             alt="{{ $item['data']->nama }}" 
                                             class="feed-image"
                                             loading="lazy"
                                             onerror="this.src='{{ asset('images/default-gallery.jpg') }}'">
                                </div>
                            @endif
                        </div>
                        <div class="carousel-controls" aria-hidden="true">
                            <button class="carousel-btn prev" type="button"><i class="fas fa-chevron-left"></i></button>
                            <button class="carousel-btn next" type="button"><i class="fas fa-chevron-right"></i></button>
                        </div>
                            @endif
                            </div>
                            
                        
                    <div class="feed-info">
                        @if($item['type'] === 'gallery')
                        <div class="carousel-indicators">
                            @php $countDots = isset($galleryFotos) ? max(1, $galleryFotos->count()) : 1; @endphp
                            @for($i = 0; $i < $countDots; $i++)
                                <span class="dot {{ $i === 0 ? 'active' : '' }}"></span>
                            @endfor
                        </div>
                        @endif
                        <!-- Interaction Buttons -->
                        <div class="feed-actions">
                            <button type="button" class="action-btn interaction-btn like-btn {{ ($item['interactions']['user_liked'] ?? false) ? 'liked active' : '' }}" 
                                    data-type="{{ $item['type'] === 'photo' ? 'foto' : 'gallery' }}" 
                                    data-id="{{ $item['id'] }}"
                                    data-liked="{{ ($item['interactions']['user_liked'] ?? false) ? '1' : '0' }}">
                                <i class="{{ ($item['interactions']['user_liked'] ?? false) ? 'fas' : 'far' }} fa-heart"></i>
                                <span class="count">{{ $item['interactions']['likes'] }}</span>
                            </button>
                            
                            <button type="button" class="action-btn interaction-btn bookmark-btn {{ ($item['interactions']['user_bookmarked'] ?? false) ? 'bookmarked active' : '' }}" 
                                    data-type="{{ $item['type'] === 'photo' ? 'foto' : 'gallery' }}" 
                                    data-id="{{ $item['id'] }}"
                                    data-bookmarked="{{ ($item['interactions']['user_bookmarked'] ?? false) ? '1' : '0' }}">
                                <i class="{{ ($item['interactions']['user_bookmarked'] ?? false) ? 'fas' : 'far' }} fa-bookmark"></i>
                                <span class="count">{{ $item['interactions']['bookmarks'] }}</span>
                            </button>
                            
                            <button type="button" class="action-btn interaction-btn share-btn" 
                                    data-type="{{ $item['type'] === 'photo' ? 'foto' : 'gallery' }}" 
                                    data-id="{{ $item['id'] }}">
                                <i class="fas fa-share"></i>
                                <span class="count">{{ $item['interactions']['shares'] }}</span>
                            </button>
                            
                            <button type="button" class="action-btn interaction-btn comment-btn" 
                                    data-type="{{ $item['type'] === 'photo' ? 'foto' : 'gallery' }}" 
                                    data-id="{{ $item['id'] }}">
                                <i class="fas fa-comment"></i>
                                <span class="count">{{ $item['interactions']['comments'] }}</span>
                            </button>
                            
                            @php
                                $uploader = $item['data']->uploader ?? null;
                                $uploaderEmail = $uploader->email ?? null;
                                $currentEmail = Auth::guard('web')->check() ? Auth::guard('web')->user()->email : (Auth::guard('petugas')->check() ? Auth::guard('petugas')->user()->email : null);
                            @endphp
                            @if($uploaderEmail && $currentEmail && strcasecmp($uploaderEmail, $currentEmail) !== 0)
                            <button class="action-btn report-btn" onclick="reportContent('{{ $item['type'] }}', {{ $item['id'] }})">
                                <i class="fas fa-flag"></i>
                            </button>
                            @endif
                        </div>
                        
                        <h3 class="feed-title">
                                @if($item['type'] === 'photo')
                                    {{ $item['data']->judul }}
                                @else
                                    {{ $item['data']->nama }}
                                @endif
                        </h3>
                        
                        <div class="feed-meta">
                            <span>
                                <i class="fas fa-user me-1"></i>
                                @php
                                    $uploaderName = $item['data']->uploader_name ?? 'Unknown';
                                    $uploaderRole = $item['data']->uploader_role ?? null;
                                @endphp
                                {{ $uploaderName }}
                                @if($uploaderRole === 'super_admin')
                                    <span class="badge bg-dark ms-1">Super Admin</span>
                                @elseif($uploaderRole === 'admin')
                                    <span class="badge bg-secondary ms-1">Admin</span>
                                @endif
                            </span>
                            <span>
                                <i class="fas fa-clock me-1"></i>
                                {{ $item['created_at']->diffForHumans() }}
                            </span>
                        </div>
                        
                        @if($item['type'] === 'photo' && $item['data']->deskripsi)
                            <p class="text-muted">{{ Str::limit($item['data']->deskripsi, 100) }}</p>
                        @elseif($item['type'] === 'gallery' && $item['data']->deskripsi)
                            <p class="text-muted">{{ Str::limit($item['data']->deskripsi, 100) }}</p>
                        @endif
                            
                        
                        </div>
                    </div>
                @endforeach
        @else
            <div class="empty-state">
                <i class="fas fa-images"></i>
                <h4>No content found</h4>
                <p>Try changing the filter or check back later for new content.</p>
            </div>
        @endif
    </div>
</div>

<!-- Comments Drawer -->
<div id="commentsOverlay" class="comments-overlay"></div>
<aside id="commentsDrawer" class="comments-drawer" aria-hidden="true">
    <div class="drawer-header">
        <div>
            <div class="drawer-title"><i class="fas fa-comments me-2"></i>Komentar</div>
            <div id="drawerSub" class="drawer-sub">Memuat...</div>
        </div>
        <button id="drawerClose" class="drawer-close"><i class="fas fa-times"></i></button>
    </div>
    <div id="drawerBody" class="drawer-body">
        <div class="text-muted">Tidak ada komentar.</div>
    </div>
    <div class="drawer-footer">
        <form id="drawerForm" class="drawer-form">
            <textarea id="drawerTextarea" placeholder="Tulis komentar..."></textarea>
            <button type="submit" class="send-btn"><i class="fas fa-paper-plane me-1"></i>Kirim</button>
        </form>
    </div>
    <input type="hidden" id="drawerPostType" />
    <input type="hidden" id="drawerPostId" />
    <input type="hidden" id="drawerCardUid" />
  </aside>

<!-- Report Modal -->
<div class="modal fade report-modal" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reportModalLabel">
                    <i class="fas fa-flag me-2"></i>Report Content
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="reportForm">
                    <input type="hidden" id="reportType" name="type">
                    <input type="hidden" id="reportId" name="id">
                    <p class="text-muted mb-2">Pilih alasan yang paling sesuai. Laporanmu akan ditinjau oleh admin.</p>
                    <div class="mb-2">
                        <div class="form-check"><input class="form-check-input" type="radio" name="reason" id="r_spam" value="spam" checked><label class="form-check-label" for="r_spam">Spam atau iklan</label></div>
                        <div class="form-check"><input class="form-check-input" type="radio" name="reason" id="r_hate" value="hate_speech"><label class="form-check-label" for="r_hate">Ujaran kebencian / SARA</label></div>
                        <div class="form-check"><input class="form-check-input" type="radio" name="reason" id="r_harass" value="harassment"><label class="form-check-label" for="r_harass">Pelecehan atau perundungan</label></div>
                        <div class="form-check"><input class="form-check-input" type="radio" name="reason" id="r_sex" value="sexual_content"><label class="form-check-label" for="r_sex">Konten seksual / tidak pantas</label></div>
                        <div class="form-check"><input class="form-check-input" type="radio" name="reason" id="r_violence" value="violence"><label class="form-check-label" for="r_violence">Kekerasan atau ancaman</label></div>
                        <div class="form-check"><input class="form-check-input" type="radio" name="reason" id="r_other" value="other"><label class="form-check-label" for="r_other">Lainnya</label></div>
                    </div>
                    <div class="mb-3">
                        <label for="reportDetails" class="form-label">Keterangan (opsional)</label>
                        <textarea class="form-control" id="reportDetails" name="details" rows="3" placeholder="Jelaskan detail laporan (opsional)"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitReport()">
                    <i class="fas fa-flag me-1"></i>Submit Report
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Initialize FYP page
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Admin FYP page loaded');
        console.log('Interaction buttons found:', document.querySelectorAll('.interaction-btn').length);
        
        // Load initial states for all content
        setTimeout(() => {
            if (window.InteractionStateManager) {
                window.InteractionStateManager.loadInitialStates();
            }
        }, 1000);

        // IntersectionObserver for active card focus
        const cards = Array.from(document.querySelectorAll('.feed-card'));
        const setActiveCard = () => {
            let best = null; let bestDelta = Infinity;
            const viewportCenter = window.innerHeight / 2;
            cards.forEach(card => {
                const rect = card.getBoundingClientRect();
                const cardCenter = rect.top + rect.height / 2;
                const delta = Math.abs(cardCenter - viewportCenter);
                if (delta < bestDelta) { bestDelta = delta; best = card; }
            });
            cards.forEach(c => c.classList.remove('active','dim'));
            if (best) {
                best.classList.add('active');
                cards.forEach(c => { if (c !== best) c.classList.add('dim'); });
            }
        };
        const io = new IntersectionObserver((entries)=>{
            if (entries.some(e=>e.isIntersecting)) setActiveCard();
        }, { root: null, rootMargin: '0px', threshold: [0.25, 0.5, 0.75] });
        cards.forEach(c => io.observe(c));
        window.addEventListener('scroll', () => { window.requestAnimationFrame(setActiveCard); }, { passive: true });
        window.addEventListener('resize', setActiveCard);
        setActiveCard();

        // Basic carousel (support single image gracefully)
        document.querySelectorAll('.feed-card').forEach(card => {
            const track = card.querySelector('.carousel-track');
            if (!track) return; // only for galleries
            const slides = Array.from(track.querySelectorAll('.carousel-slide'));
            if (slides.length <= 1) {
                const ctrls = card.querySelector('.carousel-controls');
                if (ctrls) ctrls.style.display = 'none';
                return;
            }
            let idx = 0;
            const dots = Array.from(card.querySelectorAll('.carousel-indicators .dot'));
            const show = (i) => {
                slides.forEach((s, si) => s.classList.toggle('active', si === i));
                dots.forEach((d, di) => d.classList.toggle('active', di === i));
            };
            const prev = card.querySelector('.carousel-btn.prev');
            const next = card.querySelector('.carousel-btn.next');
            prev?.addEventListener('click', () => { idx = (idx - 1 + slides.length) % slides.length; show(idx); });
            next?.addEventListener('click', () => { idx = (idx + 1) % slides.length; show(idx); });

            // touch swipe
            let startX = 0, dist = 0;
            track.addEventListener('touchstart', (e)=>{ startX = e.touches[0].clientX; }, { passive: true });
            track.addEventListener('touchmove', (e)=>{ dist = e.touches[0].clientX - startX; }, { passive: true });
            track.addEventListener('touchend', ()=>{
                if (Math.abs(dist) > 40) {
                    if (dist < 0) { idx = (idx + 1) % slides.length; }
                    else { idx = (idx - 1 + slides.length) % slides.length; }
                    show(idx);
                }
                dist = 0; startX = 0;
            });
        });

        // Comments drawer handlers (Admin) - legacy block wrapped to avoid aborting init
        (function(){
        // Comments drawer handlers (Admin)
        const overlay = document.getElementById('a_commentsOverlay');
        const drawer = document.getElementById('a_commentsDrawer');
        const drawerBody = document.getElementById('a_drawerBody');
        const drawerSub = document.getElementById('a_drawerSub');
        const drawerClose = document.getElementById('a_drawerClose');
        const form = document.getElementById('a_drawerForm');
        const textarea = document.getElementById('a_drawerTextarea');
        const postTypeEl = document.getElementById('a_drawerPostType');
        const postIdEl = document.getElementById('a_drawerPostId');
        const cardUidEl = document.getElementById('a_drawerCardUid');
        // Guard: if this legacy set of elements isn't present, skip wiring to avoid null addEventListener errors
        if (!form || !textarea || !postTypeEl || !postIdEl) {
            try { console.warn('Legacy admin drawer nodes not found, skipping legacy wiring'); } catch(e) {}
            return; // return from legacy IIFE only
        }

        function openCommentsDrawer(type, id, card) {
            postTypeEl.value = type;
            postIdEl.value = id;
            cardUidEl.value = card ? (card.getAttribute('data-uid') || '') : '';
            drawerSub.textContent = `${type} • #${id}`;
            overlay.classList.add('show');
            drawer.classList.add('show');
            if (card) card.classList.add('commenting');
            loadComments(type, id);
            setTimeout(() => textarea?.focus(), 200);
        }

        function closeCommentsDrawer() {
            overlay.classList.remove('show');
            drawer.classList.remove('show');
            document.querySelectorAll('.feed-card.commenting').forEach(c => c.classList.remove('commenting'));
            if (previewPane) {
                previewPane.classList.remove('show');
                previewPane.setAttribute('aria-hidden','true');
                previewPane.innerHTML = '';
            }
            // Unlock scroll and restore position
            try {
                document.body.classList.remove('comments-open');
                document.body.style.position = '';
                document.body.style.top = '';
                document.body.style.left = '';
                document.body.style.right = '';
                window.scrollTo({ top: scrollYBefore, behavior: 'instant' });
            } catch(e) {}
        }

        async function loadComments(type, id) {
            drawerBody.innerHTML = '<div class="text-muted">Loading comments...</div>';
            try {
                const res = await fetch(`/api/comments/${type}/${id}`);
                const data = await res.json();
                const comments = data?.comments || [];
                if (!comments.length) { drawerBody.innerHTML = '<div class="text-muted">Belum ada komentar</div>'; return; }
                const renderReplies = (replies=[]) => {
                    if (!replies || !replies.length) return '';
                    return `<div class="replies-container">${replies.map(reply => `
                        <div class=\"reply-item comment-item\">
                            <div class=\"d-flex justify-content-between\"><strong>${reply.user?.name || 'User'}</strong><small class=\"text-muted\">${reply.created_at || ''}</small></div>
                            <div class=\"mt-1\">${reply.komentar || ''}</div>
                            <div class=\"comment-actions mt-2\"><button class=\"comment-like-btn ${reply.is_liked ? 'liked' : ''}\" data-comment-id=\"${reply.id}\"><i class=\"far fa-heart\"></i> <span class=\"c-like\">${reply.likes_count || 0}</span></button></div>
                        </div>`).join('')}</div>`;
                };
                drawerBody.innerHTML = comments.map(c => `
                    <div class=\"comment-item\" data-comment-id=\"${c.id}\"> 
                        <div class=\"d-flex justify-content-between\"><strong>${c.user?.name || 'User'}</strong><small class=\"text-muted\">${c.created_at || ''}</small></div>
                        <div class=\"mt-1\">${c.komentar || ''}</div>
                        <div class=\"comment-actions mt-2\"><button class=\"comment-like-btn ${c.is_liked ? 'liked' : ''}\" data-comment-id=\"${c.id}\"><i class=\"far fa-heart\"></i> <span class=\"c-like\">${c.likes_count || 0}</span></button><button class=\"comment-reply-btn\" data-reply-target=\"${c.id}\"><i class=\"fas fa-reply\"></i> Balas</button></div>
                        <div class=\"reply-form mt-2\" id=\"a-reply-form-${c.id}\" style=\"display:none\"><form data-parent-id=\"${c.id}\"><div class=\"input-group\"><textarea class=\"form-control\" rows=\"2\" placeholder=\"Tulis balasan...\" required></textarea><button class=\"btn btn-primary btn-sm\" type=\"submit\"><i class=\"fas fa-paper-plane\"></i></button></div></form></div>
                        ${renderReplies(c.replies)}
                    </div>`).join('');

                drawerBody.querySelectorAll('.comment-like-btn').forEach(b => b.addEventListener('click', async () => {
                    const cid = b.getAttribute('data-comment-id');
                    try { await fetch('/api/comments/like', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: JSON.stringify({ comment_id: parseInt(cid,10) })}); loadComments(type, id); } catch {}
                }));
                drawerBody.querySelectorAll('.comment-reply-btn').forEach(b => b.addEventListener('click', () => {
                    const target = b.getAttribute('data-reply-target');
                    const el = document.getElementById(`a-reply-form-${target}`);
                    if (el) el.style.display = el.style.display === 'none' ? 'block' : 'none';
                }));
                drawerBody.querySelectorAll('.reply-form form').forEach(f => f.addEventListener('submit', async (ev) => {
                    ev.preventDefault();
                    const parentId = parseInt(f.getAttribute('data-parent-id'),10);
                    const text = f.querySelector('textarea').value.trim();
                    if (!text) return;
                    try { await fetch('/api/comments/store', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: JSON.stringify({ post_id: parseInt(id,10), post_type: type, parent_id: parentId, reply: text, komentar: text })}); loadComments(type, id);} catch {}
                }));
            } catch (e) { drawerBody.innerHTML = '<div class="text-danger">Gagal memuat komentar</div>'; }
        }

        // submit new comment
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const type = postTypeEl.value;
            const id = parseInt(postIdEl.value, 10);
            const text = textarea.value.trim();
            if (!text) return;
            try {
                const res = await fetch('/api/comments/store', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: JSON.stringify({ post_type: type, post_id: id, komentar: text })});
                const data = await res.json();
                if (data?.success) {
                    textarea.value = '';
                    loadComments(type, id);
                    const card = document.querySelector(`.feed-card .comment-btn[data-id="${id}"]`)?.closest('.feed-card');
                    const btn = card?.querySelector('.comment-btn .count');
                    if (btn && typeof data.comments_count !== 'undefined') btn.textContent = data.comments_count;
                } else { alert(data?.message || 'Gagal menambahkan komentar'); }
            } catch { alert('Gagal menambahkan komentar'); }
        });

        drawerClose.addEventListener('click', closeCommentsDrawer);
        overlay.addEventListener('click', closeCommentsDrawer);

        // Bind local comment buttons
        document.querySelectorAll('.feed-card .comment-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault(); e.stopPropagation();
                const id = btn.getAttribute('data-id');
                const card = btn.closest('.feed-card');
                const orig = card?.getAttribute('data-original-type') || 'photo';
                const type = (orig === 'photo' || orig === 'gallery') ? orig : 'photo';
                openCommentsDrawer(type, id, card);
            });
        });

        })(); // end legacy block

        // Comments drawer handlers (Admin FYP) - scoped to avoid re-declarations
        (function(){
        'use strict';
        let overlay = document.getElementById('commentsOverlay');
        let drawer = document.getElementById('commentsDrawer');
        let drawerBody = document.getElementById('drawerBody');
        let drawerSub = document.getElementById('drawerSub');
        let drawerClose = document.getElementById('drawerClose');
        let form = document.getElementById('drawerForm');
        let textarea = document.getElementById('drawerTextarea');
        let postTypeEl = document.getElementById('drawerPostType');
        let postIdEl = document.getElementById('drawerPostId');
        let cardUidEl = document.getElementById('drawerCardUid');
        let previewPane = document.getElementById('commentsPreview');

        // If drawer nodes are missing (due to partial markup), create them dynamically
        if (!overlay || !drawer) {
            const wrapper = document.createElement('div');
            wrapper.innerHTML = `
            <div id="commentsOverlay" class="comments-overlay"></div>
            <aside id="commentsDrawer" class="comments-drawer" aria-hidden="true">
                <div class="drawer-header">
                    <div>
                        <div class="drawer-title"><i class="fas fa-comments me-2"></i>Komentar</div>
                        <div id="drawerSub" class="drawer-sub">Memuat...</div>
                    </div>
                    <button id="drawerClose" class="drawer-close"><i class="fas fa-times"></i></button>
                </div>
                <div id="drawerBody" class="drawer-body"><div class="text-muted">Tidak ada komentar.</div></div>
                <div class="drawer-footer">
                    <form id="drawerForm" class="drawer-form">
                        <textarea id="drawerTextarea" placeholder="Tulis komentar..."></textarea>
                        <button type="submit" class="send-btn"><i class="fas fa-paper-plane me-1"></i>Kirim</button>
                    </form>
                </div>
                <input type="hidden" id="drawerPostType" />
                <input type="hidden" id="drawerPostId" />
                <input type="hidden" id="drawerCardUid" />
            </aside>`;
            document.body.appendChild(wrapper);
            // requery
            overlay = document.getElementById('commentsOverlay');
            drawer = document.getElementById('commentsDrawer');
            drawerBody = document.getElementById('drawerBody');
            drawerSub = document.getElementById('drawerSub');
            drawerClose = document.getElementById('drawerClose');
            form = document.getElementById('drawerForm');
            textarea = document.getElementById('drawerTextarea');
            postTypeEl = document.getElementById('drawerPostType');
            postIdEl = document.getElementById('drawerPostId');
            cardUidEl = document.getElementById('drawerCardUid');
        }

        if (!overlay || !drawer || !drawerBody || !drawerSub || !drawerClose || !form || !textarea || !postTypeEl || !postIdEl) {
            try { console.warn('Comments drawer DOM still not found, cannot wire'); } catch(e) {}
            return;
        }

        let scrollYBefore = 0;

        function renderPreview(card) {
            if (!previewPane) return;
            try {
                previewPane.innerHTML = '';
                if (card) {
                    const clone = card.cloneNode(true);
                    // strip any IDs to avoid duplicates
                    clone.querySelectorAll('[id]').forEach(n=>n.removeAttribute('id'));
                    // remove classes/styles that could dim/blur
                    clone.classList.remove('commenting','dimmed','blurred');
                    clone.style.filter = 'none';
                    clone.style.opacity = '';
                    clone.querySelectorAll('*').forEach(el=>{ el.style && (el.style.filter = ''); });
                    previewPane.appendChild(clone);
                    previewPane.classList.add('show');
                    previewPane.setAttribute('aria-hidden','false');
                } else {
                    previewPane.classList.remove('show');
                    previewPane.setAttribute('aria-hidden','true');
                }
            } catch(e) {}
        }

        function openCommentsDrawer(type, id, card) {
            postTypeEl.value = type;
            postIdEl.value = id;
            cardUidEl.value = card ? (card.getAttribute('data-uid') || '') : '';
            drawerSub.textContent = `${type} • #${id}`;
            overlay.classList.add('show');
            drawer.classList.add('show');
            if (card) card.classList.add('commenting');
            renderPreview(card);
            // Lock scroll and keep current position
            try {
                scrollYBefore = window.scrollY || window.pageYOffset;
                document.body.classList.add('comments-open');
                document.body.style.position = 'fixed';
                document.body.style.top = `-${scrollYBefore}px`;
                document.body.style.left = '0';
                document.body.style.right = '0';
            } catch(e) {}
            // Center the original card vertically for focus
            try {
                if (card) {
                    const rect = card.getBoundingClientRect();
                    const delta = rect.top - (window.innerHeight * 0.2);
                    window.scrollBy({ top: delta, behavior: 'smooth' });
                }
            } catch(e) {}
            loadComments(type, id);
            setTimeout(() => textarea && textarea.focus && textarea.focus(), 200);
        }

        function closeCommentsDrawer() {
            overlay.classList.remove('show');
            drawer.classList.remove('show');
            document.querySelectorAll('.feed-card.commenting').forEach(c => c.classList.remove('commenting'));
        }

        async function loadComments(type, id) {
            drawerBody.innerHTML = '<div class="text-muted">Loading comments...</div>';
            try {
                const res = await fetch(`/api/comments/${type}/${id}`);
                const data = await res.json();
                const comments = data?.comments || [];
                if (!comments.length) {
                    drawerBody.innerHTML = '<div class="text-muted">Belum ada komentar</div>';
                    return;
                }
                const renderReplies = (replies=[]) => {
                    if (!replies || !replies.length) return '';
                    return `<div class=\"replies-container\">${replies.map(reply => `
                        <div class=\"reply-item comment-item\">
                            <div class=\"d-flex justify-content-between\">
                                <strong>${reply.user?.name || 'User'}</strong>
                                <small class=\"text-muted\">${reply.created_at || ''}</small>
                            </div>
                            <div class=\"mt-1\">${reply.komentar || ''}</div>
                            <div class=\"comment-actions mt-2\">
                                <button class=\"comment-like-btn ${reply.is_liked ? 'liked' : ''}\" data-comment-id=\"${reply.id}\"><i class=\"far fa-heart\"></i> <span class=\"c-like\">${reply.likes_count || 0}</span></button>
                            </div>
                        </div>
                    `).join('')}</div>`;
                };
                drawerBody.innerHTML = comments.map(c => `
                    <div class=\"comment-item\" data-comment-id=\"${c.id}\">
                        <div class=\"d-flex justify-content-between\">
                            <strong>${c.user?.name || 'User'}</strong>
                            <small class=\"text-muted\">${c.created_at || ''}</small>
                        </div>
                        <div class=\"mt-1\">${c.komentar || ''}</div>
                        <div class=\"comment-actions mt-2\">
                            <button class=\"comment-like-btn ${c.is_liked ? 'liked' : ''}\" data-comment-id=\"${c.id}\"><i class=\"far fa-heart\"></i> <span class=\"c-like\">${c.likes_count || 0}</span></button>
                            <button class=\"comment-reply-btn\" data-reply-target=\"${c.id}\"><i class=\"fas fa-reply\"></i> Balas</button>
                        </div>
                        <div class=\"reply-form mt-2\" id=\"reply-form-${c.id}\" style=\"display:none\"> 
                            <form data-parent-id=\"${c.id}\">
                                <div class=\"input-group\">
                                    <textarea class=\"form-control\" rows=\"2\" placeholder=\"Tulis balasan...\" required></textarea>
                                    <button class=\"btn btn-primary btn-sm\" type=\"submit\"><i class=\"fas fa-paper-plane\"></i></button>
                                </div>
                            </form>
                        </div>
                        ${renderReplies(c.replies)}
                    </div>
                `).join('');

                // Bind like/reply handlers inside drawer
                drawerBody.querySelectorAll('.comment-like-btn').forEach(b => b.addEventListener('click', async () => {
                    const cid = b.getAttribute('data-comment-id');
                    try {
                        await fetch('/api/comments/like', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: JSON.stringify({ comment_id: parseInt(cid,10) })});
                        loadComments(type, id);
                    } catch {}
                }));
                drawerBody.querySelectorAll('.comment-reply-btn').forEach(b => b.addEventListener('click', () => {
                    const target = b.getAttribute('data-reply-target');
                    const el = document.getElementById(`reply-form-${target}`);
                    if (el) el.style.display = el.style.display === 'none' ? 'block' : 'none';
                }));
                drawerBody.querySelectorAll('.reply-form form').forEach(f => f.addEventListener('submit', async (ev) => {
                    ev.preventDefault();
                    const parentId = parseInt(f.getAttribute('data-parent-id'),10);
                    const text = f.querySelector('textarea').value.trim();
                    if (!text) return;
                    try {
                        await fetch('/api/comments/store', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: JSON.stringify({ post_id: parseInt(postIdEl.value,10), post_type: postTypeEl.value, parent_id: parentId, reply: text, komentar: text })});
                        loadComments(postTypeEl.value, parseInt(postIdEl.value,10));
                    } catch {}
                }));
            } catch (e) {
                drawerBody.innerHTML = '<div class="text-danger">Gagal memuat komentar</div>';
            }
        }

        // Submit new comment
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const type = postTypeEl.value;
            const id = parseInt(postIdEl.value, 10);
            const text = textarea.value.trim();
            if (!text) return;
            try {
                const res = await fetch('/api/comments/store', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ post_type: type, post_id: id, komentar: text })
                });
                const data = await res.json();
                if (data?.success) {
                    textarea.value = '';
                    loadComments(type, id);
                    // Update comment count on the button
                    const card = document.querySelector(`.feed-card [data-action=\"comment\"][data-id=\"${id}\"]`)?.closest('.feed-card');
                    const btn = card?.querySelector('.comment-btn .count');
                    if (btn && typeof data.comments_count !== 'undefined') btn.textContent = data.comments_count;
                } else {
                    alert(data?.message || 'Gagal menambahkan komentar');
                }
            } catch {
                alert('Gagal menambahkan komentar');
            }
        });

        drawerClose.addEventListener('click', closeCommentsDrawer);
        overlay.addEventListener('click', closeCommentsDrawer);

        // Bind comment buttons
        document.querySelectorAll('.feed-card .comment-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const id = btn.getAttribute('data-id');
                const card = btn.closest('.feed-card');
                const orig = card?.getAttribute('data-original-type') || 'photo';
                const type = (orig === 'photo' || orig === 'gallery') ? orig : 'photo';
                openCommentsDrawer(type, id, card);
            });
        });

        // Also respond to global event from GlobalInteractionSystem
        window.addEventListener('fyp-comments-open', (ev) => {
            const { type, id } = ev.detail || {}; if (!type || !id) return;
            const button = document.querySelector(`.feed-card .comment-btn[data-id="${id}"]`);
            const card = button?.closest('.feed-card');
            openCommentsDrawer(type, id, card);
        });

            // Success banner in console
            try { console.log('%cComments drawer ready ✓','color:#16a34a;font-weight:700'); } catch(e) {}
        })();
    });
</script>
<script>
    function changeFilter(filter) {
        // Show loading state
        document.getElementById('fyp-content').style.display = 'none';
        
        // Navigate to new filter
        window.location.href = `{{ route('admin.fyp.index') }}?filter=${filter}`;
    }

    function reportContent(type, id) {
        document.getElementById('reportType').value = type;
        document.getElementById('reportId').value = id;
        document.getElementById('reportReason').value = '';
        
        const modal = new bootstrap.Modal(document.getElementById('reportModal'));
        modal.show();
    }

    function submitReport() {
        const form = document.getElementById('reportForm');
        const data = {
            type: form.type.value,
            id: parseInt(form.id.value),
            reason: form.querySelector('input[name="reason"]:checked')?.value,
            details: form.details.value || ''
        };

        fetch('{{ route("admin.fyp.report") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) { alert(data.error); return; }
            alert('Report submitted successfully!');
            const modal = bootstrap.Modal.getInstance(document.getElementById('reportModal'));
            modal.hide();
        })
        .catch(() => alert('An error occurred while submitting the report'));
    }
</script>
@endsection
