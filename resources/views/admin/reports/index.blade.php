@extends('layouts.admin')

@section('page-title', 'Manage Reports')

@section('styles')
<style>
    .highlighted-comment {
        background-color: #fff3cd !important;
        border: 2px solid #dc3545 !important;
        position: relative;
    }
    
    .highlighted-comment td {
        background-color: inherit !important;
        position: relative;
        overflow: hidden;
    }
    
    .highlighted-comment td::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 3px;
        height: 100%;
        background: #dc3545;
        animation: movingLine 3s linear infinite;
        z-index: 1;
    }
    
    @keyframes movingLine {
        0% { 
            transform: translateY(-100%);
        }
        100% { 
            transform: translateY(100%);
        }
    }
    
    /* Animasi untuk notifikasi */
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-flag me-2"></i>
                        Manage Reports
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Tab Navigation -->
                    <ul class="nav nav-tabs mb-4" id="reportTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="content-tab" data-bs-toggle="tab" data-bs-target="#content-pane" type="button" role="tab">
                                <i class="fas fa-images me-2"></i>Konten
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="comment-tab" data-bs-toggle="tab" data-bs-target="#comment-pane" type="button" role="tab">
                                <i class="fas fa-comments me-2"></i>Komentar
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="reportTabsContent">
                        <!-- Content Reports Tab -->
                        <div class="tab-pane fade show active" id="content-pane" role="tabpanel">
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <select id="contentStatusFilter" class="form-select">
                                        <option value="">Semua Status</option>
                                        <option value="pending" selected>Pending</option>
                                        <option value="resolved">Resolved</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped align-middle" id="contentReportsTable">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Konten</th>
                                            <th>Jenis</th>
                                            <th>Reason</th>
                                            <th>Reporter</th>
                                            <th>Status</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Comment Reports Tab -->
                        <div class="tab-pane fade" id="comment-pane" role="tabpanel">
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <select id="commentStatusFilter" class="form-select">
                                        <option value="">Semua Status</option>
                                        <option value="pending" selected>Pending</option>
                                        <option value="resolved">Resolved</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped align-middle" id="commentReportsTable">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Komentar</th>
                                            <th>Reason</th>
                                            <th>Reporter</th>
                                            <th>Status</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function(){
    // Check URL parameters for tab and highlight
    const urlParams = new URLSearchParams(window.location.search);
    const tab = urlParams.get('tab');
    const highlightCommentId = urlParams.get('highlight');
    
    console.log('URL Parameters:', { tab, highlightCommentId });
    console.log('Current URL:', window.location.href);
    
    // Switch to comment tab if specified in URL
    if (tab === 'comment') {
        console.log('Switching to comment tab');
        const commentTab = document.getElementById('comment-tab');
        const commentPane = document.getElementById('comment-pane');
        const contentTab = document.getElementById('content-tab');
        const contentPane = document.getElementById('content-pane');
        
        // Remove active class from content tab
        contentTab.classList.remove('active');
        contentPane.classList.remove('show', 'active');
        
        // Add active class to comment tab
        commentTab.classList.add('active');
        commentPane.classList.add('show', 'active');
    }
    
    // Load initial data
    loadContentReports();
    loadCommentReports(highlightCommentId);
    
    // Event listeners for filters
    document.getElementById('contentStatusFilter').addEventListener('change', loadContentReports);
    document.getElementById('commentStatusFilter').addEventListener('change', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const highlightCommentId = urlParams.get('highlight');
        loadCommentReports(highlightCommentId);
    });
    
    // Tab change events
    document.getElementById('content-tab').addEventListener('click', loadContentReports);
    document.getElementById('comment-tab').addEventListener('click', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const highlightCommentId = urlParams.get('highlight');
        loadCommentReports(highlightCommentId);
    });
});

function loadContentReports(){
    const status = document.getElementById('contentStatusFilter').value;
    fetch(`/admin/api/reports?type=content&status=${encodeURIComponent(status)}`)
        .then(r=>r.json()).then(res=>{
            const tbody = document.querySelector('#contentReportsTable tbody');
            tbody.innerHTML = '';
            res.data.forEach(rep=>{
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>#${rep.id}</td>
                    <td>${rep.content_preview}</td>
                    <td><span class="badge bg-info">${rep.content_type}</span></td>
                    <td><span class="badge bg-secondary">${rep.reason}</span></td>
                    <td>${rep.reporter || '-'}</td>
                    <td><span class="badge ${rep.status==='pending'?'bg-warning':rep.status==='resolved'?'bg-success':'bg-danger'}">${rep.status}</span></td>
                    <td>${rep.created_at}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-success" onclick="resolveReport(${rep.id})" title="Resolve">
                                <i class="fas fa-check"></i>
                            </button>
                            <button class="btn btn-outline-danger" onclick="rejectReport(${rep.id})" title="Reject">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </td>`;
                tbody.appendChild(tr);
            });
        });
}

function loadCommentReports(highlightCommentId = null){
    console.log('Loading comment reports with highlight ID:', highlightCommentId);
    const status = document.getElementById('commentStatusFilter').value;
    fetch(`/admin/api/reports?type=comment&status=${encodeURIComponent(status)}`)
        .then(r=>r.json()).then(res=>{
            console.log('Reports data:', res.data);
            const tbody = document.querySelector('#commentReportsTable tbody');
            tbody.innerHTML = '';
            res.data.forEach(rep=>{
                const tr = document.createElement('tr');
                
                // Add highlight class if this is the comment to highlight
                if (highlightCommentId && rep.comment_id == highlightCommentId) {
                    console.log('Highlighting comment ID:', rep.comment_id);
                    tr.classList.add('highlighted-comment');
                }
                
                tr.innerHTML = `
                    <td>#${rep.id}</td>
                    <td>${rep.comment_preview}</td>
                    <td><span class="badge bg-secondary">${rep.reason}</span></td>
                    <td>${rep.reporter || '-'}</td>
                    <td><span class="badge ${rep.status==='pending'?'bg-warning':rep.status==='resolved'?'bg-success':'bg-danger'}">${rep.status}</span></td>
                    <td>${rep.created_at}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-success" onclick="resolveReport(${rep.id})" title="Resolve">
                                <i class="fas fa-check"></i>
                            </button>
                            <button class="btn btn-outline-danger" onclick="rejectReport(${rep.id})" title="Reject">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </td>`;
                tbody.appendChild(tr);
            });
            
            // Scroll to highlighted comment if it exists
            if (highlightCommentId) {
                setTimeout(() => {
                    const highlightedRow = document.querySelector('.highlighted-comment');
                    console.log('Looking for highlighted row:', highlightedRow);
                    if (highlightedRow) {
                        highlightedRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        console.log('Scrolled to highlighted comment');
                        
                        // Show notification
                        showHighlightNotification(highlightCommentId);
                    } else {
                        console.log('No highlighted row found');
                        // Show error notification
                        showErrorNotification('Komentar yang di-highlight tidak ditemukan dalam daftar reports');
                    }
                }, 100);
            }
        });
}

function resolveReport(id){
    if(confirm('Apakah Anda yakin ingin menyelesaikan report ini?')){
        fetch(`/admin/api/reports/${id}/resolve`, {method:'POST', headers:{'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}})
            .then(r=>r.json()).then(()=>{
                const urlParams = new URLSearchParams(window.location.search);
                const highlightCommentId = urlParams.get('highlight');
                loadContentReports();
                loadCommentReports(highlightCommentId);
            });
    }
}

function rejectReport(id){
    if(confirm('Apakah Anda yakin ingin menolak report ini?')){
        fetch(`/admin/api/reports/${id}/reject`, {method:'POST', headers:{'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}})
            .then(r=>r.json()).then(()=>{
                const urlParams = new URLSearchParams(window.location.search);
                const highlightCommentId = urlParams.get('highlight');
                loadContentReports();
                loadCommentReports(highlightCommentId);
            });
    }
}

// Function to show highlight notification
function showHighlightNotification(commentId) {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #dc3545;
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        z-index: 9999;
        font-weight: bold;
        animation: slideIn 0.5s ease-out;
    `;
    notification.innerHTML = `
        <i class="fas fa-flag me-2"></i>
        Komentar ID ${commentId} telah di-highlight!
    `;
    
    document.body.appendChild(notification);
    
    // Remove notification after 5 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.5s ease-in';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 500);
    }, 5000);
}

// Function to show error notification
function showErrorNotification(message) {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #ffc107;
        color: #000;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        z-index: 9999;
        font-weight: bold;
        animation: slideIn 0.5s ease-out;
    `;
    notification.innerHTML = `
        <i class="fas fa-exclamation-triangle me-2"></i>
        ${message}
    `;
    
    document.body.appendChild(notification);
    
    // Remove notification after 5 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.5s ease-in';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 500);
    }, 5000);
}
</script>
@endsection
