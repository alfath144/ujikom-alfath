@extends('layouts.admin')

@section('title', $title ?? 'Analytics Report Preview')

@section('styles')
<style>
    .report-download-btn,
    .report-download-btn span,
    .report-download-btn i {
        color: #ffffff !important;
    }
</style>
@endsection

@section('content')
    <div class="content-card">
        <div class="content-card-header">
            <div class="content-card-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <h3 class="content-card-title">{{ $title ?? 'Analytics Report Preview' }}</h3>
        </div>

        <p class="text-white-75 mb-3">
            This is the preview of the analytics report that will be exported.
        </p>

        <div class="mb-3">
            @if($format === 'pdf')
                <span class="badge bg-info">Format: PDF</span>
            @elseif($format === 'docx')
                <span class="badge bg-primary">Format: DOCX</span>
            @else
                <span class="badge bg-success">Format: Excel (CSV)</span>
            @endif
            <span class="ms-2" style="color: rgba(255,255,255,0.8); font-size: 0.9rem;">
                Generated at: {{ ($generatedAt ?? now())->toDayDateTimeString() }}
            </span>
        </div>

        <div class="mb-3">
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        <div class="bg-white p-3 rounded" style="max-height: 500px; overflow: auto;">
            <style>
                .report-preview-body { font-size: 12px; color: #000; }
                .report-preview-body h1 { font-size: 20px; margin-bottom: 4px; }
                .report-preview-body h2 { font-size: 16px; margin-top: 16px; margin-bottom: 6px; }
                .report-preview-body table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
                .report-preview-body th, .report-preview-body td { border: 1px solid #ccc; padding: 4px 6px; text-align: left; }
                .report-preview-body th { background-color: #f0f0f0; }
                .report-preview-body .section { margin-bottom: 12px; }
                .report-preview-body .muted { color: #666; font-size: 11px; }
            </style>

            <div class="report-preview-body">
                <h1>Gallery Analytics Report</h1>
                <div class="muted">Generated at: {{ ($generatedAt ?? now())->toDayDateTimeString() }}</div>

                @include('admin.analytics._report-content', ['analytics' => $analytics])
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-between align-items-center">
            <a href="{{ route('admin.analytics') }}" class="btn btn-outline-light">
                <i class="fas fa-arrow-left me-1"></i> Back to Analytics
            </a>

            <div>
                @if($format === 'pdf')
                    <form action="{{ route('admin.analytics.export.pdf.download') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger report-download-btn d-inline-flex align-items-center px-4 rounded-pill shadow-sm">
                            <i class="fas fa-file-pdf me-2"></i>
                            <span>Download PDF</span>
                        </button>
                    </form>
                @elseif($format === 'docx')
                    <form action="{{ route('admin.analytics.export.docx.download') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary report-download-btn d-inline-flex align-items-center px-4 rounded-pill shadow-sm">
                            <i class="fas fa-file-word me-2"></i>
                            <span>Download DOCX</span>
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.analytics.export.excel.download') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success report-download-btn d-inline-flex align-items-center px-4 rounded-pill shadow-sm">
                            <i class="fas fa-file-excel me-2"></i>
                            <span>Download Excel (CSV)</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
