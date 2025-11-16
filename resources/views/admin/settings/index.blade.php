@extends('layouts.admin')

@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Pengaturan</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="{{ route('admin.settings.profile') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-user me-2"></i>Profil
                        </a>
                        <a href="#" class="list-group-item list-group-item-action disabled">
                            <i class="fas fa-images me-2"></i>Gallery Settings (coming soon)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


