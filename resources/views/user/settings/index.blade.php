@extends('layouts.user')

@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Settings Menu</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('user.settings.profile') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-user me-2"></i>Profile Settings
                    </a>
                    <a href="{{ route('user.settings.bookmarks') }}" class="list-group-item list-group-item-action active">
                        <i class="fas fa-bookmark me-2"></i>My Bookmarks
                    </a>
                    <a href="#" class="list-group-item list-group-item-action disabled">
                        <i class="fas fa-images me-2"></i>Gallery Settings (coming soon)
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Welcome to Settings</h5>
                </div>
                <div class="card-body">
                    <p>Please select an option from the menu to manage your settings.</p>
                    <div class="d-grid gap-2 col-6 mx-auto mt-4">
                        <a href="{{ route('user.settings.profile') }}" class="btn btn-outline-primary">
                            <i class="fas fa-user me-2"></i>Profile Settings
                        </a>
                        <a href="{{ route('user.settings.bookmarks') }}" class="btn btn-outline-primary">
                            <i class="fas fa-bookmark me-2"></i>My Bookmarks
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection