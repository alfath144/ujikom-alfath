@extends('layouts.admin')

@section('title', 'Manage Comments')

@section('page-title', 'Manage Comments')

@section('styles')
<style>
    /* FORCE WHITE BACKGROUND FOR ALL ELEMENTS - HIGHEST PRIORITY */
    .stats-card,
    .stats-card *,
    .comment-card,
    .comment-card *,
    .card,
    .card *,
    .table-responsive,
    .table-responsive *,
    .table,
    .table *,
    .card-body,
    .card-body *,
    .card-header,
    .card-header * {
        background: #ffffff !important;
        background-color: #ffffff !important;
    }
    
    /* Force white background for filter section */
    .comment-card .card-body,
    .comment-card .card-body *,
    form#filterForm,
    form#filterForm *,
    .row.mb-4,
    .row.mb-4 * {
        background: #ffffff !important;
        background-color: #ffffff !important;
    }
    
    /* Override any gradient backgrounds */
    .stats-card::before,
    .stats-card::after,
    .comment-header::before,
    .comment-header::after {
        display: none !important;
    }
    
    .comment-card {
        border: 2px solid #000000 !important;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        transition: all 0.3s ease;
        background: #ffffff !important;
        background-color: #ffffff !important;
    }
    .comment-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        border-color: #333333 !important;
    }
    .comment-header {
        background: #ffffff !important;
        color: #000000 !important;
        border-radius: 15px 15px 0 0 !important;
        border: none;
        border-bottom: 2px solid #000000 !important;
    }

    .comment-header h5,
    .comment-header i {
        color: #000000 !important;
    }
    .comment-type-badge {
        font-size: 0.8rem;
        padding: 4px 8px;
        color: #000000 !important;
        background: #f0f0f0 !important;
        border: 1px solid #000000 !important;
    }
    .comment-content {
        background: #ffffff !important;
        border-radius: 8px;
        padding: 15px;
        margin: 10px 0;
        border-left: 4px solid #000000 !important;
        border: 1px solid #e0e0e0 !important;
        color: #000000 !important;
    }
    .comment-meta {
        font-size: 0.9rem;
        color: #000000 !important;
    }
    .comment-actions {
        opacity: 1 !important;
        transition: opacity 0.3s ease;
    }
    .comment-card:hover .comment-actions {
        opacity: 1;
    }
    .stats-card {
        background: #ffffff !important;
        background-color: #ffffff !important;
        background-image: none !important;
        color: #000000 !important;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 30px;
        border: 2px solid #000000 !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15) !important;
    }

    /* Force white background for stats card children */
    .stats-card > *,
    .stats-card h3,
    .stats-card p,
    .stats-card i,
    .stats-card .fa,
    .stats-card .fas,
    .stats-card .far {
        background: transparent !important;
        background-color: transparent !important;
        color: #000000 !important;
    }
    
    /* Icon container in stats card */
    .stats-card i.fa-2x,
    .stats-card .fa-2x {
        background: transparent !important;
        background-color: transparent !important;
        color: #000000 !important;
    }
    .add-comment-form {
        background: #ffffff !important;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 30px;
        border: 2px solid #000000 !important;
    }
    .form-control:focus {
        border-color: #000000 !important;
        box-shadow: 0 0 0 0.2rem rgba(0, 0, 0, 0.25) !important;
    }
    .form-control, .form-select {
        background: #ffffff !important;
        color: #000000 !important;
        border: 1px solid #000000 !important;
    }
    .form-label {
        color: #000000 !important;
        font-weight: 600 !important;
    }
    .pagination .page-link {
        color: #000000 !important;
        background: #ffffff !important;
        border: 1px solid #000000 !important;
    }
    .pagination .page-item.active .page-link {
        background-color: #000000 !important;
        border-color: #000000 !important;
        color: #ffffff !important;
    }
    .btn-filter-content {
        width: 100%;
        text-align: center;
        background: #ffffff !important;
        color: #000000 !important;
        border: 2px solid #000000 !important;
    }
    .btn-filter-content:hover {
        background: #000000 !important;
        color: #ffffff !important;
    }
    .content-card {
        transition: all 0.3s ease;
        border: 2px solid #000000 !important;
        background: #ffffff !important;
    }
    .content-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        border-color: #333333 !important;
    }
    .content-card.selected {
        border-color: #00BCD4 !important;
        border-width: 3px !important;
        background-color: rgba(0, 188, 212, 0.15) !important;
        box-shadow: 0 0 15px rgba(0, 188, 212, 0.4) !important;
        position: relative;
    }
    
    .content-card.selected::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 188, 212, 0.1);
        border-radius: inherit;
        z-index: 0;
        pointer-events: none;
    }
    
    .content-card.selected .card-title {
        color: #000000 !important;
        font-weight: bold;
        position: relative;
        z-index: 1;
    }
    
    .content-card.selected .card-body,
    .content-card.selected * {
        position: relative;
        z-index: 1;
    }
    
    /* Hierarchical Comments Styling */
    .comment-reply-indicator {
        background: #ffffff !important;
        border-left: 3px solid #000000 !important;
        padding: 8px 12px;
        border-radius: 5px;
        margin-bottom: 8px;
        border: 1px solid #000000 !important;
        color: #000000 !important;
    }
    
    .comment-replies-count {
        background: #ffffff !important;
        border-left: 3px solid #000000 !important;
        padding: 6px 10px;
        border-radius: 5px;
        margin-top: 8px;
        border: 1px solid #000000 !important;
        color: #000000 !important;
    }
    
    .btn-hierarchical {
        transition: all 0.3s ease;
        background: #ffffff !important;
        color: #000000 !important;
        border: 1px solid #000000 !important;
    }
    
    .btn-hierarchical:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        background: #000000 !important;
        color: #ffffff !important;
    }
    
    .hierarchical-badge {
        font-size: 0.7rem;
        padding: 2px 6px;
        background: #000000 !important;
        color: #ffffff !important;
    }
    
    /* Table styling - white background, black text */
    .table,
    .table-responsive {
        background: #ffffff !important;
        background-color: #ffffff !important;
        background-image: none !important;
        color: #000000 !important;
    }
    
    .table thead,
    .table thead th,
    .table thead tr {
        background: #ffffff !important;
        background-color: #ffffff !important;
        background-image: none !important;
        color: #000000 !important;
        border-bottom: 2px solid #000000 !important;
        font-weight: 700 !important;
    }
    
    .table tbody,
    .table tbody tr,
    .table tbody td {
        background: #ffffff !important;
        background-color: #ffffff !important;
        background-image: none !important;
        color: #000000 !important;
        border-bottom: 1px solid #e0e0e0 !important;
    }
    
    .table tbody tr:hover {
        background: #f5f5f5 !important;
        background-color: #f5f5f5 !important;
    }
    
    .table tbody tr:hover td {
        background: #f5f5f5 !important;
        background-color: #f5f5f5 !important;
        color: #000000 !important;
    }
    
    /* Badge styling */
    .badge {
        background: #000000 !important;
        color: #ffffff !important;
        border: 1px solid #000000 !important;
    }
    
    .badge.bg-secondary {
        background: #333333 !important;
        color: #ffffff !important;
    }
    
    .badge.bg-info {
        background: #000000 !important;
        color: #ffffff !important;
        border: 1px solid #000000 !important;
    }
    
    .badge.bg-warning {
        background: #000000 !important;
        color: #ffffff !important;
        border: 1px solid #000000 !important;
    }
    
    .badge.bg-success {
        background: #000000 !important;
        color: #ffffff !important;
        border: 1px solid #000000 !important;
    }
    
    .badge.bg-danger {
        background: #000000 !important;
        color: #ffffff !important;
        border: 1px solid #000000 !important;
    }
    
    .badge.bg-light {
        background: #ffffff !important;
        color: #000000 !important;
        border: 1px solid #000000 !important;
    }
    
    /* Button styling */
    .btn-primary {
        background: #000000 !important;
        color: #ffffff !important;
        border: 2px solid #000000 !important;
    }
    
    .btn-primary:hover {
        background: #333333 !important;
        color: #ffffff !important;
        border-color: #333333 !important;
    }
    
    .btn-secondary {
        background: #ffffff !important;
        color: #000000 !important;
        border: 2px solid #000000 !important;
    }
    
    .btn-secondary:hover {
        background: #000000 !important;
        color: #ffffff !important;
        border-color: #000000 !important;
    }
    
    .btn-outline-info, .btn-outline-primary, .btn-outline-secondary, .btn-outline-danger, .btn-outline-warning {
        background: #ffffff !important;
        color: #000000 !important;
        border: 1px solid #000000 !important;
    }
    
    .btn-outline-info:hover, .btn-outline-primary:hover, .btn-outline-secondary:hover, .btn-outline-danger:hover, .btn-outline-warning:hover {
        background: #000000 !important;
        color: #ffffff !important;
        border-color: #000000 !important;
    }
    
    /* Icon colors di area konten admin ini saja - jangan ganggu sidebar */
    .main-content i.fas,
    .main-content i.far,
    .main-content i.fab,
    .main-content .fa,
    .main-content .fas,
    .main-content .far,
    .main-content .fab,
    .main-content i[class*="fa-"] {
        color: #000000 !important;
        background: transparent !important;
        background-color: transparent !important;
    }
    
    /* Icon containers */
    .avatar-sm,
    .avatar-sm.bg-primary {
        background: #000000 !important;
        background-color: #000000 !important;
        color: #ffffff !important;
    }
    
    /* Text colors */
    .text-muted {
        color: #000000 !important;
        opacity: 0.7;
    }
    
    .text-primary {
        color: #000000 !important;
    }
    
    .text-purple {
        color: #000000 !important;
    }
    
    /* Avatar styling */
    .avatar-sm {
        background: #000000 !important;
        color: #ffffff !important;
    }
    
    /* Small text */
    small {
        color: #000000 !important;
    }
    
    strong {
        color: #000000 !important;
    }
    
    /* ULTRA FORCE WHITE BACKGROUND - OVERRIDE EVERYTHING */
    body .main-content .p-4 .row .col-md-3 .stats-card,
    body .main-content .p-4 .row .col-md-3 .stats-card *,
    body .main-content .p-4 .card.comment-card,
    body .main-content .p-4 .card.comment-card *,
    body .main-content .p-4 .card.comment-card .card-body,
    body .main-content .p-4 .card.comment-card .card-body *,
    body .main-content .p-4 .card.comment-card .card-header,
    body .main-content .p-4 .card.comment-card .card-header *,
    body .main-content .p-4 form#filterForm,
    body .main-content .p-4 form#filterForm *,
    body .main-content .p-4 .table-responsive,
    body .main-content .p-4 .table-responsive *,
    body .main-content .p-4 .table,
    body .main-content .p-4 .table *,
    body .main-content .p-4 .table thead,
    body .main-content .p-4 .table thead *,
    body .main-content .p-4 .table tbody,
    body .main-content .p-4 .table tbody *,
    body .main-content .p-4 .table tbody tr,
    body .main-content .p-4 .table tbody tr *,
    body .main-content .p-4 .table tbody td,
    body .main-content .p-4 .table tbody td * {
        background: #ffffff !important;
        background-color: #ffffff !important;
        background-image: none !important;
    }
    
    /* Force remove any gradient or dark backgrounds */
    .stats-card[style*="background"],
    .comment-card[style*="background"],
    .card[style*="background"] {
        background: #ffffff !important;
        background-color: #ffffff !important;
        background-image: none !important;
    }
    
    /* Ensure form elements are white */
    .form-control,
    .form-select,
    .form-label,
    input[type="text"],
    input[type="date"],
    select {
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #000000 !important;
    }
    
    /* Remove any backdrop filters that might darken */
    .stats-card,
    .comment-card,
    .card,
    .table-responsive {
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }
    
    /* Force white background on all table cells */
    .table tbody tr td,
    .table tbody tr td * {
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #000000 !important;
    }
    
    .table tbody tr:hover td {
        background: #f5f5f5 !important;
        background-color: #f5f5f5 !important;
        color: #000000 !important;
    }
    
    /* Force black text in all table cells */
    .table tbody tr td,
    .table tbody tr td p,
    .table tbody tr td strong,
    .table tbody tr td small,
    .table tbody tr td span:not(.badge),
    .table tbody tr td div {
        color: #000000 !important;
    }
    
    /* Badge in Type column - black text */
    .comment-type-badge,
    .comment-type-badge * {
        color: #000000 !important;
    }
    
    /* Badge in Status column - black text */
    .table tbody tr td .badge.bg-danger,
    .table tbody tr td .badge.bg-success,
    .table tbody tr td .badge.bg-danger *,
    .table tbody tr td .badge.bg-success * {
        color: #000000 !important;
    }
    
    /* Delete button - red background, white icon */
    .btn-outline-danger[onclick*="deleteComment"],
    .btn-outline-danger[onclick*="deleteComment"] * {
        background: #dc3545 !important;
        color: #ffffff !important;
        border-color: #dc3545 !important;
    }
    
    .btn-outline-danger[onclick*="deleteComment"] i {
        color: #ffffff !important;
    }
    
    /* View Replies button - cyan background, white icon */
    .btn-hierarchical[onclick*="viewReplies"],
    .btn-hierarchical[onclick*="viewReplies"] * {
        background: #00bcd4 !important;
        color: #ffffff !important;
        border-color: #00bcd4 !important;
    }
    
    .btn-hierarchical[onclick*="viewReplies"] i {
        color: #ffffff !important;
    }
    
    .btn-hierarchical[onclick*="viewReplies"] .badge {
        background: #ffffff !important;
        color: #00bcd4 !important;
        border: 1px solid #00bcd4 !important;
    }
    
    /* Replies Modal Styling - White background, black text, no backdrop */
    #repliesModal .modal-content {
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #000000 !important;
        border: 2px solid #000000 !important;
    }
    
    #repliesModal .modal-header {
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #000000 !important;
        border-bottom: 2px solid #000000 !important;
    }
    
    #repliesModal .modal-title,
    #repliesModal .modal-title *,
    #repliesModal .modal-title i {
        color: #000000 !important;
    }
    
    #repliesModal .modal-body {
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #000000 !important;
    }
    
    #repliesModal .modal-body *,
    #repliesModal .modal-body p,
    #repliesModal .modal-body strong,
    #repliesModal .modal-body small,
    #repliesModal .modal-body span,
    #repliesModal .modal-body div {
        color: #000000 !important;
    }
    
    #repliesModal .list-group-item {
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #000000 !important;
        border: 1px solid #000000 !important;
    }
    
    #repliesModal .list-group-item *,
    #repliesModal .list-group-item strong,
    #repliesModal .list-group-item small {
        color: #000000 !important;
    }
    
    #repliesModal .badge {
        background: #000000 !important;
        color: #ffffff !important;
        border: 1px solid #000000 !important;
    }
    
    #repliesModal .badge.bg-light {
        background: #ffffff !important;
        color: #000000 !important;
        border: 1px solid #000000 !important;
    }
    
    /* Remove backdrop for replies modal - ULTRA FORCE */
    .modal-backdrop,
    .modal-backdrop.show,
    .modal-backdrop.fade,
    .modal-backdrop.fade.show,
    #repliesModal + .modal-backdrop,
    body .modal-backdrop {
        display: none !important;
        opacity: 0 !important;
        visibility: hidden !important;
        background: transparent !important;
        background-color: transparent !important;
        pointer-events: none !important;
    }
    
    /* Ensure no backdrop is created for replies modal */
    body:has(#repliesModal.show) .modal-backdrop,
    body:has(#repliesModal) .modal-backdrop {
        display: none !important;
        opacity: 0 !important;
        visibility: hidden !important;
        background: transparent !important;
        background-color: transparent !important;
    }
    
    /* Prevent backdrop creation */
    #repliesModal[data-bs-backdrop="false"] ~ .modal-backdrop {
        display: none !important;
    }
    
    /* Parent Modal Styling - White background, black text, no backdrop */
    #parentModal .modal-content {
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #000000 !important;
        border: 2px solid #000000 !important;
    }
    
    #parentModal .modal-header {
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #000000 !important;
        border-bottom: 2px solid #000000 !important;
    }
    
    #parentModal .modal-title,
    #parentModal .modal-title *,
    #parentModal .modal-title i {
        color: #000000 !important;
    }
    
    #parentModal .modal-body {
        background: #ffffff !important;
        background-color: #ffffff !important;
        color: #000000 !important;
    }
    
    #parentModal .modal-body *,
    #parentModal .modal-body p,
    #parentModal .modal-body strong,
    #parentModal .modal-body small,
    #parentModal .modal-body span,
    #parentModal .modal-body div,
    #parentModal .card,
    #parentModal .card *,
    #parentModal .card-header,
    #parentModal .card-header *,
    #parentModal .card-body,
    #parentModal .card-body * {
        color: #000000 !important;
    }
    
    #parentModal .card {
        background: #ffffff !important;
        border: 1px solid #000000 !important;
    }
    
    #parentModal .card-header {
        background: #ffffff !important;
        border-bottom: 2px solid #000000 !important;
    }
    
    #parentModal .card-body {
        background: #ffffff !important;
    }
    
    #parentModal .comment-content {
        background: #ffffff !important;
        border: 1px solid #e0e0e0 !important;
    }
    
    #parentModal .badge {
        background: #000000 !important;
        color: #ffffff !important;
        border: 1px solid #000000 !important;
    }
    
    #parentModal .badge.bg-light {
        background: #000000 !important;
        color: #ffffff !important;
        border: 1px solid #000000 !important;
    }
    
    /* Remove backdrop for parent modal - ULTRA FORCE */
    #parentModal + .modal-backdrop,
    body:has(#parentModal.show) .modal-backdrop,
    body:has(#parentModal) .modal-backdrop {
        display: none !important;
        opacity: 0 !important;
        visibility: hidden !important;
        background: transparent !important;
        background-color: transparent !important;
    }
    
    /* Prevent backdrop creation for parent modal */
    #parentModal[data-bs-backdrop="false"] ~ .modal-backdrop {
        display: none !important;
    }
    
    /* Content Filter Modal Styling - fixed dialog centered in viewport */
    #contentFilterModal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        padding: 1.25rem;
        z-index: 1055;
        overflow: hidden; /* prevent the overlay itself from scrolling */
    }

    #contentFilterModal .modal-dialog {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        max-height: 90vh;
        width: 95%;
        max-width: 1140px;
        margin: 0;
    }
    
    #contentFilterModal .modal-content {
        display: flex;
        flex-direction: column;
        max-height: 90vh;
        background: #ffffff !important;
        color: #000000 !important;
    }
    
    #contentFilterModal .modal-body {
        overflow-y: auto;
        flex: 1;
        min-height: 0;
        background: #ffffff !important;
        color: #000000 !important;
    }
    
    #contentFilterModal .modal-footer {
        background: #ffffff !important;
        border-top: 2px solid #000000 !important;
        flex-shrink: 0;
    }
    
    #contentFilterModal .content-card {
        background: #ffffff !important;
        color: #000000 !important;
        border: 2px solid #000000 !important;
    }
    
    #contentFilterModal .content-card:hover {
        border-color: #333333 !important;
    }
    
    #contentFilterModal .content-card.selected {
        border: 3px solid #00BCD4 !important;
        background: rgba(0, 188, 212, 0.15) !important;
        box-shadow: 0 0 15px rgba(0, 188, 212, 0.4) !important;
        position: relative;
    }
    
    #contentFilterModal .content-card.selected::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 188, 212, 0.1);
        border-radius: inherit;
        z-index: 0;
        pointer-events: none;
    }
    
    #contentFilterModal .content-card.selected .card-body,
    #contentFilterModal .content-card.selected .card-title,
    #contentFilterModal .content-card.selected * {
        position: relative;
        z-index: 1;
    }

    /* Delete Confirmation Modal - fixed overlay + centered dialog */
    #deleteModal {
        /* Biarkan Bootstrap yang handle posisi & tinggi, cukup tambahkan padding */
        padding: 1.25rem;
    }

    #deleteModal .modal-dialog {
        /* Pastikan dialog berada di tengah horizontal, vertikal diatur oleh modal-dialog-centered */
        margin: 0 auto;
    }
    
    /* Ensure all divs and containers are white */
    .row,
    .col-md-3,
    .col-md-2,
    .col-12,
    .mb-3,
    .mb-4 {
        background: transparent !important;
    }
    
    /* Force white on all form containers */
    .form-group,
    .d-flex,
    .align-items-center,
    .justify-content-end {
        background: transparent !important;
    }
</style>
@endsection

@section('content')

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card text-center" style="background: #ffffff !important; background-color: #ffffff !important; background-image: none !important;">
                    <i class="fas fa-comments fa-2x mb-2" style="color: #000000 !important; background: transparent !important;"></i>
                    <h3 class="mb-1" style="color: #000000 !important;">{{ $komentars->total() }}</h3>
                    <p class="mb-0" style="color: #000000 !important;">Total Comments</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center" style="background: #ffffff !important; background-color: #ffffff !important; background-image: none !important;">
                    <i class="fas fa-image fa-2x mb-2" style="color: #000000 !important; background: transparent !important;"></i>
                    <h3 class="mb-1" style="color: #000000 !important;">{{ $komentars->where('foto_id', '!=', null)->count() }}</h3>
                    <p class="mb-0" style="color: #000000 !important;">Photo Comments</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center" style="background: #ffffff !important; background-color: #ffffff !important; background-image: none !important;">
                    <i class="fas fa-folder fa-2x mb-2" style="color: #000000 !important; background: transparent !important;"></i>
                    <h3 class="mb-1" style="color: #000000 !important;">{{ $komentars->where('gallery_id', '!=', null)->count() }}</h3>
                    <p class="mb-0" style="color: #000000 !important;">Gallery Comments</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center" style="background: #ffffff !important; background-color: #ffffff !important; background-image: none !important;">
                    <i class="fas fa-users fa-2x mb-2" style="color: #000000 !important; background: transparent !important;"></i>
                    <h3 class="mb-1" style="color: #000000 !important;">{{ $komentars->unique('user_id')->count() }}</h3>
                    <p class="mb-0" style="color: #000000 !important;">Active Users</p>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="card comment-card mb-4" style="background: #ffffff !important; background-color: #ffffff !important; background-image: none !important;">
            <div class="card-header comment-header" style="background: #ffffff !important; background-color: #ffffff !important; background-image: none !important;">
                <h5 class="mb-0" style="color: #000000 !important;">
                    <i class="fas fa-filter me-2" style="color: #000000 !important;"></i>
                    Filter Comments
                </h5>
            </div>
            <div class="card-body" style="background: #ffffff !important; background-color: #ffffff !important; background-image: none !important;">
                <form method="GET" action="{{ route('admin.komentar.index') }}" id="filterForm" style="background: #ffffff !important; background-color: #ffffff !important;">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="user_filter" class="form-label">User</label>
                                <input type="text" class="form-control" id="user_filter" name="user_filter" 
                                       placeholder="Search by user name" value="{{ request('user_filter') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="date_filter" class="form-label">Date</label>
                                <input type="date" class="form-control" id="date_filter" name="date_filter" 
                                       value="{{ request('date_filter') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search me-2"></i>Filter
                                    </button>
                                    <a href="{{ route('admin.komentar.index') }}" class="btn btn-danger" style="background:#dc3545 !important; color:#ffffff !important; border-color:#dc3545 !important;">
                                        <i class="fas fa-times me-2" style="color:#ffffff !important; background:transparent !important;"></i>Reset
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <div class="row">
                        <div class="col-12">
                        <div class="mb-3 d-flex gap-2">
                                <button type="button" id="contentFilterBtn" class="btn btn-info btn-filter-content" data-bs-toggle="modal" data-bs-target="#contentFilterModal">
                                    <i id="contentFilterIcon" class="fas fa-th-large me-2"></i>
                                    <span id="contentFilterText">Filter Content</span>
                                </button>
                                <button type="button" id="resetContentFilterBtn" class="btn btn-danger" onclick="clearContentFilter()" style="display: none; background:#dc3545 !important; color:#ffffff !important; border-color:#dc3545 !important;">
                                    <i class="fas fa-times me-2" style="color:#ffffff !important; background:transparent !important;"></i>Reset Content
                                </button>
                            </div>
            </div>
        </div>

                    <!-- Selected Content Preview -->
                    <div id="selected-content-preview" class="row" style="display: none;">
                        <div class="col-12">
                            <div class="text-center mb-3">
                                <h6 class="text-muted">
                                    <i class="fas fa-eye me-2"></i>Filtered Content:
                                </h6>
                        </div>
                            <div class="d-flex justify-content-center">
                                <div id="preview-card" class="card position-relative" style="max-width: 400px;">
                                    <!-- Preview content will be loaded here -->
                                    <button type="button" class="btn btn-sm position-absolute top-0 end-0 m-2" 
                                            onclick="clearContentFilter()" title="Clear Content Filter"
                                            style="background: transparent !important; border: none !important; box-shadow: none !important;">
                                        <i class="fas fa-times" style="color: #ffffff !important; background: transparent !important;"></i>
                                    </button>
                        </div>
                    </div>
                </div>
                </div>
            </form>
        </div>
        </div>


        <!-- Comments Table -->
        <div class="card comment-card" style="background: #ffffff !important; background-color: #ffffff !important; background-image: none !important;">
            <div class="card-header comment-header" style="background: #ffffff !important; background-color: #ffffff !important; background-image: none !important;">
                <h5 class="mb-0" style="color: #000000 !important;">
                    <i class="fas fa-list me-2" style="color: #000000 !important;"></i>
                    Comments List
                </h5>
            </div>
            <div class="card-body" style="background: #ffffff !important; background-color: #ffffff !important; background-image: none !important;">
                @if($komentars->count() > 0)
                    <div class="table-responsive" style="background: #ffffff !important; background-color: #ffffff !important; background-image: none !important;">
                        <table class="table table-hover" style="background: #ffffff !important; background-color: #ffffff !important; background-image: none !important;">
                            <thead style="background: #ffffff !important; background-color: #ffffff !important; background-image: none !important;">
                                <tr style="background: #ffffff !important; background-color: #ffffff !important;">
                                    <th style="background: #ffffff !important; background-color: #ffffff !important; color: #000000 !important;">ID</th>
                                    <th style="background: #ffffff !important; background-color: #ffffff !important; color: #000000 !important;">User</th>
                                    <th style="background: #ffffff !important; background-color: #ffffff !important; color: #000000 !important;">Comment</th>
                                    <th style="background: #ffffff !important; background-color: #ffffff !important; color: #000000 !important;">Type</th>
                                    <th style="background: #ffffff !important; background-color: #ffffff !important; color: #000000 !important;">Target</th>
                                    <th style="background: #ffffff !important; background-color: #ffffff !important; color: #000000 !important;">Status</th>
                                    <th style="background: #ffffff !important; background-color: #ffffff !important; color: #000000 !important;">Likes</th>
                                    <th style="background: #ffffff !important; background-color: #ffffff !important; color: #000000 !important;">Date</th>
                                    <th style="background: #ffffff !important; background-color: #ffffff !important; color: #000000 !important;">Actions</th>
                                </tr>
                            </thead>
                            <tbody style="background: #ffffff !important; background-color: #ffffff !important;">
                                @foreach($komentars as $komentar)
                                    <tr style="background: #ffffff !important; background-color: #ffffff !important;">
                                        <td style="color: #000000 !important;">
                                            <span class="badge bg-secondary" style="background: #f0f0f0 !important; color: #000000 !important; border: 1px solid #000000 !important;">#{{ $komentar->id }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                                     style="width: 32px; height: 32px;">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div>
                                                    <strong>
                                                        @if($komentar->user)
                                                            {{ $komentar->user->name ?? $komentar->user->nama ?? 'User #' . $komentar->user_id }}
                                                        @else
                                                            User #{{ $komentar->user_id }}
                                                        @endif
                                                    </strong>
                                                    <br>
                                                    <small class="text-muted">ID: {{ $komentar->user_id }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="comment-content">
                                                @if($komentar->parent_id)
                                                    <div class="comment-reply-indicator">
                                                        <small class="text-primary">
                                                            <i class="fas fa-reply me-1"></i>
                                                            Reply to comment #{{ $komentar->parent_id }}
                                                        </small>
                                                    </div>
                                                @endif
                                                <p class="mb-0">{{ Str::limit($komentar->isi, 100) }}</p>
                                                @if($komentar->replies->count() > 0)
                                                    <div class="comment-replies-count">
                                                        <small class="text-purple">
                                                            <i class="fas fa-comments me-1"></i>
                                                            {{ $komentar->replies->count() }} replies
                                                        </small>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td style="color: #000000 !important;">
                                            @if($komentar->foto_id)
                                                <span class="badge bg-info comment-type-badge" style="background: #f0f0f0 !important; color: #000000 !important; border: 1px solid #000000 !important;">
                                                    <i class="fas fa-image me-1" style="color: #000000 !important;"></i>Photo
                                                </span>
                                            @else
                                                <span class="badge bg-warning comment-type-badge" style="background: #f0f0f0 !important; color: #000000 !important; border: 1px solid #000000 !important;">
                                                    <i class="fas fa-folder me-1" style="color: #000000 !important;"></i>Gallery
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($komentar->foto_id)
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-image text-info me-2"></i>
                                                    <div>
                                                        <strong>
                                                            @if($komentar->foto)
                                                                {{ $komentar->foto->judul ?? 'Photo #' . $komentar->foto_id }}
                                                            @else
                                                                Photo #{{ $komentar->foto_id }}
                                                            @endif
                                                        </strong>
                                                        <br>
                                                        <small class="text-muted">ID: {{ $komentar->foto_id }}</small>
                                                    </div>
                                                </div>
                                            @elseif($komentar->gallery_id)
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-folder text-warning me-2"></i>
                                                    <div>
                                                        <strong>
                                                            @if($komentar->gallery)
                                                                {{ $komentar->gallery->nama ?? 'Gallery #' . $komentar->gallery_id }}
                                                            @else
                                                                Gallery #{{ $komentar->gallery_id }}
                                                            @endif
                                                        </strong>
                                                        <br>
                                                        <small class="text-muted">ID: {{ $komentar->gallery_id }}</small>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">No target</span>
                                            @endif
                                        </td>
                                        <td style="color: #000000 !important;">
                                            @php
                                                $isReported = \App\Models\Report::where('comment_id', $komentar->id)->where('status','pending')->exists();
                                            @endphp
                                            @if($isReported)
                                                <span class="badge bg-danger" style="background: #f0f0f0 !important; color: #000000 !important; border: 1px solid #000000 !important;">
                                                    <i class="fas fa-flag me-1" style="color: #000000 !important;"></i>Reported
                                                </span>
                                            @else
                                                <span class="badge bg-success" style="background: #f0f0f0 !important; color: #000000 !important; border: 1px solid #000000 !important;">
                                                    <i class="fas fa-check me-1" style="color: #000000 !important;"></i>Active
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                <i class="fas fa-heart me-1 text-danger"></i>
                                                <span class="comment-like-count" data-comment-id="{{ $komentar->id }}">{{ \App\Models\Like::where('likeable_id', $komentar->id)->where('likeable_type', \App\Models\Komentar::class)->count() }}</span>
                                            </span>
                                        </td>
                                        <td>
                                                                                         <small class="text-muted">
                                                {{ $komentar->created_at ? $komentar->created_at->format('d/m/Y H:i') : 'N/A' }}
                                             </small>
                                        </td>
                                        <td style="color: #000000 !important;">
                                            <div class="comment-actions">
                                                @if($komentar->parent_id)
                                                    <button type="button" class="btn btn-sm btn-outline-info me-1 btn-hierarchical" onclick="viewParent({{ $komentar->id }})" title="View Parent Comment">
                                                        <i class="fas fa-arrow-up"></i>
                                                    </button>
                                                @endif
                                                @if($komentar->replies->count() > 0)
                                                    <button type="button" class="btn btn-sm btn-outline-primary me-1 btn-hierarchical" onclick="viewReplies({{ $komentar->id }})" title="View Replies" style="background: #00bcd4 !important; color: #ffffff !important; border: 1px solid #00bcd4 !important;">
                                                        <i class="fas fa-reply" style="color: #ffffff !important; background: transparent !important;"></i>
                                                        <span class="badge bg-primary ms-1 hierarchical-badge" style="background: #ffffff !important; color: #00bcd4 !important; border: 1px solid #00bcd4 !important;">{{ $komentar->replies->count() }}</span>
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-sm btn-outline-secondary me-1 btn-hierarchical" onclick="viewReplies({{ $komentar->id }})" title="View Replies" style="background: #00bcd4 !important; color: #ffffff !important; border: 1px solid #00bcd4 !important;">
                                                        <i class="fas fa-reply" style="color: #ffffff !important; background: transparent !important;"></i>
                                                    </button>
                                                @endif
                                                @php
                                                    $isReported = \App\Models\Report::where('comment_id', $komentar->id)->where('status','pending')->exists();
                                                @endphp
                                                @if($isReported)
                                                    <button type="button" class="btn btn-sm btn-outline-warning" 
                                                            onclick="reviewReport({{ $komentar->id }})"
                                                            title="Review Report">
                                                        <i class="fas fa-flag"></i> Review Report
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                                            onclick="deleteComment({{ $komentar->id }}, '{{ addslashes(Str::limit($komentar->isi, 50)) }}')"
                                                            title="Delete Comment"
                                                            style="background: #dc3545 !important; color: #ffffff !important; border: 1px solid #dc3545 !important;">
                                                        <i class="fas fa-trash" style="color: #ffffff !important;"></i>
                                                    </button>
                                                @endif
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
                        <i class="fas fa-comments fa-3x mb-3" style="color: #000000 !important;"></i>
                        <h5 style="color: #000000 !important;">No comments yet</h5>
                        <p style="color: #000000 !important;">There are no comments available to manage yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: #ffffff !important; color: #000000 !important; border: 2px solid #000000 !important;">
                <div class="modal-header" style="background: #ffffff !important; color: #000000 !important; border-bottom: 2px solid #000000 !important;">
                    <h5 class="modal-title" style="color: #000000 !important;">
                        <i class="fas fa-trash me-2" style="color: #ffffff !important; background: #dc3545 !important; padding: 5px 8px; border-radius: 4px;"></i>
                        Delete Comment
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: none !important;"></button>
                </div>
                <div class="modal-body" style="background: #ffffff !important; color: #000000 !important;">
                    <p style="color: #000000 !important; font-size: 1.1rem; margin-bottom: 1rem;">
                        Are you sure you want to delete this comment?
                    </p>
                    <p style="color: #000000 !important; margin-bottom: 0;">
                        <strong>Comment:</strong> 
                        <span id="commentText" style="color: #000000 !important;"></span>
                    </p>
                </div>
                <div class="modal-footer" style="background: #ffffff !important; border-top: 2px solid #000000 !important;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: #ffffff !important; color: #000000 !important; border: 2px solid #000000 !important;">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <form id="deleteForm" method="POST" action="" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="background: #dc3545 !important; color: #ffffff !important; border: 2px solid #dc3545 !important;">
                            <i class="fas fa-trash me-2" style="color: #ffffff !important;"></i>OK
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Filter Modal -->
    <div class="modal fade" id="contentFilterModal" tabindex="-1" aria-labelledby="contentFilterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="max-height: 90vh; display: flex; flex-direction: column;">
            <div class="modal-content" style="background: #ffffff !important; color: #000000 !important; border: 2px solid #000000 !important; display: flex; flex-direction: column; max-height: 90vh;">
                <div class="modal-header" style="background: #ffffff !important; color: #000000 !important; border-bottom: 2px solid #000000 !important; flex-shrink: 0;">
                    <h5 class="modal-title" id="contentFilterModalLabel" style="color: #000000 !important;">
                        <i class="fas fa-th-large me-2" style="color: #000000 !important;"></i>
                        Filter Comments by Content
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter: none !important;"></button>
                </div>
                <div class="modal-body" style="background: #ffffff !important; color: #000000 !important; overflow-y: auto; flex: 1; min-height: 0;">
                    <!-- Content Type Selection - Only Gallery -->
                    <div class="text-center mb-4">
                        <div class="btn-group" role="group" aria-label="Content type selection">
                            <input type="radio" class="btn-check" name="contentType" id="galleryType" value="gallery" autocomplete="off" checked>
                            <label class="btn btn-outline-warning" for="galleryType" style="background: #000000 !important; color: #ffffff !important; border: 2px solid #000000 !important;">
                                <i class="fas fa-folder me-2" style="color: #ffffff !important;"></i>Gallery
                            </label>
                        </div>
                    </div>
                    
                    <!-- Content Cards Container -->
                    <div id="content-cards-container">
                        <!-- Content will be loaded dynamically based on selection -->
                    </div>
                </div>
                <div class="modal-footer" style="background: #ffffff !important; border-top: 2px solid #000000 !important; flex-shrink: 0;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: #ffffff !important; color: #000000 !important; border: 2px solid #000000 !important;">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-primary" onclick="applyContentFilter()" style="background: #000000 !important; color: #ffffff !important; border: 2px solid #000000 !important;">
                        <i class="fas fa-filter me-2" style="color: #ffffff !important;"></i>OK
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    // Data untuk foto dan gallery
    const fotos = @json($fotos);
    const galleries = @json($galleries);
    
    // Function to delete comment
    function deleteComment(commentId, commentText) {
        console.log('Delete comment called - ID:', commentId, 'Text:', commentText);
        
        // Set comment text in modal
        const commentTextElement = document.getElementById('commentText');
        if (commentTextElement) {
            commentTextElement.textContent = commentText || 'This comment';
        }
        
        // Set form action
        const deleteForm = document.getElementById('deleteForm');
        if (!deleteForm) {
            alert('Delete form not found! Please refresh the page.');
            return;
        }
        
        deleteForm.action = `/admin/komentar/${commentId}`;
        console.log('Form action set to:', deleteForm.action);
        
        // Show modal using jQuery/bootstrap
        const modalElement = document.getElementById('deleteModal');
        if (!modalElement) {
            alert('Delete modal not found! Please refresh the page.');
            return;
        }
        
        // Use Bootstrap modal
        const deleteModal = new bootstrap.Modal(modalElement, {
            backdrop: 'static',
            keyboard: false
        });
        
        deleteModal.show();
        
        // Handle form submit
        deleteForm.onsubmit = function(e) {
            const submitBtn = deleteForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Deleting...';
            }
            // Form will submit normally
        };
    }

    // Function to review report - redirect to reports page with comment highlight
    function reviewReport(commentId) {
        console.log('Reviewing report for comment ID:', commentId);
        // Redirect to reports page with comment tab active and highlight parameter
        const url = `/admin/reports?tab=comment&highlight=${commentId}`;
        console.log('Redirecting to:', url);
        window.location.href = url;
    }

    // View replies for a comment (admin)
    function viewReplies(commentId) {
        const btn = event.currentTarget;
        btn.disabled = true;
        fetch(`/admin/komentar/${commentId}/replies`)
            .then(r => r.json())
            .then(data => {
                btn.disabled = false;
                if (!data.success) return;
                // Build simple list
                let html = '';
                if (data.replies.length === 0) {
                    html = '<p class="mb-0" style="color: #000000 !important;">No replies yet</p>';
                } else {
                    html = '<ul class="list-group">';
                    data.replies.forEach(rep => {
                        html += `
                            <li class="list-group-item" style="background: #ffffff !important; color: #000000 !important; border: 1px solid #000000 !important;">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong style="color: #000000 !important;">${rep.user}</strong>
                                        <small class="ms-2" style="color: #000000 !important;">${rep.created_at}</small>
                                    </div>
                                    <span class="badge bg-light" style="background: #000000 !important; color: #ffffff !important; border: 1px solid #000000 !important;"><i class="fas fa-heart me-1" style="color: #ffffff !important;"></i>${rep.likes_count}</span>
                                </div>
                                <div class="mt-1" style="color: #000000 !important;">${rep.komentar}</div>
                            </li>`;
                    });
                    html += '</ul>';
                }

                // Show in a lightweight modal
                const modalHtml = `
                    <div class="modal fade" id="repliesModal" tabindex="-1" data-bs-backdrop="false">
                        <div class="modal-dialog">
                            <div class="modal-content" style="background: #ffffff !important; color: #000000 !important;">
                                <div class="modal-header" style="background: #ffffff !important; color: #000000 !important; border-bottom: 2px solid #000000 !important;">
                                    <h5 class="modal-title" style="color: #000000 !important;"><i class="fas fa-comments me-2" style="color: #000000 !important;"></i>Replies</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: none !important;"></button>
                                </div>
                                <div class="modal-body" style="background: #ffffff !important; color: #000000 !important;">${html}</div>
                            </div>
                        </div>
                    </div>`;

                const existing = document.getElementById('repliesModal');
                if (existing) {
                    existing.remove();
                    // Remove backdrop if exists
                    const backdrop = document.querySelector('.modal-backdrop');
                    if (backdrop) backdrop.remove();
                }
                document.body.insertAdjacentHTML('beforeend', modalHtml);
                const modalElement = document.getElementById('repliesModal');
                const modal = new bootstrap.Modal(modalElement, {
                    backdrop: false,
                    keyboard: true
                });
                modal.show();
                
                // Remove backdrop immediately and continuously
                const removeBackdrop = () => {
                    const backdrops = document.querySelectorAll('.modal-backdrop');
                    backdrops.forEach(backdrop => {
                        backdrop.style.display = 'none';
                        backdrop.style.opacity = '0';
                        backdrop.style.background = 'transparent';
                        backdrop.remove();
                    });
                };
                
                // Remove backdrop multiple times to ensure it's gone
                removeBackdrop();
                setTimeout(removeBackdrop, 50);
                setTimeout(removeBackdrop, 100);
                setTimeout(removeBackdrop, 200);
                
                // Listen for modal shown event
                modalElement.addEventListener('shown.bs.modal', removeBackdrop);
                modalElement.addEventListener('show.bs.modal', removeBackdrop);
            })
            .catch(() => { btn.disabled = false; });
    }

    // View parent comment (admin)
    function viewParent(commentId) {
        const btn = event.currentTarget;
        btn.disabled = true;
        fetch(`/admin/komentar/${commentId}/parent`)
            .then(r => r.json())
            .then(data => {
                btn.disabled = false;
                if (!data.success) {
                    alert('No parent comment found');
                    return;
                }
                
                const parent = data.parent;
                const html = `
                    <div class="card" style="background: #ffffff !important; border: 1px solid #000000 !important;">
                        <div class="card-header" style="background: #ffffff !important; color: #000000 !important; border-bottom: 2px solid #000000 !important;">
                            <h6 class="mb-0" style="color: #000000 !important;"><i class="fas fa-arrow-up me-2" style="color: #000000 !important;"></i>Parent Comment</h6>
                        </div>
                        <div class="card-body" style="background: #ffffff !important; color: #000000 !important;">
                            <div class="d-flex justify-content-between mb-2">
                                <div>
                                    <strong style="color: #000000 !important;">${parent.user}</strong>
                                    <small class="ms-2" style="color: #000000 !important;">${parent.created_at}</small>
                                </div>
                                <span class="badge bg-light" style="background: #000000 !important; color: #ffffff !important; border: 1px solid #000000 !important;">
                                    <i class="fas fa-heart me-1" style="color: #ffffff !important;"></i>${parent.likes_count}
                                </span>
                            </div>
                            <div class="comment-content" style="background: #ffffff !important; color: #000000 !important; border: 1px solid #e0e0e0 !important;">
                                <p class="mb-0" style="color: #000000 !important;">${parent.komentar}</p>
                            </div>
                        </div>
                    </div>`;

                // Show in a lightweight modal
                const modalHtml = `
                    <div class="modal fade" id="parentModal" tabindex="-1" data-bs-backdrop="false">
                        <div class="modal-dialog">
                            <div class="modal-content" style="background: #ffffff !important; color: #000000 !important;">
                                <div class="modal-header" style="background: #ffffff !important; color: #000000 !important; border-bottom: 2px solid #000000 !important;">
                                    <h5 class="modal-title" style="color: #000000 !important;"><i class="fas fa-arrow-up me-2" style="color: #000000 !important;"></i>Parent Comment</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: none !important;"></button>
                                </div>
                                <div class="modal-body" style="background: #ffffff !important; color: #000000 !important;">${html}</div>
                            </div>
                        </div>
                    </div>`;

                const existing = document.getElementById('parentModal');
                if (existing) {
                    existing.remove();
                    // Remove backdrop if exists
                    const backdrop = document.querySelector('.modal-backdrop');
                    if (backdrop) backdrop.remove();
                }
                document.body.insertAdjacentHTML('beforeend', modalHtml);
                const modalElement = document.getElementById('parentModal');
                const modal = new bootstrap.Modal(modalElement, {
                    backdrop: false,
                    keyboard: true
                });
                modal.show();
                
                // Remove backdrop immediately and continuously
                const removeBackdrop = () => {
                    const backdrops = document.querySelectorAll('.modal-backdrop');
                    backdrops.forEach(backdrop => {
                        backdrop.style.display = 'none';
                        backdrop.style.opacity = '0';
                        backdrop.style.background = 'transparent';
                        backdrop.remove();
                    });
                };
                
                // Remove backdrop multiple times to ensure it's gone
                removeBackdrop();
                setTimeout(removeBackdrop, 50);
                setTimeout(removeBackdrop, 100);
                setTimeout(removeBackdrop, 200);
                
                // Listen for modal shown event
                modalElement.addEventListener('shown.bs.modal', removeBackdrop);
                modalElement.addEventListener('show.bs.modal', removeBackdrop);
            })
            .catch(() => { btn.disabled = false; });
    }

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
        
        // Setup content type selection
        setupContentTypeSelection();
        
        // Auto-load gallery when modal is shown
        const contentFilterModal = document.getElementById('contentFilterModal');
        if (contentFilterModal) {
            contentFilterModal.addEventListener('shown.bs.modal', function() {
                loadContentCards('gallery');
            });
        }
    });

    // Content filter functionality
    let selectedContent = null;

    function setupContentTypeSelection() {
        const galleryType = document.getElementById('galleryType');
        
        // Load gallery by default when modal opens
        if (galleryType) {
            loadContentCards('gallery');
        
        galleryType.addEventListener('change', function() {
            if (this.checked) {
                loadContentCards('gallery');
            }
        });
        }
    }

    function loadContentCards(type) {
        const container = document.getElementById('content-cards-container');
        let content = '';
        
        // Only load gallery
        if (type === 'gallery') {
            content = '<div class="row">';
            galleries.forEach(gallery => {
                content += `
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 content-card" data-type="gallery" data-id="${gallery.id}" style="cursor: pointer;">
                            <div class="position-relative">
                                <img src="${gallery.cover_image_url || '/images/default-gallery.jpg'}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="${gallery.nama}" onerror="this.src='/images/default-gallery.jpg'">
                            </div>
                            <div class="card-body">
                                <h6 class="card-title">${gallery.nama}</h6>
                                <p class="card-text text-muted small">${gallery.deskripsi ? gallery.deskripsi.substring(0, 60) + '...' : 'No description available'}</p>
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i>${gallery.user ? gallery.user.name || gallery.user.nama : 'Admin'}
                                    <br>
                                    <i class="fas fa-tag me-1"></i>${gallery.kategori ? gallery.kategori.nama : 'No Category'}
                                    <br>
                                    <i class="fas fa-calendar me-1"></i>${new Date(gallery.created_at).toLocaleDateString('id-ID')}
                                </small>
                            </div>
                        </div>
                    </div>
                `;
            });
            content += '</div>';
        } else {
            // If type is not gallery, show empty or default message
            content = '<div class="text-center py-5"><p style="color: #000000 !important;">No content available</p></div>';
        }
        
        container.innerHTML = content;
        
        // Add click event listeners to new cards
        const contentCards = container.querySelectorAll('.content-card');
        contentCards.forEach(card => {
            card.addEventListener('click', function() {
                // Remove previous selection
                contentCards.forEach(c => {
                    c.classList.remove('border-primary', 'border-warning', 'selected');
                    c.style.border = '';
                    c.style.backgroundColor = '';
                    c.style.boxShadow = '';
                });
                
                // Add selection to clicked card (only gallery) - Aqua color
                this.classList.add('selected');
                
                // Store selected content
                selectedContent = {
                    type: this.dataset.type,
                    id: this.dataset.id
                };
            });
        });
    }

    // Apply content filter
    function applyContentFilter() {
        if (selectedContent) {
            // Show preview card first
            showPreviewCard();
            
            // Update button to "Change Content"
            updateContentFilterButton(true);

            // Get current form data
            const formData = new FormData(document.getElementById('filterForm'));
            
            // Add content filter
            formData.append('content_type', selectedContent.type);
            formData.append('content_id', selectedContent.id);
            
            // Submit form with all filters
            const params = new URLSearchParams(formData);
            window.location.href = '{{ route("admin.komentar.index") }}?' + params.toString();
        } else {
            alert('Please select content first!');
        }
    }

    // Show preview card
    function showPreviewCard() {
        if (!selectedContent) return;
        
        const previewContainer = document.getElementById('selected-content-preview');
        const previewCard = document.getElementById('preview-card');
        
        // Only gallery
        let contentData = galleries.find(gallery => gallery.id == selectedContent.id);
        
        if (contentData) {
            // Only gallery
            let cardContent = `
                    <div class="position-relative">
                    <img src="${contentData.cover_image_url || contentData.cover_image ? (contentData.cover_image_url || '/storage/' + contentData.cover_image) : '/images/default-gallery.jpg'}" 
                             class="card-img-top" style="height: 200px; object-fit: cover;" 
                             alt="${contentData.nama}" onerror="this.src='/images/default-gallery.jpg'">
                    </div>
                    <div class="card-body">
                    <h6 class="card-title" style="color: #000000 !important;">${contentData.nama}</h6>
                    <p class="card-text text-muted small" style="color: #000000 !important;">${contentData.deskripsi ? contentData.deskripsi.substring(0, 80) + '...' : 'No description available'}</p>
                    <small class="text-muted" style="color: #000000 !important;">
                            <i class="fas fa-user me-1"></i>${contentData.user ? contentData.user.name || contentData.user.nama : 'Admin'}
                            <br>
                            <i class="fas fa-tag me-1"></i>${contentData.kategori ? contentData.kategori.nama : 'No Category'}
                            <br>
                            <i class="fas fa-calendar me-1"></i>${new Date(contentData.created_at).toLocaleDateString('id-ID')}
                        </small>
                    </div>
                `;
            
            previewCard.innerHTML = cardContent;
            previewContainer.style.display = 'block';
            
            // Update button to "Ganti Konten" dan tampilkan tombol reset content
            updateContentFilterButton(true);
        }
    }

    // Clear content filter
    function clearContentFilter() {
        // Reset pilihan konten di sisi front-end
        selectedContent = null;
        // Update button kembali ke "Filter Content" dan sembunyikan tombol reset
        updateContentFilterButton(false);
        
        // Get current form data without content filter
        const formData = new FormData(document.getElementById('filterForm'));
        
        // Remove content filter from form data
        formData.delete('content_type');
        formData.delete('content_id');
        
        // Submit form without content filter
        const params = new URLSearchParams(formData);
        window.location.href = '{{ route("admin.komentar.index") }}?' + params.toString();
    }

    // Check if there's already a content filter applied and show preview
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const contentType = urlParams.get('content_type');
        const contentId = urlParams.get('content_id');
        
        if (contentType && contentId) {
            selectedContent = {
                type: contentType,
                id: contentId
            };
            showPreviewCard();
            // Update button to "Change Content" dan tampilkan tombol reset content
            updateContentFilterButton(true);
        } else {
            // Tidak ada filter konten, pastikan tombol dalam state default
            updateContentFilterButton(false);
        }
        
        // Handle form submission to preserve content filter
        document.getElementById('filterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get current content filter from URL
            const urlParams = new URLSearchParams(window.location.search);
            const contentType = urlParams.get('content_type');
            const contentId = urlParams.get('content_id');
            
            // Create form data
            const formData = new FormData(this);
            
            // Add content filter if exists
            if (contentType && contentId) {
                formData.append('content_type', contentType);
                formData.append('content_id', contentId);
            }
            
            // Submit form with all filters
            const params = new URLSearchParams(formData);
            window.location.href = '{{ route("admin.komentar.index") }}?' + params.toString();
        });
    });

    // Update content filter button label, icon, dan tombol reset konten
    function updateContentFilterButton(hasSelection) {
        const btn = document.getElementById('contentFilterBtn');
        const icon = document.getElementById('contentFilterIcon');
        const text = document.getElementById('contentFilterText');
        const resetBtn = document.getElementById('resetContentFilterBtn');
        if (!btn || !icon || !text) return;
        if (hasSelection) {
            btn.classList.remove('btn-info');
            btn.classList.add('btn-success');
            icon.className = 'fas fa-sync-alt me-2';
            text.textContent = 'Change Content';
            if (resetBtn) {
                resetBtn.style.display = 'inline-block';
            }
        } else {
            btn.classList.remove('btn-success');
            btn.classList.add('btn-info');
            icon.className = 'fas fa-th-large me-2';
            text.textContent = 'Filter Content';
            if (resetBtn) {
                resetBtn.style.display = 'none';
            }
        }
    }
</script>

<style>
.content-card {
    transition: all 0.3s ease;
    background: #ffffff !important;
    color: #000000 !important;
}

.content-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.content-card.border-primary {
    border: 2px solid #000000 !important;
}

.content-card.border-warning {
    border: 3px solid #00BCD4 !important;
    background: rgba(0, 188, 212, 0.15) !important;
    box-shadow: 0 0 15px rgba(0, 188, 212, 0.4) !important;
}

#contentFilterModal .content-card.selected {
    background: rgba(0, 188, 212, 0.25) !important;
}

#contentFilterModal .content-card.selected .card-body,
#contentFilterModal .content-card.selected .card-body * {
    background-color: transparent !important;
}

#selected-content-preview {
    margin-top: 20px;
    padding: 20px;
    background-color: #ffffff !important;
    border-radius: 8px;
    border: 2px solid #000000 !important;
    color: #000000 !important;
}

#preview-card {
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
    background: #ffffff !important;
    color: #000000 !important;
    border: 1px solid #000000 !important;
}

#preview-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.3);
}

#type_filter:disabled {
    background-color: #f0f0f0 !important;
    color: #000000 !important;
    cursor: not-allowed;
    opacity: 0.6;
    border: 1px solid #000000 !important;
}

#type_filter:disabled option {
    color: #000000 !important;
}

/* Modal styling */
.modal-content {
    background: #ffffff !important;
    color: #000000 !important;
    border: 2px solid #000000 !important;
}

.modal-header {
    background: #ffffff !important;
    color: #000000 !important;
    border-bottom: 2px solid #000000 !important;
}

.modal-title {
    color: #000000 !important;
}

.modal-body {
    background: #ffffff !important;
    color: #000000 !important;
}

.modal-footer {
    background: #ffffff !important;
    color: #000000 !important;
    border-top: 2px solid #000000 !important;
}

/* Card body styling */
.card-body {
    background: #ffffff !important;
    color: #000000 !important;
}

/* Override white text in main content areas */
.comment-card *:not(.badge):not(.badge *),
.stats-card *:not(.badge):not(.badge *),
.table *:not(.badge):not(.badge *),
.card-body *:not(.badge):not(.badge *) {
    color: #000000 !important;
}

/* Keep badge text white when background is black */
.badge {
    color: #ffffff !important;
}

.badge.bg-light {
    color: #000000 !important;
}

/* List group styling */
.list-group-item {
    background: #ffffff !important;
    color: #000000 !important;
    border: 1px solid #000000 !important;
}

/* Alert styling */
.alert {
    background: #ffffff !important;
    color: #000000 !important;
    border: 2px solid #000000 !important;
}

.alert-warning {
    background: #ffffff !important;
    color: #000000 !important;
    border: 2px solid #000000 !important;
}
</style>
@endsection
