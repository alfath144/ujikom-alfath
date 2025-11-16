<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komentar Saya - User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .comment-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        .comment-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .comment-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            border: none;
        }
        .comment-type-badge {
            font-size: 0.8rem;
            padding: 4px 8px;
        }
        .comment-content {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin: 10px 0;
            border-left: 4px solid #28a745;
        }
        .stats-card {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .add-comment-form {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
        }
        .pagination .page-link {
            color: #28a745;
        }
        .pagination .page-item.active .page-link {
            background-color: #28a745;
            border-color: #28a745;
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        .table th {
            background: #f8f9fa;
            border: none;
            font-weight: 600;
            color: #495057;
        }
        .table td {
            vertical-align: middle;
            border-color: #e9ecef;
        }
        .user-info {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .user-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            margin: 0 auto 15px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">
                    <i class="fas fa-comments me-2 text-success"></i>
                    Komentar Saya
                </h1>
                <p class="text-muted mb-0">Kelola komentar yang telah Anda buat</p>
            </div>
            <div>
                <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- User Info -->
        <div class="user-info text-center">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <h4 class="mb-1">{{ Auth::guard('web')->user()->nama ?? Auth::guard('petugas')->user()->nama ?? 'User' }}</h4>
            <p class="text-muted mb-0">{{ Auth::guard('web')->user()->email ?? Auth::guard('petugas')->user()->email ?? 'user@example.com' }}</p>
            <small class="text-muted">Member sejak {{ (Auth::guard('web')->user() ?? Auth::guard('petugas')->user())->created_at->format('d M Y') ?? 'N/A' }}</small>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-card text-center">
                    <i class="fas fa-comments fa-2x mb-2"></i>
                    <h3 class="mb-1">{{ $komentars->total() }}</h3>
                    <p class="mb-0">Total Komentar</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card text-center">
                    <i class="fas fa-image fa-2x mb-2"></i>
                    <h3 class="mb-1">{{ $komentars->where('foto_id', '!=', null)->count() }}</h3>
                    <p class="mb-0">Komentar Foto</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card text-center">
                    <i class="fas fa-folder fa-2x mb-2"></i>
                    <h3 class="mb-1">{{ $komentars->where('gallery_id', '!=', null)->count() }}</h3>
                    <p class="mb-0">Komentar Gallery</p>
                </div>
            </div>
        </div>

        <!-- Add Comment Form -->
        <div class="add-comment-form">
            <h5 class="mb-3">
                <i class="fas fa-plus-circle me-2 text-success"></i>
                Tambah Komentar Baru
            </h5>
            <form action="{{ route('komentar.store.gallery', 1) }}" method="POST" id="commentForm">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="type" class="form-label">Tipe Target</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="">Pilih Tipe</option>
                                <option value="foto">Foto</option>
                                <option value="gallery">Gallery</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="target_id" class="form-label">ID Target</label>
                            <input type="number" class="form-control" id="target_id" name="target_id" 
                                   placeholder="Masukkan ID" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="isi" class="form-label">Isi Komentar</label>
                            <textarea class="form-control" id="isi" name="isi" rows="1" 
                                      placeholder="Tulis komentar..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Tambah Komentar
                    </button>
                </div>
            </form>
        </div>

        <!-- Comments Table -->
        <div class="card comment-card">
            <div class="card-header comment-header">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>
                    Daftar Komentar Saya
                </h5>
            </div>
            <div class="card-body">
                @if($komentars->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Komentar</th>
                                    <th>Tipe</th>
                                    <th>Target</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($komentars as $komentar)
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary">#{{ $komentar->id }}</span>
                                        </td>
                                        <td>
                                            <div class="comment-content">
                                                <p class="mb-0">{{ Str::limit($komentar->isi, 100) }}</p>
                                            </div>
                                        </td>
                                        <td>
                                            @if($komentar->foto_id)
                                                <span class="badge bg-info comment-type-badge">
                                                    <i class="fas fa-image me-1"></i>Foto
                                                </span>
                                            @else
                                                <span class="badge bg-warning comment-type-badge">
                                                    <i class="fas fa-folder me-1"></i>Gallery
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($komentar->foto_id)
                                                <span class="badge bg-light text-dark">Foto #{{ $komentar->foto_id }}</span>
                                            @else
                                                <span class="badge bg-light text-dark">Gallery #{{ $komentar->gallery_id }}</span>
                                            @endif
                                        </td>
                                        <td>
                                                                                         <small class="text-muted">
                                                 {{ \Carbon\Carbon::parse($komentar->tanggal)->format('d/m/Y H:i') }}
                                             </small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-primary btn-sm" 
                                                        onclick="editComment({{ $komentar->id }}, '{{ addslashes($komentar->isi) }}')"
                                                        title="Edit Komentar">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('komentar.destroy', $komentar->id) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus komentar ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Komentar">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $komentars->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada komentar</h5>
                        <p class="text-muted">Anda belum membuat komentar apapun.</p>
                        <small class="text-muted">Mulai berikan komentar pada foto atau gallery!</small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Edit Comment Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit text-primary me-2"></i>
                        Edit Komentar
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_isi" class="form-label">Isi Komentar</label>
                            <textarea class="form-control" id="edit_isi" name="isi" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Function to edit comment
        function editComment(commentId, commentText) {
            document.getElementById('edit_isi').value = commentText;
            document.getElementById('editForm').action = `/komentar/${commentId}`;
            
            const editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        }

        // Update form action based on type selection
        document.getElementById('type').addEventListener('change', function() {
            const type = this.value;
            const form = document.getElementById('commentForm');
            
            if (type === 'foto') {
                form.action = "{{ route('komentar.store.photo', 1) }}".replace('1', document.getElementById('target_id').value);
            } else if (type === 'gallery') {
                form.action = "{{ route('komentar.store.gallery', 1) }}".replace('1', document.getElementById('target_id').value);
            }
        });

        // Update form action when target ID changes
        document.getElementById('target_id').addEventListener('input', function() {
            const type = document.getElementById('type').value;
            const form = document.getElementById('commentForm');
            
            if (type === 'foto') {
                form.action = "{{ route('komentar.store.photo', 1) }}".replace('1', this.value);
            } else if (type === 'gallery') {
                form.action = "{{ route('komentar.store.gallery', 1) }}".replace('1', this.value);
            }
        });

        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                    }, 300);
                }, 5000);
            });
        });

        // Form validation
        document.getElementById('commentForm').addEventListener('submit', function(e) {
            const type = document.getElementById('type').value;
            const targetId = document.getElementById('target_id').value;
            const isi = document.getElementById('isi').value;

            if (!type || !targetId || !isi.trim()) {
                e.preventDefault();
                alert('Semua field harus diisi!');
                return false;
            }

            if (isi.trim().length > 1000) {
                e.preventDefault();
                alert('Komentar terlalu panjang! Maksimal 1000 karakter.');
                return false;
            }
        });
    </script>
</body>
</html>
