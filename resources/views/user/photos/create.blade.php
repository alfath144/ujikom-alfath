@extends('layouts.user')

@section('title', 'Tambah Foto')
@section('page-title', 'Tambah Foto')

@section('styles')
<style>
    .photo-preview-container { margin-top: 15px; text-align: center; }
    .photo-preview { max-width: 100%; max-height: 300px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border: 2px solid #e9ecef; transition: all 0.3s ease; }
    .photo-preview:hover { transform: scale(1.02); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
    .preview-info { margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 8px; font-size: 0.9rem; color: #6c757d; }
    .file-input-wrapper { position: relative; display: block; width: 100%; }
    .file-input-wrapper input[type=file] { position: absolute; left: -9999px; }
    .file-input-label { display: block; padding: 12px 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 8px; cursor: pointer; text-align: center; transition: all 0.3s ease; border: none; width: 100%; margin-bottom: 8px; }
    .file-input-label:hover { background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%); transform: translateY(-2px); }
    .file-name { margin-top: 8px; font-size: 0.9rem; color: #495057; font-weight: 500; }
    .form-text { color: #6c757d; }
    .alert-warning { margin-bottom: 1rem; }
    .card-header h4 { margin-bottom: 0; }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">📸 Tambah Foto Baru</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="fas fa-clock me-2"></i>
                    Your upload will be reviewed by an admin before it becomes public.
                </div>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('user.photos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label">📝 Judul Foto</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">📄 Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="kategori_id" class="form-label">🏷️ Kategori</label>
                        <select class="form-control" id="kategori_id" name="kategori_id" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="photo" class="form-label">📁 Upload Foto</label>
                        <div class="file-input-wrapper">
                            <label for="photo" class="file-input-label">
                                <i class="fas fa-cloud-upload-alt me-2"></i>
                                Pilih Foto
                            </label>
                            <input type="file" class="form-control" id="photo" name="photo" accept="image/*" required>
                        </div>
                        <div class="file-name" id="fileName" style="display: none;"></div>
                        <div class="form-text">Format yang didukung: JPG, PNG. Maksimal 30MB.</div>

                        <div class="photo-preview-container" id="photoPreviewContainer" style="display: none;">
                            <img id="photoPreview" class="photo-preview" src="" alt="Preview">
                            <div class="preview-info" id="previewInfo"></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('user.photos.index') }}" class="btn btn-secondary">← Kembali</a>
                        <button type="submit" class="btn btn-primary">💾 Simpan Foto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('photo');
        const fileName = document.getElementById('fileName');
        const photoPreviewContainer = document.getElementById('photoPreviewContainer');
        const photoPreview = document.getElementById('photoPreview');
        const previewInfo = document.getElementById('previewInfo');
        const fileInputLabel = document.querySelector('.file-input-label');

        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                fileName.textContent = file.name;
                fileName.style.display = 'block';
                fileInputLabel.innerHTML = '<i class="fas fa-check me-2"></i>Foto Dipilih';
                fileInputLabel.style.background = 'linear-gradient(135deg, #28a745 0%, #20c997 100%)';
                if (!file.type.startsWith('image/')) { alert('Silakan pilih file gambar yang valid!'); resetFileInput(); return; }
                if (file.size > 30 * 1024 * 1024) { alert('Ukuran file terlalu besar! Maksimal 30MB.'); resetFileInput(); return; }
                const reader = new FileReader();
                reader.onload = function(e) {
                    photoPreview.src = e.target.result;
                    photoPreviewContainer.style.display = 'block';
                    const fileSizeKB = Math.round(file.size / 1024);
                    const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
                    const sizeText = fileSizeKB < 1024 ? `${fileSizeKB} KB` : `${fileSizeMB} MB`;
                    previewInfo.innerHTML = `\n                        <strong>📁 ${file.name}</strong><br>\n                        <small>📏 ${sizeText} • 🖼️ ${file.type}</small>\n                    `;
                };
                reader.readAsDataURL(file);
            } else {
                resetFileInput();
            }
        });

        function resetFileInput() {
            fileInput.value = '';
            fileName.style.display = 'none';
            photoPreviewContainer.style.display = 'none';
            fileInputLabel.innerHTML = '<i class="fas fa-cloud-upload-alt me-2"></i>Pilih Foto';
            fileInputLabel.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
        }

        const fileInputWrapper = document.querySelector('.file-input-wrapper');
        fileInputWrapper.addEventListener('dragover', function(e) { e.preventDefault(); fileInputWrapper.style.background = 'rgba(102, 126, 234, 0.1)'; fileInputWrapper.style.border = '2px dashed #667eea'; fileInputWrapper.style.padding = '6px'; fileInputWrapper.style.borderRadius = '8px'; });
        fileInputWrapper.addEventListener('dragleave', function(e) { e.preventDefault(); fileInputWrapper.style.background = ''; fileInputWrapper.style.border = ''; fileInputWrapper.style.padding = ''; fileInputWrapper.style.borderRadius = ''; });
        fileInputWrapper.addEventListener('drop', function(e) { e.preventDefault(); fileInputWrapper.style.background = ''; fileInputWrapper.style.border = ''; fileInputWrapper.style.padding = ''; fileInputWrapper.style.borderRadius = ''; const files = e.dataTransfer.files; if (files.length > 0) { fileInput.files = files; fileInput.dispatchEvent(new Event('change')); } });
    });
</script>
@endsection


