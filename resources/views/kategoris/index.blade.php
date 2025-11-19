@extends('layouts.admin')

@section('title', 'Category List')

@section('page-title', 'Category List')

@section('content')
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">
                        <i class="fas fa-tags me-2"></i>
                        Category List
                    </h3>
                    <a href="{{ route('kategoris.create') }}" class="btn btn-add-deepsky">
                        <i class="fas fa-plus me-2"></i>
                        Add Category
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($kategoris->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Category Name</th>
                                    <th>Description</th>
                                    <th>Photo Count</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kategoris as $index => $kategori)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $kategori->nama }}</strong>
                                        </td>
                                        <td>
                                            @if($kategori->deskripsi)
                                                {{ Str::limit($kategori->deskripsi, 50) }}
                                            @else
                                                <span class="text-muted">No description</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ $kategori->fotos->count() }} photos
                                            </span>
                                        </td>
                                        <td>
                                            {{ $kategori->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td>
                                            <a href="{{ route('kategoris.show', $kategori->id) }}" 
                                               class="btn btn-sm btn-view-cyan btn-action" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('kategoris.edit', $kategori->id) }}" 
                                               class="btn btn-sm btn-edit-aqua btn-action" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('kategoris.destroy', $kategori->id) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this category?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-delete-red btn-action" 
                                                        title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No categories yet</h5>
                        <p class="text-muted">Start by adding your first category</p>
                        <a href="{{ route('kategoris.create') }}" class="btn btn-add-deepsky">
                            <i class="fas fa-plus me-2"></i>
                            Add First Category
                        </a>
                    </div>
                @endif
            </div>
        </div>

@endsection