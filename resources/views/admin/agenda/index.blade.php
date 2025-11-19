@extends('layouts.admin')

@section('title', 'Manage Agenda')

@section('page-title', 'Manage Agenda')

@section('content')
<style>
    /* Extra safety - Remove any overlay */
    .page-transition, #pageTransition {
        display: none !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }
    body {
        overflow: auto !important;
        pointer-events: auto !important;
    }
    
    /* Agenda thumbnail styling */
    .agenda-thumbnail {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
        transition: transform 0.3s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .agenda-thumbnail:hover {
        transform: scale(1.1);
    }

    /* Force light theme for all modals on agenda admin page */
    .modal-content {
        background-color: #ffffff !important;
        color: #212529 !important;
    }

    .modal-header,
    .modal-body,
    .modal-footer {
        background-color: #ffffff !important;
        color: #212529 !important;
    }

    /* Remove dark fade overlay for modals on this page only */
    .modal-backdrop.show {
        background-color: transparent !important;
        opacity: 0 !important;
    }

    /* Custom action buttons for agenda_admin */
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
</style>

<script>
    // Extra safety cleanup
    document.body.classList.remove('loading');
    document.body.style.overflow = 'auto';
    document.body.style.pointerEvents = 'auto';
</script>

<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Agenda Management</h2>
        <button class="btn btn-add-deepsky" data-bs-toggle="modal" data-bs-target="#agendaModal" onclick="openCreateModal()">
            <i class="fas fa-plus me-2"></i>Add New Agenda
        </button>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">Filter by Category</label>
                    <select class="form-select" id="filterCategory">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Filter by Status</label>
                    <select class="form-select" id="filterStatus">
                        <option value="">All Status</option>
                        <option value="upcoming">Upcoming</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" class="form-control" id="searchInput" placeholder="Search agenda...">
                </div>
            </div>
        </div>
    </div>

    <!-- Agendas Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Photo</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Location</th>
                            <th>Updated By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="agendasTableBody">
                        @forelse($agendas as $agenda)
                            <tr data-category="{{ $agenda->category_id }}" data-status="{{ $agenda->status }}">
                                <td>{{ $agenda->title }}</td>
                                <td>
                                    @if($agenda->image)
                                        <img src="/serve_agenda_image.php?file={{ $agenda->image }}" alt="Thumbnail" class="agenda-thumbnail" title="{{ basename($agenda->image) }}" onerror="this.onerror=null; this.src='{{ asset('storage/' . $agenda->image) }}'">
                                    @else
                                        <span class="text-muted small">No image</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-info">{{ $agenda->category->name }}</span></td>
                                <td>
                                    @if($agenda->status === 'upcoming')
                                        <span class="badge bg-primary">Upcoming</span>
                                    @else
                                        <span class="badge bg-secondary">Completed</span>
                                    @endif
                                </td>
                                <td>{{ $agenda->date->format('d M Y') }}</td>
                                <td>
                                    {{ substr($agenda->time_start, 0, 5) }} - 
                                    @if($agenda->until_complete)
                                        <span class="badge bg-warning text-dark">Until Complete</span>
                                    @else
                                        {{ substr($agenda->time_end, 0, 5) }}
                                    @endif
                                </td>
                                <td>{{ $agenda->location }}</td>
                                <td>
                                    <small class="text-muted">
                                        {{ $agenda->last_updated_by }}
                                    </small>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-view-cyan" onclick="viewDetail({{ $agenda->id }})" title="View Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-edit-aqua" onclick="editAgenda({{ $agenda->id }})" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-delete-red" onclick="deleteAgenda({{ $agenda->id }})" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">No agendas found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Manage Categories Button -->
    <div class="mt-4">
        <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#categoriesModal">
            <i class="fas fa-tags me-2"></i>Manage Categories
        </button>
    </div>
</div>

<!-- Agenda Modal -->
<div class="modal fade" id="agendaModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="agendaModalLabel">Add New Agenda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="agendaForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="agendaId" name="agenda_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" id="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="description" id="description" rows="4" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-select" name="category_id" id="category_id" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" name="status" id="status" required>
                                <option value="upcoming">Upcoming</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="date" id="date" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Time Start <span class="text-danger">*</span></label>
                            <input type="time" class="form-control" name="time_start" id="time_start" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Time End</label>
                            <input type="time" class="form-control" name="time_end" id="time_end">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="until_complete" name="until_complete" value="1">
                                <label class="form-check-label" for="until_complete">
                                    Until Complete (No specific end time)
                                </label>
                            </div>
                            <small class="text-muted">Choose either specific time or "Until Complete"</small>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="location" id="location" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image (optional)</label>
                        <div id="currentImagePreview" style="display: none;" class="mb-2">
                            <p class="text-muted small mb-1">Current Image:</p>
                            <img id="currentImage" src="" alt="Current" style="max-height: 100px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        </div>
                        <input type="file" class="form-control" name="image" id="image" accept="image/*">
                        <small class="text-muted">Max 2MB. Leave empty to keep current image.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Agenda</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Agenda Detail</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailContent">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Categories Modal -->
<div class="modal fade" id="categoriesModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Manage Categories</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <button class="btn btn-sm btn-primary mb-3" onclick="openCategoryModal()">
                    <i class="fas fa-plus me-2"></i>Add Category
                </button>
                <div id="categoryFormContainer" class="card mb-3" style="display:none;">
                    <div class="card-body">
                        <form id="categoryForm">
                            @csrf
                            <input type="hidden" id="categoryId" name="category_id">
                            <div class="mb-3">
                                <label class="form-label">Category Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="categoryName" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" id="categoryDescription" name="description" rows="3"></textarea>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-secondary me-2" onclick="cancelCategoryForm()">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Category</button>
                            </div>
                        </form>
                    </div>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Agendas Count</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->description }}</td>
                                <td>{{ $category->agendas->count() }}</td>
                                <td>
                                    <button class="btn btn-sm btn-edit-aqua" onclick="editCategory({{ $category->id }})" title="Edit Category">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-delete-red" onclick="deleteCategory({{ $category->id }})" title="Delete Category">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// Filter functionality
document.getElementById('filterCategory').addEventListener('change', filterAgendas);
document.getElementById('filterStatus').addEventListener('change', filterAgendas);
document.getElementById('searchInput').addEventListener('input', filterAgendas);

function filterAgendas() {
    const category = document.getElementById('filterCategory').value;
    const status = document.getElementById('filterStatus').value;
    const search = document.getElementById('searchInput').value.toLowerCase();
    
    const rows = document.querySelectorAll('#agendasTableBody tr');
    rows.forEach(row => {
        const rowCategory = row.getAttribute('data-category');
        const rowStatus = row.getAttribute('data-status');
        const rowText = row.textContent.toLowerCase();
        
        const matchCategory = !category || rowCategory === category;
        const matchStatus = !status || rowStatus === status;
        const matchSearch = !search || rowText.includes(search);
        
        row.style.display = (matchCategory && matchStatus && matchSearch) ? '' : 'none';
    });
}

// Checkbox toggle logic
document.getElementById('until_complete').addEventListener('change', function() {
    const timeEndInput = document.getElementById('time_end');
    if (this.checked) {
        timeEndInput.value = '';
        timeEndInput.disabled = true;
        timeEndInput.removeAttribute('required');
    } else {
        timeEndInput.disabled = false;
    }
});

document.getElementById('time_end').addEventListener('input', function() {
    const untilCompleteCheckbox = document.getElementById('until_complete');
    if (this.value) {
        untilCompleteCheckbox.checked = false;
        untilCompleteCheckbox.disabled = true;
    } else {
        untilCompleteCheckbox.disabled = false;
    }
});

// Open create modal
function openCreateModal() {
    document.getElementById('agendaModalLabel').textContent = 'Add New Agenda';
    document.getElementById('agendaForm').reset();
    document.getElementById('agendaId').value = '';
    document.getElementById('time_end').disabled = false;
    document.getElementById('until_complete').disabled = false;
    document.getElementById('until_complete').checked = false;
    // Hide current image preview
    document.getElementById('currentImagePreview').style.display = 'none';
}

// View detail
function viewDetail(id) {
    fetch(`/api/agenda/${id}`, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
        .then(async res => {
            if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
            return res.json();
        })
        .then(data => {
            if (data.success) {
                const agenda = data.data;
                const timeEnd = agenda.until_complete ? '<span class="badge bg-warning">Until Complete</span>' : agenda.time_end.substring(0, 5);
                const imageHtml = agenda.image ? `<img src="/serve_agenda_image.php?file=${agenda.image}" class="img-fluid rounded mb-3" alt="${agenda.title}" onerror="this.onerror=null;this.src='/storage/${agenda.image}'">` : '';
                
                // Get creator name (from petugas or user)
                const creatorName = agenda.petugas_creator ? 
                    (agenda.petugas_creator.username || agenda.petugas_creator.name) : 
                    (agenda.creator ? agenda.creator.username : 'Unknown');
                
                // Get updater name (from petugas or user, fallback to creator)
                let updaterName = creatorName; // Default to creator
                if (agenda.petugas_updater) {
                    updaterName = agenda.petugas_updater.username || agenda.petugas_updater.name;
                } else if (agenda.updater) {
                    updaterName = agenda.updater.username;
                }
                
                // Format updated_at date
                const updatedDate = new Date(agenda.updated_at);
                const formattedUpdatedDate = updatedDate.toLocaleString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                });
                
                document.getElementById('detailContent').innerHTML = `
                    ${imageHtml}
                    <h4 class="mb-3">${agenda.title}</h4>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Category:</strong> <span class="badge bg-info">${agenda.category.name}</span></p>
                            <p><strong>Status:</strong> <span class="badge bg-${agenda.status === 'upcoming' ? 'primary' : 'secondary'}">${agenda.status}</span></p>
                            <p><strong>Date:</strong> ${new Date(agenda.date).toLocaleDateString('en-US', {year: 'numeric', month: 'long', day: 'numeric'})}</p>
                            <p><strong>Time:</strong> ${agenda.time_start.substring(0, 5)} - ${timeEnd}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Location:</strong> ${agenda.location}</p>
                            <p><strong>Created by:</strong> <span class="badge bg-success">${creatorName}</span></p>
                            <p><strong>Last updated by:</strong> <span class="badge bg-primary">${updaterName}</span></p>
                            <p><strong>Last updated on:</strong> <span class="text-muted">${formattedUpdatedDate}</span></p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>Description:</strong>
                        <p class="mt-2">${agenda.description}</p>
                    </div>
                `;
                
                new bootstrap.Modal(document.getElementById('detailModal')).show();
            }
        });
}

// Edit agenda
function editAgenda(id) {
    fetch(`/api/agenda/${id}`, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
        .then(async res => {
            if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
            return res.json();
        })
        .then(data => {
            if (data.success) {
                const agenda = data.data;
                document.getElementById('agendaModalLabel').textContent = 'Edit Agenda';
                document.getElementById('agendaId').value = agenda.id;
                document.getElementById('title').value = agenda.title;
                document.getElementById('description').value = agenda.description;
                document.getElementById('category_id').value = agenda.category_id;
                document.getElementById('status').value = agenda.status;
                document.getElementById('date').value = agenda.date.split('T')[0];
                
                // Show current image if exists
                if (agenda.image) {
                    document.getElementById('currentImagePreview').style.display = 'block';
                    const img = document.getElementById('currentImage');
                    img.src = '/serve_agenda_image.php?file=' + agenda.image;
                    img.onerror = function() { this.onerror=null; this.src='/storage/' + agenda.image; };
                } else {
                    document.getElementById('currentImagePreview').style.display = 'none';
                }
                document.getElementById('time_start').value = agenda.time_start.substring(0, 5);
                
                // Handle until_complete or time_end
                if (agenda.until_complete) {
                    document.getElementById('until_complete').checked = true;
                    document.getElementById('time_end').value = '';
                    document.getElementById('time_end').disabled = true;
                } else {
                    document.getElementById('until_complete').checked = false;
                    document.getElementById('time_end').value = agenda.time_end.substring(0, 5);
                    document.getElementById('time_end').disabled = false;
                }
                
                document.getElementById('location').value = agenda.location;
                
                new bootstrap.Modal(document.getElementById('agendaModal')).show();
            }
        });
}

// Delete agenda
function deleteAgenda(id) {
    if (!confirm('Are you sure you want to delete this agenda?')) return;
    
    fetch(`/api/agenda/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(async res => {
        if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
        return res.json();
    })
    .then(data => {
        if (data.success) {
            alert('Agenda deleted successfully!');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    });
}

const agendaCategoryApiBase = '/api/agenda-categories';

function openCategoryModal() {
    const container = document.getElementById('categoryFormContainer');
    const form = document.getElementById('categoryForm');
    if (!container || !form) return;
    form.reset();
    const idInput = document.getElementById('categoryId');
    if (idInput) {
        idInput.value = '';
    }
    container.style.display = 'block';
    const nameInput = document.getElementById('categoryName');
    if (nameInput) {
        nameInput.focus();
    }
}

function cancelCategoryForm() {
    const container = document.getElementById('categoryFormContainer');
    if (container) {
        container.style.display = 'none';
    }
}

function editCategory(id) {
    const container = document.getElementById('categoryFormContainer');
    const form = document.getElementById('categoryForm');
    if (!container || !form) return;

    fetch(`${agendaCategoryApiBase}/${id}`, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
            return res.json();
        })
        .then(data => {
            if (!data.success) {
                alert(data.message || 'Failed to load category.');
                return;
            }
            const category = data.data;
            const idInput = document.getElementById('categoryId');
            const nameInput = document.getElementById('categoryName');
            const descInput = document.getElementById('categoryDescription');
            if (idInput) idInput.value = category.id;
            if (nameInput) nameInput.value = category.name || '';
            if (descInput) descInput.value = category.description || '';
            container.style.display = 'block';
        })
        .catch(err => {
            console.error('Error loading category:', err);
            alert('Failed to load category. Please try again.');
        });
}

function deleteCategory(id) {
    if (!confirm('Are you sure you want to delete this category? Agendas that use it may be affected.')) {
        return;
    }

    fetch(`${agendaCategoryApiBase}/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
            return res.json();
        })
        .then(data => {
            if (data.success) {
                alert(data.message || 'Category deleted successfully.');
                location.reload();
            } else {
                alert(data.message || 'Failed to delete category.');
            }
        })
        .catch(err => {
            console.error('Error deleting category:', err);
            alert('Failed to delete category. Please try again.');
        });
}

const categoryFormElement = document.getElementById('categoryForm');
if (categoryFormElement) {
    categoryFormElement.addEventListener('submit', function(e) {
        e.preventDefault();

        const idInput = document.getElementById('categoryId');
        const nameInput = document.getElementById('categoryName');
        const descInput = document.getElementById('categoryDescription');

        const id = idInput ? idInput.value : '';
        const name = nameInput ? nameInput.value.trim() : '';
        const description = descInput ? descInput.value.trim() : '';

        if (!name) {
            alert('Category name is required.');
            return;
        }

        const payload = { name, description };
        const method = id ? 'PUT' : 'POST';
        const url = id ? `${agendaCategoryApiBase}/${id}` : agendaCategoryApiBase;

        fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
            .then(async res => {
                const contentType = res.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    const text = await res.text();
                    console.error('Non-JSON response:', text);
                    throw new Error('Server returned non-JSON response. Please check console for details.');
                }
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    alert(data.message || 'Category saved successfully.');
                    location.reload();
                } else {
                    let msg = data.message || 'Failed to save category.';
                    if (data.errors) {
                        msg += '\n\n';
                        for (let field in data.errors) {
                            msg += data.errors[field].join(', ') + '\n';
                        }
                    }
                    alert(msg);
                }
            })
            .catch(err => {
                console.error('Error saving category:', err);
                alert('Failed to save category. Please try again.');
            });
    });
}

// Submit form
document.getElementById('agendaForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const agendaId = document.getElementById('agendaId').value;
    
    // Handle checkbox - if checked, set to 1 and remove time_end
    if (document.getElementById('until_complete').checked) {
        formData.set('until_complete', '1');
        formData.delete('time_end');
    } else {
        formData.delete('until_complete');
        // Validate time_end if not until_complete
        if (!formData.get('time_end')) {
            alert('Please specify either Time End or check Until Complete');
            return;
        }
    }
    
    const url = agendaId ? `/api/agenda/${agendaId}` : '/api/agenda';
    
    // For PUT requests, we need to send as POST with _method
    if (agendaId) {
        formData.append('_method', 'PUT');
    }
    
    fetch(url, {
        method: 'POST', // Always POST, use _method for PUT
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(async res => {
        // Check if response is JSON
        const contentType = res.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            const text = await res.text();
            console.error('Non-JSON response:', text);
            throw new Error('Server returned non-JSON response. Please check console for details.');
        }
        return res.json();
    })
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            let errorMsg = 'Error: ' + (data.message || 'Something went wrong');
            if (data.errors) {
                errorMsg += '\n\n';
                for (let field in data.errors) {
                    errorMsg += data.errors[field].join(', ') + '\n';
                }
            }
            alert(errorMsg);
        }
    })
    .catch(err => {
        console.error('Fetch error:', err);
        alert('Error: ' + err.message + '\n\nCheck browser console for more details.');
    });
});
</script>
@endsection
