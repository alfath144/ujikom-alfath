@extends('layouts.user')

@section('title', 'Buat Gallery Baru')
@section('page-title', 'Buat Gallery Baru')

@section('styles')
<style>
    .file-input-wrapper { position: relative; display: block; width: 100%; }
    .file-input-wrapper input[type=file] { position: absolute; left: -9999px; }
    .file-input-label { display: block; padding: 12px 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 8px; cursor: pointer; text-align: center; transition: all 0.3s ease; border: none; width: 100%; margin-bottom: 8px; }
    .file-input-label:hover { background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%); transform: translateY(-2px); }
    .multiple-photos-preview { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 10px; margin-top: 15px; }
    .photo-item { position: relative; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    .photo-item img { width: 100%; height: 120px; object-fit: cover; }
    .photo-actions { position: absolute; top: 5px; right: 5px; display: flex; gap: 5px; z-index: 10; }
    .photo-preview-btn,.photo-remove { background: rgba(13,110,253,.9); color:#fff; border:none; border-radius:50%; width:30px; height:30px; font-size:12px; display:flex; align-items:center; justify-content:center; cursor: pointer; transition: all 0.3s ease; }
    .photo-remove { background: rgba(220,53,69,.9); }
    .photo-preview-btn:hover, .photo-remove:hover { transform: scale(1.1); }
    .file-name { margin-top: 8px; font-size: .9rem; color: #495057; font-weight: 500; }
    
    /* Fullscreen Modal Styles */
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
    
    /* Photo Selection Modal Styles */
    .photo-card {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        cursor: pointer;
        background: white;
        margin-bottom: 20px;
    }
    .photo-card:hover {
        border-color: #667eea;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .photo-card.selected {
        border-color: #28a745;
        background: #f8fff9;
    }
    .photo-card.unavailable {
        opacity: 0.6;
        cursor: not-allowed;
        border-color: #dee2e6;
    }
    .photo-card.unavailable:hover {
        transform: none;
        box-shadow: none;
        border-color: #dee2e6;
    }
    .photo-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    .photo-card-body {
        padding: 15px;
    }
    .photo-card-title {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 8px;
        color: #495057;
    }
    .photo-card-description {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 10px;
    }
    .photo-card-meta {
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 0.75rem;
        color: #6c757d;
    }
    .photo-card-meta i {
        width: 12px;
    }
    .photo-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #007bff;
        color: white;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 500;
    }
    .photo-badge.gallery {
        background: #6c757d;
    }
    .view-gallery-btn {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        text-decoration: none;
        display: inline-block;
        margin-top: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(40, 167, 69, 0.3);
    }
    .view-gallery-btn:hover {
        background: linear-gradient(135deg, #218838 0%, #1e7e34 100%);
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(40, 167, 69, 0.4);
    }
    
    .gallery-info {
        background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
        border: 1px solid #2196f3;
        border-radius: 8px;
        padding: 8px 12px;
        margin-top: 8px;
        font-size: 0.75rem;
        color: #1976d2;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .gallery-info i {
        color: #2196f3;
        font-size: 0.8rem;
    }
    
    /* Fixed Modal Footer Styles */
    .modal-footer.fixed-footer {
        position: fixed !important;
        bottom: 0 !important;
        right: 0 !important;
        left: 0 !important;
        background: white !important;
        border-top: 1px solid #dee2e6 !important;
        padding: 15px 20px !important;
        z-index: 1055 !important;
        box-shadow: 0 -2px 10px rgba(0,0,0,0.1) !important;
        margin: 0 !important;
    }
    
    /* Ensure modal body has enough padding for fixed footer */
    .modal-body.with-fixed-footer {
        padding-bottom: 80px !important;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .modal-footer.fixed-footer {
            padding: 10px 15px !important;
        }
        .modal-body.with-fixed-footer {
            padding-bottom: 70px !important;
        }
    }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header"><h3 class="mb-0"><i class="fas fa-plus me-2"></i>Buat Gallery Baru</h3></div>
            <div class="card-body">
                <div class="alert alert-warning"><i class="fas fa-clock me-2"></i>Your gallery will be reviewed by an admin before it becomes public.</div>

                @if($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                <form action="{{ route('user.galleries.store') }}" method="POST" enctype="multipart/form-data" id="galleryForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-tag me-2"></i>Nama Gallery <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="title" value="{{ old('title') }}" placeholder="Masukkan nama gallery" required>
                                <div class="form-text">Nama yang akan ditampilkan untuk gallery ini</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-folder me-2"></i>Kategori <span class="text-danger">*</span></label>
                                <select class="form-select" name="kategori_id" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-align-left me-2"></i>Deskripsi</label>
                                <textarea class="form-control" name="description" rows="4" placeholder="Masukkan deskripsi gallery (opsional)">{{ old('description') }}</textarea>
                                <div class="form-text">Deskripsi singkat tentang gallery ini</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-image me-2"></i>Cover Image <span class="text-muted">(Opsional)</span></label>
                                <div class="file-input-wrapper">
                                    <label for="cover_image" class="file-input-label" id="coverLabel"><i class="fas fa-cloud-upload-alt me-2"></i>Pilih Cover Image</label>
                                    <input type="file" id="cover_image" name="cover_image" accept="image/*">
                                </div>
                                <div class="file-name" id="coverFileName" style="display:none;"></div>
                                <div class="multiple-photos-preview" id="coverPreviewGrid"></div>
                                <div class="form-text">Gambar utama yang akan ditampilkan sebagai cover gallery (maksimal 30MB). Jika tidak dipilih, foto pertama yang dipilih akan menjadi cover.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-images me-2"></i>Upload Foto Baru <span class="text-muted">(Opsional)</span></label>
                                <div class="file-input-wrapper">
                                    <label for="fotos" class="file-input-label" id="fotosLabel"><i class="fas fa-cloud-upload-alt me-2"></i>Pilih Foto Baru</label>
                                    <input type="file" id="fotos" name="fotos[]" accept="image/*" multiple>
                                </div>
                                <div class="file-name" id="fotosFileName" style="display:none;"></div>
                                <div class="multiple-photos-preview" id="multiplePhotosPreview"></div>
                                <div class="form-text">Upload foto baru untuk ditambahkan ke gallery (maksimal 30MB per foto). Opsional jika Anda sudah memilih foto yang sudah ada di bawah.</div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header"><h5 class="mb-0"><i class="fas fa-images me-2"></i>Pilih Foto yang Sudah Ada</h5></div>
                        <div class="card-body">
                            <div class="file-input-wrapper mb-2">
                                <button type="button" class="file-input-label" id="selectPhotosBtn"><i class="fas fa-images me-2"></i>Pilih Foto dari Koleksi</button>
                            </div>
                            <div class="form-text"><strong>Pilih minimal satu foto</strong> - Anda bisa memilih foto yang sudah ada, upload foto baru, atau kombinasi keduanya.</div>
                            <div class="existing-photos-preview" id="existingPhotosPreview"></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-2">
                        <a href="{{ route('user.galleries.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Buat Gallery</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Photo Selection Modal -->
<div class="modal fade" id="photoSelectionModal" tabindex="-1" aria-labelledby="photoSelectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content" style="position: relative;">
            <div class="modal-header">
                <h5 class="modal-title" id="photoSelectionModalLabel">
                    <i class="fas fa-images me-2"></i>
                    Pilih Foto untuk Gallery
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body with-fixed-footer">
                <!-- Available Photos Section -->
                <div class="mb-4">
                    <h6 class="text-primary mb-3">
                        <i class="fas fa-check-circle me-2"></i>
                        Foto yang Tersedia
                    </h6>
                    <p class="text-muted mb-3">Pilih foto yang ingin ditambahkan ke gallery ini</p>
                    <div class="row" id="availablePhotosContainer">
                        <!-- Available photos will be loaded here -->
                    </div>
                </div>

                <!-- Unavailable Photos Section -->
                <div class="mb-4">
                    <h6 class="text-muted mb-3">
                        <i class="fas fa-lock me-2"></i>
                        Foto yang Sudah Berada di Gallery
                    </h6>
                    <p class="text-muted mb-3">Foto-foto ini sudah digunakan di gallery lain</p>
                    <div class="row" id="unavailablePhotosContainer">
                        <!-- Unavailable photos will be loaded here -->
                    </div>
                </div>
            </div>
            
            <!-- Fixed Action Buttons -->
            <div class="modal-footer fixed-footer">
                <div class="d-flex justify-content-end w-100">
                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>
                        Tutup
                    </button>
                    <button type="button" class="btn btn-primary" id="confirmPhotoSelection">
                        <i class="fas fa-check me-2"></i>
                        Konfirmasi Pilihan (<span id="selectedCount">0</span> foto)
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Fullscreen Modal -->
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

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
  const coverInput = document.getElementById('cover_image');
  const coverLabel = document.getElementById('coverLabel');
  const coverFileName = document.getElementById('coverFileName');
  coverInput.addEventListener('change', function(e){
    const file = e.target.files[0];
    if(!file){ resetCover(); return; }
    if(!file.type.startsWith('image/')){ alert('Silakan pilih file gambar yang valid!'); resetCover(); return; }
    if(file.size > 30*1024*1024){ alert('Ukuran file terlalu besar! Maksimal 30MB.'); resetCover(); return; }
    coverFileName.textContent = `1 file dipilih: ${file.name}`; coverFileName.style.display='block';
    coverLabel.innerHTML = '<i class="fas fa-check me-2"></i>Cover Dipilih'; coverLabel.style.background='linear-gradient(135deg, #28a745 0%, #20c997 100%)';
    const reader = new FileReader();
    reader.onload = function(ev){ 
      const previewGrid = document.getElementById('coverPreviewGrid');
      previewGrid.innerHTML = `
        <div class="photo-item">
          <img src="${ev.target.result}" alt="Cover Preview">
          <div class="photo-actions">
            <button type="button" class="photo-preview-btn" onclick="previewFullscreen('${ev.target.result}')" title="Preview Fullscreen">
              <i class="fas fa-expand"></i>
            </button>
            <button type="button" class="photo-remove" onclick="document.getElementById('coverPreviewGrid').innerHTML=''; resetCover();" title="Hapus Foto">
              <i class="fas fa-times"></i>
            </button>
          </div>
        </div>
      `;
    };
    reader.readAsDataURL(file);
  });
  function resetCover(){ coverInput.value=''; coverFileName.style.display='none'; coverLabel.innerHTML='<i class="fas fa-cloud-upload-alt me-2"></i>Pilih Cover Image'; coverLabel.style.background='linear-gradient(135deg, #667eea 0%, #764ba2 100%)'; }

  window.allSelectedPhotos = [];
  let photoCounter = 0;
  const fotosInput = document.getElementById('fotos');
  const fotosLabel = document.getElementById('fotosLabel');
  const fotosFileName = document.getElementById('fotosFileName');
  const multiplePhotosPreview = document.getElementById('multiplePhotosPreview');
  fotosInput.addEventListener('change', function(e){
    const files = Array.from(e.target.files);
    files.forEach(file=>{
      if(!file.type.startsWith('image/')) return;
      if(file.size>30*1024*1024){ alert(`File ${file.name} terlalu besar! Maksimal 30MB.`); return; }
      const photoData={id:photoCounter++, file, src:null, name:file.name};
      window.allSelectedPhotos.push(photoData);
      const item=document.createElement('div'); 
      item.className='photo-item'; 
      item.setAttribute('data-photo-id', photoData.id);
      
      // Create photo actions container
      const photoActions = document.createElement('div');
      photoActions.className = 'photo-actions';
      
      // Create fullscreen button
      const fullscreenBtn = document.createElement('button');
      fullscreenBtn.type = 'button';
      fullscreenBtn.className = 'photo-preview-btn';
      fullscreenBtn.title = 'Preview Fullscreen';
      fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i>';
      
      // Create remove button
      const remove = document.createElement('button'); 
      remove.type = 'button'; 
      remove.className = 'photo-remove'; 
      remove.innerHTML = '<i class="fas fa-times"></i>'; 
      remove.title = 'Hapus Foto';
      remove.onclick = function(){ removeMultiplePhoto(photoData.id); };
      
      // Add buttons to actions container
      photoActions.appendChild(fullscreenBtn);
      photoActions.appendChild(remove);
      
      item.appendChild(photoActions); 
      multiplePhotosPreview.appendChild(item);
      
      const reader = new FileReader(); 
      reader.onload = function(ev){ 
        const img = document.createElement('img');
        img.src = ev.target.result;
        img.alt = 'Photo preview';
        img.style.cssText = 'width: 100%; height: 120px; object-fit: cover; display: block;';
        
        // Update fullscreen button onclick with the actual image src
        fullscreenBtn.onclick = function() {
          previewFullscreen(ev.target.result);
        };
        
        item.insertBefore(img, photoActions); 
      }; 
      reader.readAsDataURL(file);
    });
    updateFotosDisplay(); fotosInput.value='';
  });
  function removeMultiplePhoto(id){ window.allSelectedPhotos = window.allSelectedPhotos.filter(p=>p.id!==id); const el=document.querySelector(`[data-photo-id="${id}"]`); if(el) el.remove(); updateFotosDisplay(); }
  function updateFotosDisplay(){ const n=window.allSelectedPhotos.length; if(n>0){ fotosFileName.textContent = `${n} file dipilih`; fotosFileName.style.display='block'; fotosLabel.innerHTML = `<i class=\"fas fa-check me-2\"></i>Tambah Foto Lain (${n} foto)`; fotosLabel.style.background='linear-gradient(135deg, #28a745 0%, #20c997 100%)'; } else { fotosFileName.style.display='none'; fotosLabel.innerHTML='<i class="fas fa-cloud-upload-alt me-2"></i>Pilih Foto Baru'; fotosLabel.style.background='linear-gradient(135deg, #667eea 0%, #764ba2 100%)'; } }

  // Photo selection modal
  const selectPhotosBtn = document.getElementById('selectPhotosBtn');
  const photoSelectionModal = new bootstrap.Modal(document.getElementById('photoSelectionModal'));
  const existingPhotosPreview = document.getElementById('existingPhotosPreview');
  const availablePhotosContainer = document.getElementById('availablePhotosContainer');
  const unavailablePhotosContainer = document.getElementById('unavailablePhotosContainer');
  const selectedCount = document.getElementById('selectedCount');
  const confirmPhotoSelection = document.getElementById('confirmPhotoSelection');
  
  let selectedPhotos = [];
  let allPhotos = [];

  // Open modal when button is clicked
  selectPhotosBtn.addEventListener('click', function() {
    // Show loading state
    availablePhotosContainer.innerHTML = `
      <div class="col-12">
        <div class="text-center">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2">Memuat foto...</p>
        </div>
      </div>
    `;
    unavailablePhotosContainer.innerHTML = '';
    
    photoSelectionModal.show();
    loadPhotos();
  });

  // Load photos from server
  async function loadPhotos() {
    try {
      const response = await fetch('{{ route('user.api.photos-for-gallery') }}');
      
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      
      const data = await response.json();
      
      // Check if the response contains an error
      if (data.error) {
        throw new Error(data.error);
      }
      
      allPhotos = data;
      
      // Separate available and unavailable photos
      const availablePhotos = data.filter(photo => !photo.gallery_id);
      const unavailablePhotos = data.filter(photo => photo.gallery_id);
      
      // Render available photos
      renderPhotos(availablePhotos, availablePhotosContainer, true);
      
      // Render unavailable photos
      renderPhotos(unavailablePhotos, unavailablePhotosContainer, false);
      
      // If no photos at all, show a helpful message
      if (data.length === 0) {
        availablePhotosContainer.innerHTML = `
          <div class="col-12">
            <div class="text-center text-muted">
              <i class="fas fa-images fa-3x mb-3"></i>
              <h5>Belum ada foto yang diupload</h5>
              <p>Anda belum mengupload foto apapun. Silakan upload foto terlebih dahulu di halaman "My Photos".</p>
              <a href="{{ route('user.photos.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Upload Foto Pertama
              </a>
            </div>
          </div>
        `;
      }
      
    } catch (error) {
      console.error('Error loading photos:', error);
      availablePhotosContainer.innerHTML = `
        <div class="col-12">
          <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Gagal memuat foto: ${error.message}. Silakan coba lagi.
          </div>
        </div>
      `;
    }
  }

  // Render photos in container
  function renderPhotos(photos, container, isAvailable) {
    if (photos.length === 0) {
      container.innerHTML = `
        <div class="col-12">
          <div class="text-center text-muted">
            <i class="fas fa-images fa-3x mb-3"></i>
            <p>Tidak ada foto ${isAvailable ? 'yang tersedia' : 'yang sudah digunakan'}.</p>
          </div>
        </div>
      `;
      return;
    }

    container.innerHTML = '';
    
    photos.forEach(photo => {
      const photoCard = createPhotoCard(photo, isAvailable);
      container.appendChild(photoCard);
    });
  }

  // Create photo card element
  function createPhotoCard(photo, isAvailable) {
    const col = document.createElement('div');
    col.className = 'col-md-4 col-lg-3';
    
    const card = document.createElement('div');
    card.className = `photo-card ${!isAvailable ? 'unavailable' : ''}`;
    card.setAttribute('data-photo-id', photo.id);
    
    if (isAvailable) {
      card.addEventListener('click', () => togglePhotoSelection(photo.id, card));
    }
    
    const imageUrl = photo.file_path ? `/storage/${photo.file_path}` : '/images/default-photo.jpg';
    
    card.innerHTML = `
      <div class="position-relative">
        <img src="${imageUrl}" alt="${photo.judul || 'Photo'}" class="img-fluid">
        ${!isAvailable ? '<div class="photo-badge gallery">Sudah di Gallery</div>' : ''}
        ${isAvailable ? `
          <div class="position-absolute top-0 end-0 m-2">
            <button type="button" class="btn btn-sm btn-light" onclick="event.stopPropagation(); previewFullscreen('${imageUrl}')" title="Preview Fullscreen">
              <i class="fas fa-expand"></i>
            </button>
          </div>
        ` : ''}
      </div>
      <div class="photo-card-body">
        <div class="photo-card-title">${photo.judul || 'Untitled Photo'}</div>
        <div class="photo-card-description">${photo.deskripsi || 'No description'}</div>
        <div class="photo-card-meta">
          <span><i class="fas fa-user"></i> ${photo.user?.nama || 'Unknown'}</span>
          <span><i class="fas fa-calendar"></i> ${new Date(photo.created_at).toLocaleDateString('id-ID')}</span>
        </div>
        ${!isAvailable && photo.gallery ? `
          <div class="gallery-info">
            <i class="fas fa-images"></i>
            Sudah digunakan di gallery: ${photo.gallery.nama || 'Unknown Gallery'}
          </div>
        ` : ''}
      </div>
    `;
    
    col.appendChild(card);
    return col;
  }

  // Toggle photo selection
  function togglePhotoSelection(photoId, cardElement) {
    const index = selectedPhotos.findIndex(p => p.id === photoId);
    
    if (index > -1) {
      // Remove from selection
      selectedPhotos.splice(index, 1);
      cardElement.classList.remove('selected');
    } else {
      // Add to selection
      const photo = allPhotos.find(p => p.id === photoId);
      selectedPhotos.push(photo);
      cardElement.classList.add('selected');
    }
    
    updateSelectedCount();
  }

  // Update selected count
  function updateSelectedCount() {
    selectedCount.textContent = selectedPhotos.length;
  }

  // Confirm photo selection
  confirmPhotoSelection.addEventListener('click', function() {
    if (selectedPhotos.length === 0) {
      alert('Pilih minimal satu foto!');
      return;
    }
    
    // Update preview
    updateSelectedPhotosPreview();
    
    // Close modal
    photoSelectionModal.hide();
  });

  // Update selected photos preview
  function updateSelectedPhotosPreview() {
    existingPhotosPreview.innerHTML = '';
    
    selectedPhotos.forEach(photo => {
      const chip = document.createElement('span');
      chip.className = 'selected-photo-item';
      chip.style.cssText = 'display:inline-block;margin:5px;padding:8px 12px;background:#e3f2fd;border:1px solid #2196f3;border-radius:20px;font-size:.9rem;color:#1976d2;cursor:pointer;';
      chip.innerHTML = `
        ${photo.judul || ('Foto ' + photo.id)}
        <span class="remove-selected" onclick="removeSelectedPhoto(${photo.id})">×</span>
      `;
      existingPhotosPreview.appendChild(chip);
    });
  }

  // Remove selected photo
  function removeSelectedPhoto(photoId) {
    selectedPhotos = selectedPhotos.filter(p => p.id !== photoId);
    updateSelectedPhotosPreview();
    
    // Update modal selection
    const card = document.querySelector(`[data-photo-id="${photoId}"]`);
    if (card) {
      card.classList.remove('selected');
    }
    updateSelectedCount();
  }

  document.getElementById('galleryForm').addEventListener('submit', function(){
    // Add selected photos to form data
    selectedPhotos.forEach(function(photo){ 
      const input = document.createElement('input'); 
      input.type = 'hidden'; 
      input.name = 'existing_photos[]'; 
      input.value = photo.id; 
      document.getElementById('galleryForm').appendChild(input); 
    });
  });
});

// Global functions for fullscreen modal
let currentZoom = 1;
let isDragging = false;
let startX, startY, translateX = 0, translateY = 0;

// Fullscreen preview function
function previewFullscreen(imageSrc) {
    const fullscreenImg = document.getElementById('fullscreenImage');
    const modal = document.getElementById('fullscreenModal');
    
    if (imageSrc) {
        fullscreenImg.src = imageSrc;
    } else {
        alert('Tidak ada gambar untuk ditampilkan!');
        return;
    }
    
    modal.style.display = 'block';
    resetZoom();
    document.body.style.overflow = 'hidden';
}

// Close fullscreen
function closeFullscreen() {
    document.getElementById('fullscreenModal').style.display = 'none';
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
    
    img.style.transform = `scale(${currentZoom}) translate(${translateX}px, ${translateY}px)`;
    zoomInfo.textContent = `Zoom: ${Math.round(currentZoom * 100)}%`;
}

// Mouse wheel zoom
document.addEventListener('DOMContentLoaded', function() {
    const fullscreenImg = document.getElementById('fullscreenImage');
    if (fullscreenImg) {
        fullscreenImg.addEventListener('wheel', function(e) {
            e.preventDefault();
            if (e.deltaY < 0) {
                zoomIn();
            } else {
                zoomOut();
            }
        });

        // Drag functionality
        fullscreenImg.addEventListener('mousedown', function(e) {
            isDragging = true;
            startX = e.clientX - translateX;
            startY = e.clientY - translateY;
            this.style.cursor = 'grabbing';
        });
    }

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
            const fullscreenImg = document.getElementById('fullscreenImage');
            if (fullscreenImg) {
                fullscreenImg.style.cursor = 'grab';
            }
        }
    });

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeFullscreen();
        }
    });

    // Close modal when clicking outside the image
    document.getElementById('fullscreenModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeFullscreen();
        }
  });
});
</script>
@endsection


