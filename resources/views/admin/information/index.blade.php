@extends('layouts.admin')

@section('title', 'Manage Information')
@section('page-title', 'Manage Information')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    <i class="fas fa-info-circle text-primary"></i> Manage Information
                </h2>
                <button class="btn btn-add-deepsky" data-bs-toggle="modal" data-bs-target="#addInfoModal">
                    <i class="fas fa-plus me-2"></i>Add New Information
                </button>
            </div>
            <p class="text-muted">Manage school information sections for all roles</p>
        </div>
    </div>

    <!-- Tabs for Categories -->
    <ul class="nav nav-pills mb-4" id="categoryTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="profile-tab" data-bs-toggle="pill" data-bs-target="#profile" type="button" role="tab">
                <i class="fas fa-school me-2"></i>School Profile
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="majors-tab" data-bs-toggle="pill" data-bs-target="#majors" type="button" role="tab">
                <i class="fas fa-graduation-cap me-2"></i>Majors
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="extracurricular-tab" data-bs-toggle="pill" data-bs-target="#extracurricular" type="button" role="tab">
                <i class="fas fa-futbol me-2"></i>Extracurricular
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="achievement-tab" data-bs-toggle="pill" data-bs-target="#achievement" type="button" role="tab">
                <i class="fas fa-trophy me-2"></i>Achievements
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="location-tab" data-bs-toggle="pill" data-bs-target="#location" type="button" role="tab">
                <i class="fas fa-map-marker-alt me-2"></i>Location
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="contact-tab" data-bs-toggle="pill" data-bs-target="#contact" type="button" role="tab">
                <i class="fas fa-phone me-2"></i>Contact
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="categoryTabContent">
        @php
        $categories = [
            'profile' => ['name' => 'School Profile', 'icon' => 'school', 'color' => 'primary'],
            'majors' => ['name' => 'Majors', 'icon' => 'graduation-cap', 'color' => 'success'],
            'extracurricular' => ['name' => 'Extracurricular Activities', 'icon' => 'futbol', 'color' => 'info'],
            'achievement' => ['name' => 'Achievements', 'icon' => 'trophy', 'color' => 'warning'],
            'location' => ['name' => 'Location', 'icon' => 'map-marker-alt', 'color' => 'danger'],
            'contact' => ['name' => 'Contact', 'icon' => 'phone', 'color' => 'secondary'],
        ];
        @endphp

        @foreach($categories as $categoryKey => $categoryData)
        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $categoryKey }}" role="tabpanel">
            <div class="card">
                <div class="card-header bg-{{ $categoryData['color'] }} text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-{{ $categoryData['icon'] }} me-2"></i>{{ $categoryData['name'] }}
                    </h5>
                </div>
                <div class="card-body">
                    @if(isset($sections[$categoryKey]) && $sections[$categoryKey]->count() > 0)
                    <div class="row">
                        @foreach($sections[$categoryKey] as $section)
                        <div class="col-md-6 mb-3">
                            <div class="card border-{{ $categoryData['color'] }} h-100">
                                @if($section->image && in_array($section->category, ['profile', 'majors', 'extracurricular', 'achievement']))
                                <img src="{{ $section->image_url }}" class="card-img-top" alt="{{ $section->title }}" style="height: 200px; object-fit: cover;" onerror="if(!this.dataset.fallbackTried){this.dataset.fallbackTried='1';this.src='/storage/{{ $section->image }}';}else{console.error('Image failed:',this.src);this.style.display='none';}">
                                @endif
                                <div class="card-body">
                                    @if($section->category === 'location')
                                        <h5 class="card-title"><i class="fas fa-map-marker-alt me-2"></i>{{ $section->title ?: 'Location Info' }}</h5>
                                        <p class="mb-2"><strong><i class="fas fa-home me-2 text-primary"></i>Address:</strong><br>{{ $section->address }}</p>
                                        @if($section->phone_number)
                                        <p class="mb-2"><strong><i class="fas fa-phone me-2 text-success"></i>Phone:</strong> {{ $section->phone_number }}</p>
                                        @endif
                                        @if($section->email)
                                        <p class="mb-2"><strong><i class="fas fa-envelope me-2 text-info"></i>Email:</strong> {{ $section->email }}</p>
                                        @endif
                                        @if($section->map_embed)
                                        <p class="mb-0"><i class="fas fa-map me-2 text-danger"></i><span class="badge bg-success">Map Available</span></p>
                                        @endif
                                    @elseif($section->category === 'contact')
                                        <h5 class="card-title"><i class="fas fa-phone me-2"></i>{{ $section->title ?: 'Contact Info' }}</h5>
                                        <p class="mb-2"><strong><i class="fas fa-phone me-2 text-success"></i>Phone:</strong> {{ $section->phone_number }}</p>
                                        <p class="mb-3"><strong><i class="fas fa-envelope me-2 text-info"></i>Email:</strong> {{ $section->email }}</p>
                                        <div class="social-links">
                                            @if($section->instagram)
                                            <a href="{{ $section->instagram }}" target="_blank" class="btn btn-sm btn-outline-danger me-1" title="Instagram">
                                                <i class="fab fa-instagram"></i>
                                            </a>
                                            @endif
                                            @if($section->tiktok)
                                            <a href="{{ $section->tiktok }}" target="_blank" class="btn btn-sm btn-outline-dark me-1" title="TikTok">
                                                <i class="fab fa-tiktok"></i>
                                            </a>
                                            @endif
                                            @if($section->youtube)
                                            <a href="{{ $section->youtube }}" target="_blank" class="btn btn-sm btn-outline-danger me-1" title="YouTube">
                                                <i class="fab fa-youtube"></i>
                                            </a>
                                            @endif
                                            @if($section->telegram)
                                            <a href="{{ $section->telegram }}" target="_blank" class="btn btn-sm btn-outline-info me-1" title="Telegram">
                                                <i class="fab fa-telegram"></i>
                                            </a>
                                            @endif
                                        </div>
                                    @else
                                        <h5 class="card-title">{{ $section->title }}</h5>
                                        <p class="card-text text-muted small mb-2">
                                            {!! Str::limit(strip_tags($section->content), 150) !!}
                                        </p>
                                    @endif
                                    <div class="text-muted small mt-3">
                                        <div><strong>Created by:</strong> {{ $section->creator->username ?? 'Unknown' }} ({{ $section->creator->name ?? 'Unknown' }})</div>
                                        <div><strong>Last updated by:</strong> {{ $section->updater->username ?? $section->creator->username ?? 'Unknown' }} ({{ $section->updater->name ?? $section->creator->name ?? 'Unknown' }})</div>
                                        <div><strong>Last updated on:</strong> {{ $section->updated_at->format('F d, Y \a\t g:i A') }}</div>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <button class="btn btn-sm btn-view-cyan" onclick="viewInfo({{ $section->id }})">
                                        <i class="fas fa-eye me-1"></i>View
                                    </button>
                                    <button class="btn btn-sm btn-edit-aqua" onclick="editInfo({{ $section->id }})">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </button>
                                    <button class="btn btn-sm btn-delete-red" onclick="deleteInfo({{ $section->id }}, '{{ $section->title }}')">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No information sections found for this category.</p>
                        <button class="btn btn-add-deepsky" data-bs-toggle="modal" data-bs-target="#addInfoModal" onclick="preSelectCategory('{{ $categoryKey }}')">
                            <i class="fas fa-plus me-2"></i>Add First Entry
                        </button>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Add Information Modal -->
<div class="modal fade" id="addInfoModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="addInfoForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add New Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Information Category <span class="text-danger">*</span></label>
                        <select class="form-select" name="category" id="addCategory" required>
                            <option value="">Select Information Category</option>
                            <option value="profile">School Profile</option>
                            <option value="majors">Majors</option>
                            <option value="extracurricular">Extracurricular Activities</option>
                            <option value="achievement">Achievements</option>
                            <option value="location">Location</option>
                            <option value="contact">Contact</option>
                        </select>
                    </div>

                    <!-- DEFAULT FIELDS (Profile, Majors, Extracurricular, Achievement) -->
                    <div id="addDefaultFields" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" id="addTitle">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Content <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="content" id="addContent" rows="8"></textarea>
                            <small class="text-muted">You can use HTML tags for formatting</small>
                        </div>
                        <div class="mb-3">
                            <label for="addImages" class="form-label">
                                <i class="fas fa-images me-2"></i>
                                Upload Images <span class="text-muted">(Optional)</span>
                            </label>
                            <div class="file-input-wrapper">
                                <label for="addImages" class="file-input-label" id="addImagesLabel">
                                    <i class="fas fa-cloud-upload-alt me-2"></i>
                                    Select Images
                                </label>
                                <input type="file" 
                                       class="form-control" 
                                       id="addImages" 
                                       name="images[]" 
                                       accept="image/*"
                                       multiple>
                            </div>
                            <div class="form-text mt-2">
                                <i class="fas fa-info-circle me-1"></i>
                                Upload new images to add (max 30MB per file). Supported formats: JPG, PNG, GIF
                            </div>
                            <div class="multiple-images-preview" id="addImagesPreview"></div>
                        </div>
                    </div>

                    <!-- LOCATION FIELDS -->
                    <div id="addLocationFields" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label">Location Title</label>
                            <input type="text" class="form-control" name="title" id="addLocationTitle" placeholder="e.g., SMKN 4 Campus Location">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Full Address <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="address" id="addAddress" placeholder="e.g., Jl. Pendidikan No. 10, Bandung, Indonesia">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" name="phone_number" id="addLocationPhone" placeholder="+62 812-3456-7890">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="addLocationEmail" placeholder="info@smkn4gallery.sch.id">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Google Maps Embed Code</label>
                            <textarea class="form-control" name="map_embed" id="addMapEmbed" rows="4" placeholder="<iframe src='https://maps.google.com/...'></iframe>"></textarea>
                            <small class="text-muted">Paste the iframe embed code from Google Maps</small>
                        </div>
                        <div id="addMapPreview" class="mt-3"></div>
                    </div>

                    <!-- CONTACT FIELDS -->
                    <div id="addContactFields" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label">Contact Title</label>
                            <input type="text" class="form-control" name="title" id="addContactTitle" placeholder="Official School Contact">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="phone_number" id="addContactPhone" placeholder="+62 812-9999-8888">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" id="addContactEmail" placeholder="contact@smkn4gallery.sch.id">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-instagram text-danger me-2"></i> Instagram URL</label>
                            <input type="url" class="form-control" name="instagram" id="addInstagram" placeholder="https://instagram.com/smkn4gallery">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-tiktok me-2"></i> TikTok URL</label>
                            <input type="url" class="form-control" name="tiktok" id="addTiktok" placeholder="https://tiktok.com/@smkn4gallery">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-youtube text-danger me-2"></i> YouTube URL</label>
                            <input type="url" class="form-control" name="youtube" id="addYoutube" placeholder="https://youtube.com/@smkn4gallery">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-telegram text-info me-2"></i> Telegram URL</label>
                            <input type="url" class="form-control" name="telegram" id="addTelegram" placeholder="https://t.me/smkn4gallery">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Save Information
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Information Modal -->
<div class="modal fade" id="editInfoModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="editInfoForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="info_id" id="edit_info_id">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Information Category <span class="text-danger">*</span></label>
                        <select class="form-select" name="category" id="edit_category" required>
                            <option value="profile">School Profile</option>
                            <option value="majors">Majors</option>
                            <option value="extracurricular">Extracurricular Activities</option>
                            <option value="achievement">Achievements</option>
                            <option value="location">Location</option>
                            <option value="contact">Contact</option>
                        </select>
                    </div>

                    <!-- DEFAULT FIELDS (Profile, Majors, Extracurricular, Achievement) -->
                    <div id="editDefaultFields" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" id="edit_title">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Content <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="content" id="edit_content" rows="8"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-image me-2"></i>
                                Current Images
                            </label>
                            <div class="multiple-images-preview" id="editCurrentImagesPreview"></div>
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Click fullscreen icon to view, X button to delete
                            </small>
                        </div>
                        <div class="mb-3">
                            <label for="editImages" class="form-label">
                                <i class="fas fa-images me-2"></i>
                                Add More Images <span class="text-muted">(Optional)</span>
                            </label>
                            <div class="file-input-wrapper">
                                <label for="editImages" class="file-input-label" id="editImagesLabel">
                                    <i class="fas fa-cloud-upload-alt me-2"></i>
                                    Select Additional Images
                                </label>
                                <input type="file" 
                                       class="form-control" 
                                       id="editImages" 
                                       name="images[]" 
                                       accept="image/*"
                                       multiple>
                            </div>
                            <div class="form-text mt-2">
                                <i class="fas fa-info-circle me-1"></i>
                                Add more images to this information (max 30MB per file)
                            </div>
                            <div class="multiple-images-preview" id="editNewImagesPreview"></div>
                        </div>
                    </div>

                    <!-- LOCATION FIELDS -->
                    <div id="editLocationFields" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label">Location Title</label>
                            <input type="text" class="form-control" name="title" id="edit_location_title">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Full Address <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="address" id="edit_address">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" name="phone_number" id="edit_location_phone">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="edit_location_email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Google Maps Embed Code</label>
                            <textarea class="form-control" name="map_embed" id="edit_map_embed" rows="4"></textarea>
                            <small class="text-muted">Paste the iframe embed code from Google Maps</small>
                        </div>
                        <div id="editMapPreview" class="mt-3"></div>
                    </div>

                    <!-- CONTACT FIELDS -->
                    <div id="editContactFields" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label">Contact Title</label>
                            <input type="text" class="form-control" name="title" id="edit_contact_title">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="phone_number" id="edit_contact_phone">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" id="edit_contact_email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-instagram text-danger me-2"></i> Instagram URL</label>
                            <input type="url" class="form-control" name="instagram" id="edit_instagram">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-tiktok me-2"></i> TikTok URL</label>
                            <input type="url" class="form-control" name="tiktok" id="edit_tiktok">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-youtube text-danger me-2"></i> YouTube URL</label>
                            <input type="url" class="form-control" name="youtube" id="edit_youtube">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-telegram text-info me-2"></i> Telegram URL</label>
                            <input type="url" class="form-control" name="telegram" id="edit_telegram">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-2"></i>Update Information
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Information Modal -->
<div class="modal fade" id="viewInfoModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="view_title"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="view_image_container"></div>
                <div id="view_content" class="mt-3"></div>
                <hr>
                <div class="text-muted small" id="view_metadata"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Fullscreen Image Modal - Gallery Style -->
<div id="fullscreenModal" class="fullscreen-modal">
    <div class="fullscreen-content">
        <img id="fullscreenImage" class="fullscreen-image" src="" alt="Fullscreen Preview">
        <div class="fullscreen-controls">
            <button type="button" class="btn btn-sm" onclick="zoomIn()" title="Zoom In">
                <i class="fas fa-search-plus"></i>
            </button>
            <button type="button" class="btn btn-sm" onclick="zoomOut()" title="Zoom Out">
                <i class="fas fa-search-minus"></i>
            </button>
            <button type="button" class="btn btn-sm" onclick="resetZoom()" title="Reset Zoom">
                <i class="fas fa-expand-arrows-alt"></i>
            </button>
            <button type="button" class="btn btn-sm" onclick="closeFullscreen()" title="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="zoom-info" id="zoomInfo">
            Zoom: 100%
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
    .nav-pills .nav-link {
        border-radius: 10px;
        transition: all 0.3s;
    }
    .nav-pills .nav-link:not(.active):hover {
        background: rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }
    .card {
        transition: all 0.3s;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    /* File Input Wrapper - Gallery Style */
    .file-input-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }
    .file-input-wrapper input[type=file] {
        position: absolute;
        left: -9999px;
    }
    .file-input-label {
        display: block;
        padding: 12px 20px;
        background: #000000;
        color: #ffffff;
        border-radius: 8px;
        cursor: pointer;
        text-align: center;
        transition: all 0.3s ease;
        border: none;
        width: 100%;
        font-weight: 500;
    }
    .file-input-label i {
        color: #ffffff !important;
    }
    .file-input-label:hover {
        background: #111111;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
    }
    
    /* Add/Edit Information modals: internal scroll, footer always visible */
    #addInfoModal .modal-content,
    #editInfoModal .modal-content {
        max-height: 90vh;
        display: flex;
        flex-direction: column;
    }

    #addInfoModal .modal-body,
    #editInfoModal .modal-body {
        flex: 1 1 auto;
        overflow-y: auto;
        min-height: 0;
    }

    #addInfoModal .modal-footer,
    #editInfoModal .modal-footer {
        position: sticky;
        bottom: 0;
        z-index: 5;
        background-color: #ffffff !important;
    }
    
    /* Multiple Images Preview - Gallery Style */
    .multiple-images-preview {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 10px;
        margin-top: 15px;
    }
    .image-preview-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        background: #f8f9fa;
        transition: all 0.3s ease;
    }
    .image-preview-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .image-preview-item img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        display: block;
    }
    .image-preview-item .image-actions {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
        padding: 8px 5px 5px;
        display: flex;
        justify-content: center;
        gap: 5px;
        opacity: 0;
        transition: opacity 0.3s;
    }
    .image-preview-item:hover .image-actions {
        opacity: 1;
    }
    .image-preview-btn, .image-remove-btn {
        background: rgba(255,255,255,0.9);
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
    }
    .image-preview-btn:hover {
        background: #007bff;
        color: white;
        transform: scale(1.1);
    }
    .image-remove-btn:hover {
        background: #dc3545;
        color: white;
        transform: scale(1.1);
    }
    
    /* Loading Animation - Gallery Style */
    .image-loading {
        width: 100%;
        height: 120px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        font-size: 12px;
        border: 2px dashed #dee2e6;
        border-radius: 8px;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    .spinner {
        width: 20px;
        height: 20px;
        border: 2px solid #6c757d;
        border-top: 2px solid transparent;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 8px;
    }
    
    /* Photo Remove Button - Gallery Style */
    .photo-remove {
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(220, 53, 69, 0.9);
        color: white;
        border: none;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 14px;
        z-index: 10;
        transition: all 0.3s ease;
        opacity: 0;
    }
    .image-preview-item:hover .photo-remove {
        opacity: 1;
    }
    .photo-remove:hover {
        background: #dc3545;
        transform: scale(1.1);
    }

    /* Fullscreen Modal - Gallery Style */
    .fullscreen-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.95);
        backdrop-filter: blur(5px);
    }
    
    .fullscreen-content {
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    
    .fullscreen-image {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
        transition: transform 0.3s ease;
        cursor: grab;
    }
    
    .fullscreen-image:active {
        cursor: grabbing;
    }
    
    .fullscreen-controls {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 1rem;
        padding: 1.5rem 2rem;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(10px);
        border-radius: 50px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        z-index: 10000;
    }
    
    .fullscreen-controls .btn {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(0, 188, 212, 0.2), rgba(0, 150, 199, 0.3));
        border: 2px solid rgba(0, 188, 212, 0.5);
        color: #00bcd4;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        padding: 0;
    }
    
    .fullscreen-controls .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #00bcd4, #0097a7);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .fullscreen-controls .btn:hover {
        border-color: #00bcd4;
        transform: translateY(-3px) scale(1.1);
        box-shadow: 0 10px 30px rgba(0, 188, 212, 0.5);
    }
    
    .fullscreen-controls .btn:hover::before {
        opacity: 1;
    }
    
    .fullscreen-controls .btn i {
        position: relative;
        z-index: 1;
        transition: color 0.3s ease;
    }
    
    .fullscreen-controls .btn:hover i {
        color: #fff;
    }
    
    .fullscreen-controls .btn:active {
        transform: translateY(-1px) scale(1.05);
    }
    
    .zoom-info {
        position: absolute;
        bottom: 110px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 10px 20px;
        border-radius: 20px;
        font-size: 14px;
        backdrop-filter: blur(10px);
    }

    /* Social Media Links with Hover Animation */
    .social-links a {
        display: inline-block;
        transition: all 0.3s ease;
    }
    
    .social-links a:hover {
        transform: translateY(-3px) scale(1.1);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }
    
    .social-links .btn-outline-danger:hover {
        background: linear-gradient(135deg, #e1306c, #fd1d1d);
        color: white;
        border-color: transparent;
    }
    
    .social-links .btn-outline-dark:hover {
        background: linear-gradient(135deg, #000000, #333333);
        color: white;
        border-color: transparent;
    }
    
    .social-links .btn-outline-info:hover {
        background: linear-gradient(135deg, #0088cc, #00aced);
        color: white;
        border-color: transparent;
    }

    /* Custom action buttons for information_admin */
    .btn-view-cyan {
        background-color: #00bcd4;
        border-color: #00bcd4;
        color: #ffffff !important;
    }
    .btn-view-cyan i { color: #ffffff !important; }
    .btn-view-cyan:hover {
        background-color: #00a0b7;
        border-color: #0097a7;
        color: #ffffff !important;
    }
    .btn-edit-aqua {
        background-color: #00d2b8;
        border-color: #00bca4;
        color: #ffffff !important;
    }
    .btn-edit-aqua i { color: #ffffff !important; }
    .btn-edit-aqua:hover {
        background-color: #00b49a;
        border-color: #009e86;
        color: #ffffff !important;
    }

    .btn-delete-red {
        background-color: #f44336;
        border-color: #f44336;
        color: #ffffff !important;
    }
    .btn-delete-red i { color: #ffffff !important; }
    .btn-delete-red:hover {
        background-color: #d32f2f;
        border-color: #c62828;
        color: #ffffff !important;
    }

    .btn-add-deepsky {
        background-color: #00bfff;
        border-color: #00bfff;
        color: #ffffff !important;
        box-shadow: 0 4px 10px rgba(0, 191, 255, 0.4);
    }
    .btn-add-deepsky i { color: #ffffff !important; }
    .btn-add-deepsky:hover {
        background-color: #00a5db;
        border-color: #0094c4;
        color: #ffffff !important;
        box-shadow: 0 6px 14px rgba(0, 191, 255, 0.6);
    }
    
    /* Location and Contact Details */
    .location-details, .contact-details {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 1.5rem;
        border-radius: 10px;
        border-left: 4px solid #00bcd4;
    }
    
    .location-details p, .contact-details p {
        margin-bottom: 0.5rem;
    }
    
    .location-details i, .contact-details i {
        width: 25px;
    }

    /* Force light theme for all admin information modals (override theme-bw) */
    #addInfoModal .modal-dialog .modal-content,
    #editInfoModal .modal-dialog .modal-content,
    #viewInfoModal .modal-dialog .modal-content {
        background-color: #ffffff !important;
        color: #212529 !important;
        border: 1px solid #dee2e6 !important;
    }

    #addInfoModal .modal-header,
    #addInfoModal .modal-body,
    #addInfoModal .modal-footer,
    #editInfoModal .modal-header,
    #editInfoModal .modal-body,
    #editInfoModal .modal-footer,
    #viewInfoModal .modal-header,
    #viewInfoModal .modal-body,
    #viewInfoModal .modal-footer {
        background-color: #ffffff !important;
        color: #212529 !important;
    }

    /* Remove dark fade overlay for modals on this page only */
    .modal-backdrop.show {
        background-color: transparent !important;
        opacity: 0 !important;
    }
</style>
@endsection

@section('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

// Pre-select category in add modal
function preSelectCategory(category) {
    document.querySelector('#addInfoForm select[name="category"]').value = category;
    
    // Trigger form field switching
    switchAddFormFields(category);
    
    // Reset images preview and label
    const addPreview = document.getElementById('addImagesPreview');
    const addLabel = document.getElementById('addImagesLabel');
    const addInput = document.getElementById('addImages');
    
    if (addPreview) addPreview.innerHTML = '';
    if (addInput) addInput.value = '';
    if (addLabel) {
        addLabel.innerHTML = '<i class="fas fa-cloud-upload-alt me-2"></i>Select Images';
        addLabel.style.background = '#000000';
    }
}

// Restore active tab and setup listeners on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 DOM loaded, initializing...');
    
    // Check for saved tab after CRUD operation
    const savedTab = sessionStorage.getItem('activeInfoTab');
    console.log('📂 Checking saved tab:', savedTab);
    
    if (savedTab) {
        console.log('🔄 Restoring tab to:', savedTab);
        
        // Use Bootstrap Tab API to properly activate tab (support button tabs and link tabs)
        const tabTrigger = document.querySelector(
            `.nav-pills .nav-link[data-bs-target="#${savedTab}"], .nav-pills .nav-link[href="#${savedTab}"]`
        );
        
        if (tabTrigger) {
            const bsTab = new bootstrap.Tab(tabTrigger);
            bsTab.show();
            console.log('✅ Tab restored successfully to:', savedTab);
            
            // Clear after successful restore
            sessionStorage.removeItem('activeInfoTab');
        } else {
            console.error('❌ Tab trigger not found for:', savedTab);
            console.log('Available tabs:', Array.from(document.querySelectorAll('.nav-pills .nav-link')).map(el => el.getAttribute('data-bs-target') || el.getAttribute('href')));
        }
    } else {
        console.log('ℹ️ No saved tab found, using default');
    }
    
    // Debug images
    document.querySelectorAll('.card-img-top').forEach((img, index) => {
        console.log(`🖼️ Image ${index + 1}:`, { src: img.src, complete: img.complete });
    });
    
    // Setup form listeners
    setupFormListeners();
});

// Helper: save currently active information tab to sessionStorage
function saveActiveInfoTab() {
    const activeTab = document.querySelector('.nav-pills .nav-link.active');
    console.log('🔍 Active tab element (save helper):', activeTab);
    
    if (!activeTab) {
        console.warn('⚠️ No active tab found before saving');
        return;
    }

    const target = activeTab.getAttribute('data-bs-target') || activeTab.getAttribute('href');
    console.log('🔍 Active tab target:', target);

    if (!target) {
        console.warn('⚠️ No target (data-bs-target/href) found on active tab');
        return;
    }

    const tabName = target.charAt(0) === '#' ? target.substring(1) : target;
    sessionStorage.setItem('activeInfoTab', tabName);
    console.log('💾 Saved active info tab:', tabName);
}

// Setup all form event listeners
function setupFormListeners() {
    console.log('Setting up form listeners...');
    
    // Add form
    const addForm = document.getElementById('addInfoForm');
    if (addForm) {
        console.log('Add form found, attaching listener');
        
        // Remove any existing listeners to avoid duplicates
        const newForm = addForm.cloneNode(true);
        addForm.parentNode.replaceChild(newForm, addForm);
        
        newForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Add form submitted!');
            
            // Disable hidden field groups to prevent null values
            const hiddenGroups = this.querySelectorAll('[style*="display: none"], [style*="display:none"]');
            hiddenGroups.forEach(group => {
                group.querySelectorAll('input, textarea, select').forEach(field => {
                    field.disabled = true;
                });
            });
            
            const formData = new FormData(this);
            
            // Re-enable fields
            hiddenGroups.forEach(group => {
                group.querySelectorAll('input, textarea, select').forEach(field => {
                    field.disabled = false;
                });
            });
            
            // Save active tab before submit
            saveActiveInfoTab();
            
            // Log FormData contents for debugging
            console.log('📤 Uploading data...');
            for (let [key, value] of formData.entries()) {
                if (value instanceof File) {
                    console.log(`${key}: ${value.name} (${(value.size / 1024 / 1024).toFixed(2)}MB)`);
                } else {
                    console.log(`${key}: ${value}`);
                }
            }
            
            try {
                const response = await fetch('/api/information', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    credentials: 'same-origin',
                    body: formData
                });
                
                const data = await response.json();
                console.log('Add response:', data);
                
                if (data.success) {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('addInfoModal'));
                    if (modal) modal.hide();
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to add'));
                }
            } catch (error) {
                console.error('Add error:', error);
                alert('Error: ' + error.message);
            }
        });
        
        console.log('Add form listener attached successfully');
    } else {
        console.error('Add form NOT found!');
    }

    // Edit form
    const editForm = document.getElementById('editInfoForm');
    if (editForm) {
        console.log('Edit form found, attaching listener');
        
        // Remove any existing listeners to avoid duplicates
        const newEditForm = editForm.cloneNode(true);
        editForm.parentNode.replaceChild(newEditForm, editForm);
        
        newEditForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Edit form submitted!');
            
            const id = document.getElementById('edit_info_id').value;
            
            // Disable hidden field groups to prevent null values
            const hiddenGroups = this.querySelectorAll('[style*="display: none"], [style*="display:none"]');
            hiddenGroups.forEach(group => {
                group.querySelectorAll('input, textarea, select').forEach(field => {
                    field.disabled = true;
                });
            });
            
            const formData = new FormData(this);
            formData.append('_method', 'PUT');
            
            // Re-enable fields
            hiddenGroups.forEach(group => {
                group.querySelectorAll('input, textarea, select').forEach(field => {
                    field.disabled = false;
                });
            });
            
            // Add images to delete
            if (editImagesToDelete.length > 0) {
                editImagesToDelete.forEach(imagePath => {
                    formData.append('delete_images[]', imagePath);
                });
                console.log('Images marked for deletion:', editImagesToDelete);
            }
            
            // Save active tab before submit
            saveActiveInfoTab();
            
            // Log FormData contents for debugging
            console.log('📤 Updating data...');
            for (let [key, value] of formData.entries()) {
                if (value instanceof File) {
                    console.log(`${key}: ${value.name} (${(value.size / 1024 / 1024).toFixed(2)}MB)`);
                } else {
                    console.log(`${key}: ${value}`);
                }
            }
            
            try {
                const response = await fetch(`/api/information/${id}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    credentials: 'same-origin',
                    body: formData
                });
                
                const data = await response.json();
                console.log('Update response:', data);
                
                if (data.success) {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editInfoModal'));
                    if (modal) modal.hide();
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to update'));
                }
            } catch (error) {
                console.error('Update error:', error);
                alert('Error: ' + error.message);
            }
        });
        
        console.log('Edit form listener attached successfully');
    } else {
        console.error('Edit form NOT found!');
    }
}

// View Information
async function viewInfo(id) {
    try {
        const response = await fetch(`/api/information/${id}`, {
            credentials: 'same-origin'
        });
        const data = await response.json();
        
        if (data.success) {
            const info = data.data;
            const viewContainer = document.getElementById('view_image_container');
            const viewContent = document.getElementById('view_content');
            
            // Set title
            document.getElementById('view_title').textContent = info.title || 'Information Details';
            
            // Display based on category
            if (info.category === 'location') {
                // Location view
                viewContainer.innerHTML = '';
                viewContent.innerHTML = `
                    <div class="location-details">
                        <h6 class="mb-3"><i class="fas fa-map-marker-alt text-danger me-2"></i>Location Information</h6>
                        <p class="mb-2"><strong><i class="fas fa-home me-2 text-primary"></i>Address:</strong><br>${info.address || 'N/A'}</p>
                        ${info.phone_number ? `<p class="mb-2"><strong><i class="fas fa-phone me-2 text-success"></i>Phone:</strong> ${info.phone_number}</p>` : ''}
                        ${info.email ? `<p class="mb-2"><strong><i class="fas fa-envelope me-2 text-info"></i>Email:</strong> ${info.email}</p>` : ''}
                        ${info.map_embed ? `<div class="mt-3"><h6>Map Location:</h6><div class="border rounded p-2">${info.map_embed}</div></div>` : ''}
                    </div>
                `;
            } else if (info.category === 'contact') {
                // Contact view
                viewContainer.innerHTML = '';
                viewContent.innerHTML = `
                    <div class="contact-details">
                        <h6 class="mb-3"><i class="fas fa-address-book text-info me-2"></i>Contact Information</h6>
                        <p class="mb-2"><strong><i class="fas fa-phone me-2 text-success"></i>Phone:</strong> ${info.phone_number || 'N/A'}</p>
                        <p class="mb-3"><strong><i class="fas fa-envelope me-2 text-info"></i>Email:</strong> ${info.email || 'N/A'}</p>
                        <div class="social-links">
                            <h6 class="mb-2">Social Media:</h6>
                            ${info.instagram ? `<a href="${info.instagram}" target="_blank" class="btn btn-sm btn-outline-danger me-2 mb-2"><i class="fab fa-instagram me-1"></i>Instagram</a>` : ''}
                            ${info.tiktok ? `<a href="${info.tiktok}" target="_blank" class="btn btn-sm btn-outline-dark me-2 mb-2"><i class="fab fa-tiktok me-1"></i>TikTok</a>` : ''}
                            ${info.youtube ? `<a href="${info.youtube}" target="_blank" class="btn btn-sm btn-outline-danger me-2 mb-2"><i class="fab fa-youtube me-1"></i>YouTube</a>` : ''}
                            ${info.telegram ? `<a href="${info.telegram}" target="_blank" class="btn btn-sm btn-outline-info me-2 mb-2"><i class="fab fa-telegram me-1"></i>Telegram</a>` : ''}
                            ${!info.instagram && !info.tiktok && !info.youtube && !info.telegram ? '<em class="text-muted">No social media links</em>' : ''}
                        </div>
                    </div>
                `;
            } else {
                // Default view (profile, majors, etc.)
                viewContent.innerHTML = info.content || '<em class="text-muted">No content</em>';
                
                // Show images (multiple or single)
                if (info.images_urls && info.images_urls.length > 0) {
                    viewContainer.innerHTML = '<div class="multiple-images-preview"></div>';
                    const previewGrid = viewContainer.querySelector('.multiple-images-preview');
                    
                    info.images_urls.forEach(imageUrl => {
                        const imgDiv = document.createElement('div');
                        imgDiv.className = 'image-preview-item';
                        imgDiv.innerHTML = `
                            <img src="${imageUrl}" alt="${info.title}">
                            <div class="image-actions">
                                <button type="button" class="image-preview-btn" onclick="openFullscreen('${imageUrl}')">
                                    <i class="fas fa-expand"></i>
                                </button>
                            </div>
                        `;
                        previewGrid.appendChild(imgDiv);
                    });
                } else if (info.image_url) {
                    viewContainer.innerHTML = `<img src="${info.image_url}" class="img-fluid rounded" alt="${info.title}">`;
                } else {
                    viewContainer.innerHTML = '<em class="text-muted">No images</em>';
                }
            }
            
            let metadata = `<strong>Information Category:</strong> ${info.category_display}<br>`;
            
            // Created by
            const creator = info.creator;
            if (creator) {
                metadata += `<strong>Created by:</strong> ${creator.username} (${creator.name})<br>`;
            }
            
            // Last updated by
            const updater = info.updater || info.creator;
            if (updater) {
                metadata += `<strong>Last updated by:</strong> ${updater.username} (${updater.name})<br>`;
            }
            
            // Last updated on with time
            const date = new Date(info.updated_at);
            const formattedDate = date.toLocaleString('en-US', { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            metadata += `<strong>Last updated on:</strong> ${formattedDate}`;
            document.getElementById('view_metadata').innerHTML = metadata;
            
            new bootstrap.Modal(document.getElementById('viewInfoModal')).show();
        }
    } catch (error) {
        console.error('View error:', error);
        alert('Error loading information: ' + error.message);
    }
}

// Edit Information - Load data
let editImagesToDelete = []; // Track images to delete

async function editInfo(id) {
    try {
        const response = await fetch(`/api/information/${id}`, {
            credentials: 'same-origin'
        });
        const data = await response.json();
        
        if (data.success) {
            const info = data.data;
            document.getElementById('edit_info_id').value = info.id;
            document.getElementById('edit_category').value = info.category;
            
            // Switch form fields based on category
            switchEditFormFields(info.category);
            
            // Reset delete tracking
            editImagesToDelete = [];
            
            // Populate fields based on category
            if (info.category === 'location') {
                // Populate location fields
                document.getElementById('edit_location_title').value = info.title || '';
                document.getElementById('edit_address').value = info.address || '';
                document.getElementById('edit_location_phone').value = info.phone_number || '';
                document.getElementById('edit_location_email').value = info.email || '';
                document.getElementById('edit_map_embed').value = info.map_embed || '';
                
                // Show map preview if exists
                if (info.map_embed) {
                    document.getElementById('editMapPreview').innerHTML = `<div class="border rounded p-2" style="max-height: 300px; overflow: hidden;">${info.map_embed}</div>`;
                }
            } else if (info.category === 'contact') {
                // Populate contact fields
                document.getElementById('edit_contact_title').value = info.title || '';
                document.getElementById('edit_contact_phone').value = info.phone_number || '';
                document.getElementById('edit_contact_email').value = info.email || '';
                document.getElementById('edit_instagram').value = info.instagram || '';
                document.getElementById('edit_tiktok').value = info.tiktok || '';
                document.getElementById('edit_youtube').value = info.youtube || '';
                document.getElementById('edit_telegram').value = info.telegram || '';
            } else {
                // Populate default fields
                document.getElementById('edit_title').value = info.title || '';
                document.getElementById('edit_content').value = info.content || '';
                
                // Show current images for default categories
                const currentPreview = document.getElementById('editCurrentImagesPreview');
                currentPreview.innerHTML = '';
                
                if (info.images_urls && info.images_urls.length > 0) {
                    info.images_urls.forEach((imageUrl, index) => {
                        const imgPath = info.images[index];
                        const imgDiv = document.createElement('div');
                        imgDiv.className = 'image-preview-item';
                        imgDiv.setAttribute('data-image-path', imgPath);
                        imgDiv.innerHTML = `
                            <img src="${imageUrl}" alt="Current image">
                            <div class="image-actions">
                                <button type="button" class="image-preview-btn" onclick="openFullscreen('${imageUrl}')">
                                    <i class="fas fa-expand"></i>
                                </button>
                                <button type="button" class="image-remove-btn" onclick="markImageForDeletion('${imgPath}', this)">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        `;
                        currentPreview.appendChild(imgDiv);
                    });
                } else if (info.image_url) {
                    const imgDiv = document.createElement('div');
                    imgDiv.className = 'image-preview-item';
                    imgDiv.innerHTML = `<img src="${info.image_url}" alt="Current image">`;
                    currentPreview.appendChild(imgDiv);
                } else {
                    currentPreview.innerHTML = '<em class="text-muted">No images</em>';
                }
                
                // Clear new images preview and reset label
                document.getElementById('editNewImagesPreview').innerHTML = '';
                document.getElementById('editImages').value = '';
                
                const editLabel = document.getElementById('editImagesLabel');
                if (editLabel) {
                    editLabel.innerHTML = '<i class="fas fa-cloud-upload-alt me-2"></i>Select Additional Images';
                    editLabel.style.background = '#000000';
                }
            }
            
            new bootstrap.Modal(document.getElementById('editInfoModal')).show();
        }
    } catch (error) {
        console.error('Edit load error:', error);
        alert('Error loading information: ' + error.message);
    }
}

// Delete Information
async function deleteInfo(id, title) {
    if (!confirm(`Are you sure you want to delete "${title}"?`)) return;
    
    console.log('Deleting info:', id);
    
    // Save active tab before delete
    saveActiveInfoTab();
    
    try {
        const response = await fetch(`/api/information/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            },
            credentials: 'same-origin'
        });
        
        const data = await response.json();
        console.log('Delete response:', data);
        
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Failed to delete information'));
        }
    } catch (error) {
        console.error('Delete error:', error);
        alert('Error: ' + error.message);
    }
}

// Fullscreen Image Modal Functions - Gallery Style
let currentZoom = 1;
let isDragging = false;
let startX, startY, translateX = 0, translateY = 0;

function openFullscreen(imageUrl) {
    const modal = document.getElementById('fullscreenModal');
    const img = document.getElementById('fullscreenImage');
    img.src = imageUrl;
    modal.style.display = 'block';
    
    // Reset zoom and position
    currentZoom = 1;
    translateX = 0;
    translateY = 0;
    updateZoom();
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

function closeFullscreen() {
    const modal = document.getElementById('fullscreenModal');
    modal.style.display = 'none';
    
    // Restore body scroll
    document.body.style.overflow = 'auto';
}

// Zoom functions
function zoomIn() {
    currentZoom = Math.min(currentZoom * 1.2, 5);
    updateZoom();
}

function zoomOut() {
    currentZoom = Math.max(currentZoom / 1.2, 0.1);
    updateZoom();
}

function resetZoom() {
    currentZoom = 1;
    translateX = 0;
    translateY = 0;
    updateZoom();
}

function updateZoom() {
    const img = document.getElementById('fullscreenImage');
    const zoomInfo = document.getElementById('zoomInfo');
    
    if (img && zoomInfo) {
        img.style.transform = `scale(${currentZoom}) translate(${translateX}px, ${translateY}px)`;
        zoomInfo.textContent = `Zoom: ${Math.round(currentZoom * 100)}%`;
    }
}

// Setup fullscreen modal events
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('fullscreenModal');
    const img = document.getElementById('fullscreenImage');
    
    if (modal && img) {
        // Close on background click
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeFullscreen();
            }
        });
        
        // Mouse wheel zoom
        img.addEventListener('wheel', function(e) {
            e.preventDefault();
            if (e.deltaY < 0) {
                zoomIn();
            } else {
                zoomOut();
            }
        });
        
        // Drag functionality
        img.addEventListener('mousedown', function(e) {
            isDragging = true;
            startX = e.clientX - translateX;
            startY = e.clientY - translateY;
            this.style.cursor = 'grabbing';
        });
        
        document.addEventListener('mousemove', function(e) {
            if (isDragging) {
                translateX = e.clientX - startX;
                translateY = e.clientY - startY;
                updateZoom();
            }
        });
        
        document.addEventListener('mouseup', function() {
            if (isDragging) {
                isDragging = false;
                img.style.cursor = 'grab';
            }
        });
        
        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeFullscreen();
            }
        });
    }
});

// Mark Image for Deletion (in edit modal)
function markImageForDeletion(imagePath, button) {
    console.log('Marking image for deletion:', imagePath);
    
    // Add to delete array
    if (!editImagesToDelete.includes(imagePath)) {
        editImagesToDelete.push(imagePath);
    }
    
    // Remove the preview item
    const previewItem = button.closest('.image-preview-item');
    if (previewItem) {
        previewItem.remove();
    }
    
    console.log('Images to delete:', editImagesToDelete);
}

// Dynamic Form Category Switching - Add Modal
document.addEventListener('DOMContentLoaded', function() {
    const addCategorySelect = document.getElementById('addCategory');
    if (addCategorySelect) {
        addCategorySelect.addEventListener('change', function() {
            switchAddFormFields(this.value);
        });
    }
    
    // Map preview for Add Location
    const addMapEmbed = document.getElementById('addMapEmbed');
    if (addMapEmbed) {
        addMapEmbed.addEventListener('input', function() {
            const preview = document.getElementById('addMapPreview');
            if (this.value.trim()) {
                preview.innerHTML = `<div class="border rounded p-2" style="max-height: 300px; overflow: hidden;">${this.value}</div>`;
            } else {
                preview.innerHTML = '';
            }
        });
    }
});

// Dynamic Form Category Switching - Edit Modal
document.addEventListener('DOMContentLoaded', function() {
    const editCategorySelect = document.getElementById('edit_category');
    if (editCategorySelect) {
        editCategorySelect.addEventListener('change', function() {
            switchEditFormFields(this.value);
        });
    }
    
    // Map preview for Edit Location
    const editMapEmbed = document.getElementById('edit_map_embed');
    if (editMapEmbed) {
        editMapEmbed.addEventListener('input', function() {
            const preview = document.getElementById('editMapPreview');
            if (this.value.trim()) {
                preview.innerHTML = `<div class="border rounded p-2" style="max-height: 300px; overflow: hidden;">${this.value}</div>`;
            } else {
                preview.innerHTML = '';
            }
        });
    }
});

// Switch Add Form Fields Based on Category
function switchAddFormFields(category) {
    // Hide all field groups
    document.getElementById('addDefaultFields').style.display = 'none';
    document.getElementById('addLocationFields').style.display = 'none';
    document.getElementById('addContactFields').style.display = 'none';
    
    // Show relevant fields
    if (category === 'location') {
        document.getElementById('addLocationFields').style.display = 'block';
    } else if (category === 'contact') {
        document.getElementById('addContactFields').style.display = 'block';
    } else if (category) {
        document.getElementById('addDefaultFields').style.display = 'block';
    }
}

// Switch Edit Form Fields Based on Category
function switchEditFormFields(category) {
    // Hide all field groups
    document.getElementById('editDefaultFields').style.display = 'none';
    document.getElementById('editLocationFields').style.display = 'none';
    document.getElementById('editContactFields').style.display = 'none';
    
    // Show relevant fields
    if (category === 'location') {
        document.getElementById('editLocationFields').style.display = 'block';
    } else if (category === 'contact') {
        document.getElementById('editContactFields').style.display = 'block';
    } else if (category) {
        document.getElementById('editDefaultFields').style.display = 'block';
    }
}

// Preview Images for Add Form
document.addEventListener('DOMContentLoaded', function() {
    const addImagesInput = document.getElementById('addImages');
    if (addImagesInput) {
        addImagesInput.addEventListener('change', function(e) {
            previewAddImages(e.target.files);
        });
    }
});

function previewAddImages(files) {
    const preview = document.getElementById('addImagesPreview');
    const label = document.getElementById('addImagesLabel');
    preview.innerHTML = '';
    
    if (files && files.length > 0) {
        // Update label - Gallery style
        const totalCount = files.length;
        if (totalCount === 1) {
            label.innerHTML = '<i class="fas fa-check me-2"></i>1 Image Selected';
            label.style.background = 'linear-gradient(135deg, #28a745 0%, #20c997 100%)';
        } else {
            label.innerHTML = `<i class="fas fa-check me-2"></i>${totalCount} Images Selected`;
            label.style.background = 'linear-gradient(135deg, #28a745 0%, #20c997 100%)';
        }
        
        Array.from(files).forEach((file, index) => {
            // Validate file size (30MB = 30 * 1024 * 1024 bytes)
            const maxSize = 30 * 1024 * 1024;
            if (file.size > maxSize) {
                alert(`File "${file.name}" is too large (${(file.size / 1024 / 1024).toFixed(2)}MB). Maximum size is 30MB.`);
                return;
            }
            
            const reader = new FileReader();
            
            reader.onloadstart = function() {
                // Show loading
                const loadingDiv = document.createElement('div');
                loadingDiv.className = 'image-preview-item';
                loadingDiv.id = `loading-${index}`;
                loadingDiv.innerHTML = `
                    <div class="image-loading">
                        <div class="spinner"></div>
                        <span>Loading...</span>
                    </div>
                `;
                preview.appendChild(loadingDiv);
            };
            
            reader.onload = function(e) {
                // Remove loading
                const loadingDiv = document.getElementById(`loading-${index}`);
                if (loadingDiv) loadingDiv.remove();
                
                // Show preview
                const imgDiv = document.createElement('div');
                imgDiv.className = 'image-preview-item';
                imgDiv.innerHTML = `
                    <img src="${e.target.result}" alt="Preview ${index + 1}">
                    <button type="button" class="photo-remove" onclick="removeAddImage(${index})" title="Remove Image">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="image-actions">
                        <button type="button" class="image-preview-btn" onclick="openFullscreen('${e.target.result}')">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                `;
                preview.appendChild(imgDiv);
            };
            
            reader.readAsDataURL(file);
        });
    } else {
        // Reset label
        label.innerHTML = '<i class="fas fa-cloud-upload-alt me-2"></i>Select Images';
        label.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
    }
}

function removeAddImage(index) {
    const input = document.getElementById('addImages');
    const dt = new DataTransfer();
    const files = input.files;
    
    for (let i = 0; i < files.length; i++) {
        if (i !== index) {
            dt.items.add(files[i]);
        }
    }
    
    input.files = dt.files;
    previewAddImages(input.files);
}

// Preview Images for Edit Form (new images)
document.addEventListener('DOMContentLoaded', function() {
    const editImagesInput = document.getElementById('editImages');
    if (editImagesInput) {
        editImagesInput.addEventListener('change', function(e) {
            previewEditNewImages(e.target.files);
        });
    }
});

function previewEditNewImages(files) {
    const preview = document.getElementById('editNewImagesPreview');
    const label = document.getElementById('editImagesLabel');
    preview.innerHTML = '';
    
    if (files && files.length > 0) {
        // Update label - Gallery style
        const totalCount = files.length;
        if (totalCount === 1) {
            label.innerHTML = '<i class="fas fa-check me-2"></i>1 Image to Add';
            label.style.background = 'linear-gradient(135deg, #28a745 0%, #20c997 100%)';
        } else {
            label.innerHTML = `<i class="fas fa-check me-2"></i>${totalCount} Images to Add`;
            label.style.background = 'linear-gradient(135deg, #28a745 0%, #20c997 100%)';
        }
        
        Array.from(files).forEach((file, index) => {
            // Validate file size (30MB)
            const maxSize = 30 * 1024 * 1024;
            if (file.size > maxSize) {
                alert(`File "${file.name}" is too large (${(file.size / 1024 / 1024).toFixed(2)}MB). Maximum size is 30MB.`);
                return;
            }
            
            const reader = new FileReader();
            
            reader.onloadstart = function() {
                // Show loading
                const loadingDiv = document.createElement('div');
                loadingDiv.className = 'image-preview-item';
                loadingDiv.id = `edit-loading-${index}`;
                loadingDiv.innerHTML = `
                    <div class="image-loading">
                        <div class="spinner"></div>
                        <span>Loading...</span>
                    </div>
                `;
                preview.appendChild(loadingDiv);
            };
            
            reader.onload = function(e) {
                // Remove loading
                const loadingDiv = document.getElementById(`edit-loading-${index}`);
                if (loadingDiv) loadingDiv.remove();
                
                // Show preview
                const imgDiv = document.createElement('div');
                imgDiv.className = 'image-preview-item';
                imgDiv.innerHTML = `
                    <img src="${e.target.result}" alt="New preview ${index + 1}">
                    <button type="button" class="photo-remove" onclick="removeEditImage(${index})" title="Remove Image">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="image-actions">
                        <button type="button" class="image-preview-btn" onclick="openFullscreen('${e.target.result}')">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                `;
                preview.appendChild(imgDiv);
            };
            
            reader.readAsDataURL(file);
        });
    } else {
        // Reset label
        label.innerHTML = '<i class="fas fa-cloud-upload-alt me-2"></i>Select Additional Images';
        label.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
    }
}

function removeEditImage(index) {
    const input = document.getElementById('editImages');
    const dt = new DataTransfer();
    const files = input.files;
    
    for (let i = 0; i < files.length; i++) {
        if (i !== index) {
            dt.items.add(files[i]);
        }
    }
    
    input.files = dt.files;
    previewEditNewImages(input.files);
}
</script>
@endsection
