@extends('layouts.app')
@section('title', 'Media Library')

@push('styles')
    {{-- Add Font Awesome CSS --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .media-container {
            background: #f0f0f1;
            min-height: calc(100vh - 100px);
        }

        .media-header {
            background: #fff;
            border-bottom: 1px solid #dcdcde;
            padding: 1rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
            padding: 1rem;
        }

        .media-item {
            background: #fff;
            border: 1px solid #dcdcde;
            border-radius: 4px;
            position: relative;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .media-item:hover {
            border-color: #2271b1;
            box-shadow: 0 0 0 1px #2271b1;
        }

        .media-item.selected {
            border-color: #2271b1;
            box-shadow: 0 0 0 1px #2271b1;
        }

        .media-item-preview {
            position: relative;
            padding-bottom: 100%;
            background: #f0f0f1;
            overflow: hidden;
        }

        .media-item-preview img,
        .media-item-preview video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .media-item-preview .video-indicator {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 2rem;
            text-shadow: 0 0 10px rgba(0,0,0,0.5);
            z-index: 1;
        }

        .media-item-preview .video-duration {
            position: absolute;
            bottom: 8px;
            right: 8px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 0.75rem;
            z-index: 1;
        }

        .media-item-info {
            padding: 0.5rem;
            font-size: 0.8rem;
            border-top: 1px solid #dcdcde;
        }

        .media-item-filename {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 0.25rem;
        }

        .media-item-meta {
            color: #646970;
            font-size: 0.75rem;
        }

        .media-checkbox {
            position: absolute;
            top: 0.5rem;
            left: 0.5rem;
            z-index: 2;
            margin: 0 !important;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .media-item:hover .media-checkbox,
        .media-checkbox:checked {
            opacity: 1;
        }

        .media-actions {
            position: absolute;
            bottom: 0.5rem;
            right: 0.5rem;
            z-index: 2;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .media-item:hover .media-actions {
            opacity: 1;
        }

        .media-filter-bar {
            background: #fff;
            border-bottom: 1px solid #dcdcde;
            padding: 1rem;
        }

        .media-upload-area {
            position: relative;
            border: 2px dashed #c3c4c7;
            border-radius: 4px;
            padding: 2rem;
            text-align: center;
            background: #fff;
            margin-bottom: 1rem;
            transition: all 0.2s ease;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .upload-progress-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 300px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 1050;
            display: none;
        }

        .upload-progress-container.active {
            display: block;
        }

        .upload-progress-header {
            padding: 10px 15px;
            border-bottom: 1px solid #dcdcde;
            background: #f8f9fa;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }

        .upload-progress-body {
            padding: 15px;
            max-height: 300px;
            overflow-y: auto;
        }

        .upload-item {
            background: #f8f9fa;
            border-radius: 4px;
            padding: 10px;
            margin-bottom: 8px;
        }

        .upload-item:last-child {
            margin-bottom: 0;
        }

        .upload-item-name {
            font-size: 0.875rem;
            margin-bottom: 5px;
            color: #444;
        }

        .progress {
            height: 6px;
            margin-bottom: 5px;
            background-color: #e9ecef;
        }

        .progress-bar {
            background-color: #0d6efd;
            transition: width 0.2s ease;
        }

        .upload-item-status {
            font-size: 0.75rem;
            color: #666;
        }

        .upload-item.error {
            background: #fff2f0;
            border: 1px solid #ffccc7;
        }

        .upload-item.success {
            background: #f6ffed;
            border: 1px solid #b7eb8f;
        }

        .bulk-actions-bar {
            background: #fff;
            border-bottom: 1px solid #dcdcde;
            padding: 0.75rem 1rem;
            display: none;
        }

        .bulk-actions-bar.visible {
            display: block;
        }

        /* Responsive adjustments */
        @media (min-width: 768px) {
            .media-grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            }
        }

        @media (min-width: 1200px) {
            .media-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
        }

        .empty-state {
            background: #fff;
            border-radius: 8px;
            padding: 3rem;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
            margin: 2rem 0;
        }

        .empty-state .fas {
            font-size: 4rem;
            color: #6c757d;
        }

        .empty-state h4 {
            font-weight: 600;
            color: #343a40;
        }

        .empty-state p {
            color: #6c757d;
            font-size: 1.1rem;
        }

        .empty-state .btn {
            padding: 0.75rem 2rem;
            font-weight: 500;
        }

        .preview-thumbnail {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .video-preview {
            position: static;
            width: 100%;
            height: 100%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s ease;
        }

        .video-preview:hover .video-overlay {
            background: rgba(0, 0, 0, 0.5);
        }

        .video-overlay .fa-play-circle {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 3rem;
            color: white;
            opacity: 0.8;
            transition: all 0.2s ease;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .video-preview:hover .fa-play-circle {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1.1);
        }

        .video-duration {
            position: absolute;
            bottom: 8px;
            right: 8px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
            z-index: 2;
        }

        .media-item-meta {
            font-size: 0.75rem;
            color: #666;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .media-item-meta .text-muted {
            font-size: 0.5rem;
        }

        .file-type {
            background: #e9ecef;
            padding: 1px 4px;
            border-radius: 3px;
            font-size: 0.7rem;
        }

        /* Pagination Styling */
        .pagination-wrapper {
            background: #fff;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
        }

        .pagination-info {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .pagination {
            margin: 0;
            gap: 0.25rem;
            display: flex;
            align-items: center;
        }

        .page-item {
            margin: 0 2px;
            display: flex;
            align-items: center;
        }

        .page-link {
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            line-height: 1.25rem;
            border-radius: 0.5rem;
            color: #4b5563;
            border: 1px solid #e5e7eb;
            background-color: #fff;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 2.25rem;
            height: 2.25rem;
            padding: 0 0.5rem;
            text-decoration: none !important;
        }

        .page-link:hover {
            background-color: #f3f4f6;
            border-color: #e5e7eb;
            color: #1f2937;
            z-index: 2;
            text-decoration: none !important;
        }

        .page-link:focus {
            text-decoration: none !important;
            box-shadow: none;
            outline: 2px solid #e5e7eb;
            outline-offset: -2px;
        }

        /* Fix SVG arrows */
        .page-link svg {
            width: 1rem;
            height: 1rem;
            vertical-align: middle;
        }

        .pagination-links a {
            text-decoration: none !important;
        }

        .page-item:first-child .page-link svg,
        .page-item:last-child .page-link svg {
            width: 0.875rem;
            height: 0.875rem;
        }

        .page-item.active .page-link {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #fff;
            font-weight: 500;
            text-decoration: none !important;
        }

        .page-item.disabled .page-link {
            color: #9ca3af;
            background-color: #fff;
            border-color: #e5e7eb;
            pointer-events: none;
            text-decoration: none !important;
        }

        @media (max-width: 768px) {
            .pagination-wrapper {
                padding: 1rem;
            }

            .pagination-info {
                text-align: center;
                width: 100%;
                margin-bottom: 0.5rem;
            }

            .d-flex.justify-content-between {
                justify-content: center !important;
            }

            .pagination {
                justify-content: center;
            }

            .page-link {
                min-width: 2rem;
                height: 2rem;
                font-size: 0.813rem;
            }

            .page-item:first-child .page-link svg,
            .page-item:last-child .page-link svg {
                width: 0.75rem;
                height: 0.75rem;
            }
        }

        /* Hide debug info in production */
        .alert-info pre {
            display: none;
        }
    </style>
@endpush

@section('content')
@php
    use Illuminate\Support\Str;
@endphp
<div class="media-container">
    {{-- Bulk Actions Bar --}}
    <div class="bulk-actions-bar" id="bulk-actions-bar">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <span class="fw-semibold text-primary">
                    <i class="fas fa-check-circle me-2"></i>
                    <span id="selected-count">0</span> items selected
                </span>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-primary btn-sm" id="select-all-btn">
                    <i class="fas fa-check-square me-1"></i>Select All
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm" id="deselect-all-btn">
                    <i class="fas fa-square me-1"></i>Deselect All
                </button>
                <button type="button" class="btn btn-danger btn-sm" id="bulk-delete-btn">
                    <i class="fas fa-trash me-1"></i>Delete Selected
                </button>
            </div>
        </div>
    </div>

    {{-- Media Header --}}
    <div class="media-header">
        <h2 class="h4 mb-0">Media Library</h2>
    </div>

    {{-- Upload Area --}}
    <div class="p-3">
        <div class="media-upload-area">
            <form id="media-upload-form" action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <i class="fas fa-cloud-upload-alt fa-2x text-muted"></i>
                    <h5 class="mt-2">Drop files to upload</h5>
                    <p class="text-muted mb-2">or</p>
                </div>
                <input type="file" name="file" accept="image/*,video/*" class="form-control form-control-sm d-none" id="file-input" required>
                <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('file-input').click()">
                    Select Files
                </button>
                <div class="mt-2 small text-muted">
                    Max file size: 100MB<br>
                    Allowed types: Images (JPEG, PNG, GIF, WebP), Videos (MP4, MOV, AVI, WMV)
                </div>
            </form>
        </div>
        <div class="upload-progress-container" id="upload-progress">
            <div class="upload-progress-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">
                        <i class="fas fa-upload me-2"></i>Uploading Files
                    </span>
                    <button type="button" class="btn-close btn-close-sm" onclick="cancelUploads()"></button>
                </div>
            </div>
            <div class="upload-progress-body" id="upload-items">
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="media-filter-bar">
        <form method="GET" action="{{ route('admin.media.index') }}" class="row g-3" id="media-filter-form">
            @csrf
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" id="search" name="search"
                        value="{{ request('search') }}" placeholder="Search media items...">
                </div>
            </div>
            <div class="col-md-2">
                <select class="form-select form-select-sm" id="type" name="type">
                    <option value="">All media types</option>
                    <optgroup label="Images">
                        <option value="image/jpeg" {{ request('type') == 'image/jpeg' ? 'selected' : '' }}>JPEG</option>
                        <option value="image/png" {{ request('type') == 'image/png' ? 'selected' : '' }}>PNG</option>
                        <option value="image/gif" {{ request('type') == 'image/gif' ? 'selected' : '' }}>GIF</option>
                        <option value="image/webp" {{ request('type') == 'image/webp' ? 'selected' : '' }}>WebP</option>
                    </optgroup>
                    <optgroup label="Videos">
                        <option value="video/mp4" {{ request('type') == 'video/mp4' ? 'selected' : '' }}>MP4</option>
                        <option value="video/quicktime" {{ request('type') == 'video/quicktime' ? 'selected' : '' }}>MOV</option>
                        <option value="video/x-msvideo" {{ request('type') == 'video/x-msvideo' ? 'selected' : '' }}>AVI</option>
                        <option value="video/x-ms-wmv" {{ request('type') == 'video/x-ms-wmv' ? 'selected' : '' }}>WMV</option>
                    </optgroup>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control form-control-sm" id="date_from" name="date_from"
                    value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control form-control-sm" id="date_to" name="date_to"
                    value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                    <a href="{{ route('admin.media.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Media Grid --}}
    <div class="media-grid" id="media-list">
        @forelse($media as $item)
            <div class="media-item" data-media-id="{{ $item->id }}">
                <div class="media-item-preview">
                    @php
    $isVideo = Str::startsWith($item->mime_type, 'video/');
    $customProps = $item->custom_properties;
    $url = !empty($customProps['cdn_url']) ? $customProps['cdn_url'] : $item->getUrl();
@endphp

                    @if($isVideo)
                        <div class="video-preview" onclick="showMediaDetails({{ $item->id }})">
                            <video src="{{ $url }}" class="preview-thumbnail"></video>
                            <div class="video-overlay">
                                <i class="fas fa-play-circle"></i>
                                @if(isset($customProps['duration']))
                                    <span class="video-duration">{{ gmdate("i:s", $customProps['duration']) }}</span>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="image-preview" onclick="showMediaDetails({{ $item->id }})">
                            <img src="{{ $url }}" alt="{{ $item->name }}" class="preview-thumbnail">
                        </div>
                    @endif

                    <input type="checkbox" class="form-check-input media-checkbox" value="{{ $item->id }}">
                    <div class="media-actions">
                        <button type="button" class="btn btn-sm btn-danger rounded-circle delete-single-btn"
                            title="Delete" data-bs-toggle="tooltip" data-bs-placement="left"
                            data-media-id="{{ $item->id }}" data-media-name="{{ $item->name }}">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
                <div class="media-item-info">
                    <div class="media-item-filename" title="{{ $item->name }}">
                        {{ $item->name }}
                    </div>
                    <div class="media-item-meta">
                        <span class="file-size">{{ number_format($item->size / 1024, 1) }} KB</span>
                        <span class="text-muted">·</span>
                        <span class="file-type">{{ strtoupper($item->extension) }}</span>
                        <span class="text-muted">·</span>
                        <span class="upload-date">{{ $item->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state" style="grid-column: 1 / -1; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 400px; text-align: center;">
                <i class="fas fa-photo-video fa-4x mb-4 text-muted" style="opacity: 0.3;"></i>
                <h4 class="text-dark mb-2">No media found</h4>
                <p class="text-muted mb-4">Upload images or videos to get started!</p>
            </div>
        @endforelse
    </div>

    {{-- Debug Info --}}
    @php
        $debug = [
            'total' => $media->total(),
            'per_page' => $media->perPage(),
            'current_page' => $media->currentPage(),
            'last_page' => $media->lastPage(),
            'has_pages' => $media->hasPages(),
            'count' => $media->count(),
        ];
    @endphp


    {{-- Pagination --}}
    @if($media->total() > $media->perPage())
        <div class="pagination-wrapper mt-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="pagination-info">
                    <span class="text-secondary">
                        Showing <span class="fw-semibold text-primary">{{ $media->firstItem() ?? 0 }}</span> 
                        to <span class="fw-semibold text-primary">{{ $media->lastItem() ?? 0 }}</span> 
                        of <span class="fw-semibold text-primary">{{ $media->total() }}</span> items
                    </span>
                </div>
                <div class="pagination-links">
                    {{ $media->appends(request()->query())->onEachSide(1)->links('pagination::simple-tailwind') }}
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Media Details Modal --}}
<div class="modal fade" id="mediaDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle me-2"></i>Media Details
                </h5>
                <button type="button" class="btn-close" onclick="closeModal()" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-7">
                        <div id="details-image-container" class="img-fluid rounded shadow-sm"></div>
                        <div class="mt-3">
                            <div class="input-group">
                                <span class="input-group-text bg-light">URL</span>
                                <input type="text" class="form-control" id="media-url" readonly>
                                <button class="btn btn-outline-primary" type="button" onclick="copyToClipboard('media-url')">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                            <div class="mt-2">
                                <div class="input-group">
                                    <span class="input-group-text bg-light">HTML</span>
                                    <input type="text" class="form-control" id="media-html" readonly>
                                    <button class="btn btn-outline-primary" type="button" onclick="copyToClipboard('media-html')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div id="media-details-content"></div>
                        <form id="media-properties-form" class="mt-4">
                            <div class="mb-3">
                                <label class="form-label">Alt Text</label>
                                <input type="text" class="form-control form-control-sm" id="media-alt" name="alt">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Caption</label>
                                <input type="text" class="form-control form-control-sm" id="media-caption" name="caption">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control form-control-sm" id="media-description" name="description" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-save me-1"></i>Update Properties
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // File upload handling
    const uploadForm = document.getElementById('media-upload-form');
    const fileInput = document.getElementById('file-input');
    const uploadProgressContainer = document.getElementById('upload-progress');
    const uploadItems = document.getElementById('upload-items');
    let currentUploads = new Map();

    function createUploadItem(file) {
        const itemId = `upload-${Date.now()}-${file.name}`;
        const item = document.createElement('div');
        item.className = 'upload-item';
        item.innerHTML = `
            <div class="upload-item-name text-truncate">${file.name}</div>
            <div class="progress">
                <div class="progress-bar progress-bar-striped progress-bar-animated" 
                     role="progressbar" style="width: 0%" 
                     id="${itemId}-progress"></div>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <div class="upload-item-status" id="${itemId}-status">0%</div>
                <div class="upload-item-size">${formatFileSize(file.size)}</div>
            </div>
        `;
        uploadItems.appendChild(item);
        return {
            id: itemId,
            element: item,
            progressBar: document.getElementById(`${itemId}-progress`),
            status: document.getElementById(`${itemId}-status`)
        };
    }

    function updateUploadProgress(itemId, progress) {
        const upload = currentUploads.get(itemId);
        if (upload) {
            upload.progressBar.style.width = `${progress}%`;
            upload.status.textContent = `${progress}%`;
        }
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    function handleUpload(files) {
        uploadProgressContainer.classList.add('active');
        uploadItems.innerHTML = '';
        currentUploads.clear();

        Array.from(files).forEach(file => {
            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');

            const uploadItem = createUploadItem(file);
            currentUploads.set(uploadItem.id, uploadItem);

            const xhr = new XMLHttpRequest();
            
            xhr.upload.addEventListener('progress', (e) => {
                if (e.lengthComputable) {
                    const progress = Math.round((e.loaded * 100) / e.total);
                    updateUploadProgress(uploadItem.id, progress);
                }
            });

            xhr.addEventListener('load', () => {
                if (xhr.status === 200) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            handleUploadSuccess(uploadItem);
                            
                            // Remove this item after 1 second
                            setTimeout(() => {
                                uploadItem.element.remove();
                                currentUploads.delete(uploadItem.id);
                                
                                // If no more uploads, hide progress and reload
                                if (currentUploads.size === 0) {
                                    uploadProgressContainer.classList.remove('active');
                                    location.reload();
                                }
                            }, 1000);
                        } else {
                            handleUploadError(uploadItem, response.message || 'Upload failed');
                        }
                    } catch (e) {
                        handleUploadError(uploadItem, 'Invalid server response');
                    }
                } else {
                    handleUploadError(uploadItem, `Upload failed (${xhr.status})`);
                }
            });

            xhr.addEventListener('error', () => {
                handleUploadError(uploadItem, 'Network error');
            });

            xhr.open('POST', uploadForm.action, true);
            xhr.send(formData);
        });
    }

    function handleUploadError(uploadItem, message) {
        uploadItem.element.classList.add('error');
        uploadItem.progressBar.classList.remove('progress-bar-animated', 'progress-bar-striped');
        uploadItem.progressBar.classList.add('bg-danger');
        uploadItem.status.innerHTML = `<span class="text-danger">Error: ${message}</span>`;
    }

    function handleUploadSuccess(uploadItem) {
        uploadItem.element.classList.add('success');
        uploadItem.progressBar.classList.remove('progress-bar-animated', 'progress-bar-striped');
        uploadItem.progressBar.classList.add('bg-success');
        uploadItem.status.innerHTML = '<span class="text-success">Complete</span>';
    }

    function cancelUploads() {
        currentUploads.clear();
        uploadProgressContainer.classList.remove('active');
        uploadItems.innerHTML = '';
    }

    // File input change handler
    fileInput.addEventListener('change', function(e) {
        if (this.files.length > 0) {
            handleUpload(this.files);
        }
    });

    // Drag and drop handling
    const uploadArea = document.querySelector('.media-upload-area');
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults (e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        uploadArea.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, unhighlight, false);
    });

    function highlight(e) {
        uploadArea.classList.add('border-primary', 'bg-light');
    }

    function unhighlight(e) {
        uploadArea.classList.remove('border-primary', 'bg-light');
    }

    uploadArea.addEventListener('drop', function(e) {
        const dt = e.dataTransfer;
        const files = dt.files;

        if (files.length > 0) {
            handleUpload(files);
        }
    }, false);

    // Media upload form
    document.getElementById('media-upload-form').onsubmit = function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        var btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Uploading...';

        fetch(this.action, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: formData
        }).then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-success alert-dismissible fade show';
                    alertDiv.innerHTML = `
                            <i class="fas fa-check-circle me-2"></i>${data.message || 'File uploaded successfully!'}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        `;
                    document.querySelector('.media-container').insertBefore(alertDiv, document.getElementById('media-list'));

                    // Reset form and reload page
                    this.reset();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    throw new Error(data.message || 'Upload failed');
                }
            }).catch(error => {
                console.error('Upload error:', error);

                // Show error message
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger alert-dismissible fade show';
                alertDiv.innerHTML = `
                        <i class="fas fa-exclamation-triangle me-2"></i>${error.message || 'Upload failed. Please try again.'}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                document.querySelector('.media-container').insertBefore(alertDiv, document.getElementById('media-list'));
            }).finally(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-upload me-1"></i>Upload Image';
            });
    };

    // Track selected media items
    const selectedMedia = new Set();

    // Helper function to show alerts
    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.querySelector('.media-container').insertBefore(alertDiv, document.getElementById('media-list'));

        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }

    // Update bulk actions bar visibility and counter
    function updateBulkActionsBar() {
        const bulkBar = document.getElementById('bulk-actions-bar');
        const selectedCount = document.getElementById('selected-count');
        
        if (selectedMedia.size > 0) {
            bulkBar.style.display = 'block'; // Changed from remove('d-none')
            selectedCount.textContent = selectedMedia.size;
        } else {
            bulkBar.style.display = 'none'; // Changed from add('d-none')
        }
    }

    // Handle checkbox changes
    document.addEventListener('change', function(e) {
        if (e.target.matches('.media-checkbox')) {
            if (e.target.checked) {
                selectedMedia.add(e.target.value);
            } else {
                selectedMedia.delete(e.target.value);
            }
            updateBulkActionsBar();
        }
    });

    // Select/Deselect all
    document.getElementById('select-all-btn').addEventListener('click', function() {
        document.querySelectorAll('.media-checkbox').forEach(checkbox => {
            checkbox.checked = true;
            selectedMedia.add(checkbox.value);
        });
        updateBulkActionsBar();
    });

    document.getElementById('deselect-all-btn').addEventListener('click', function() {
        document.querySelectorAll('.media-checkbox').forEach(checkbox => {
            checkbox.checked = false;
            selectedMedia.delete(checkbox.value);
        });
        updateBulkActionsBar();
    });

    // Bulk delete button
    document.getElementById('bulk-delete-btn').addEventListener('click', function() {
        if (selectedMedia.size === 0) {
            showAlert('warning', 'Please select at least one item to delete');
            return;
        }

        if (!confirm(`Are you sure you want to delete ${selectedMedia.size} media items? This action cannot be undone.`)) {
            return;
        }

        const mediaIds = Array.from(selectedMedia);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Show loading state
        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Deleting...';

        fetch('/admin/media/bulk-delete', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ media_ids: mediaIds })
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(data => {
                    throw new Error(data.message || 'Network response was not ok');
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Remove deleted items from DOM
                mediaIds.forEach(id => {
                    const element = document.querySelector(`[data-media-id="${id}"]`);
                    if (element) {
                        element.remove();
                    }
                });

                // Clear selection
                selectedMedia.clear();
                updateBulkActionsBar();

                // Show success message
                showAlert('success', data.message || `Successfully deleted ${mediaIds.length} items`);

                // If no items left, show empty state
                if (document.querySelectorAll('[data-media-id]').length === 0) {
                    const emptyState = `
                        <div class="col-12 text-center text-muted py-5">
                            <i class="fas fa-images fa-3x mb-3"></i>
                            <h5>No media found</h5>
                            <p class="text-muted">Upload images to get started!</p>
                        </div>
                    `;
                    document.getElementById('media-list').innerHTML = emptyState;
                }
            } else {
                throw new Error(data.message || 'Failed to delete media items');
            }
        })
        .catch(error => {
            console.error('Bulk delete error:', error);
            showAlert('danger', error.message || 'Error deleting media items. Please try again.');
        })
        .finally(() => {
            // Reset button state
            this.disabled = false;
            this.innerHTML = '<i class="fas fa-trash me-1"></i>Delete Selected';
        });
    });

    // Single delete buttons
    document.addEventListener('click', function(e) {
        const deleteBtn = e.target.closest('.delete-single-btn');
        if (!deleteBtn) return;
        
        e.preventDefault();
        const mediaId = deleteBtn.dataset.mediaId;
        const mediaName = deleteBtn.dataset.mediaName;

        if (!confirm(`Are you sure you want to delete "${mediaName}"? This action cannot be undone.`)) {
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        fetch(`/admin/media/${mediaId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(data => {
                    throw new Error(data.message || 'Network response was not ok');
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Remove item from DOM
                const element = document.querySelector(`[data-media-id="${mediaId}"]`);
                if (element) {
                    element.remove();
                }

                // Remove from selection if selected
                selectedMedia.delete(mediaId.toString());
                updateBulkActionsBar();

                // Show success message
                showAlert('success', data.message || 'Media deleted successfully');
            } else {
                throw new Error(data.message || 'Failed to delete media');
            }
        })
        .catch(error => {
            console.error('Delete error:', error);
            showAlert('danger', error.message || 'Error deleting media item. Please try again.');
        });
    });

    // Copy to clipboard function
    function copyToClipboard(elementId) {
        const element = document.getElementById(elementId);
        element.select();
        document.execCommand('copy');

        // Show tooltip
        const button = element.nextElementSibling;
        const originalTitle = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check"></i>';
        setTimeout(() => {
            button.innerHTML = originalTitle;
        }, 1000);
    }

    // Function to format duration
    function formatDuration(seconds) {
        if (!seconds) return '0:00';
        seconds = parseFloat(seconds);
        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        const remainingSeconds = Math.floor(seconds % 60);
        
        if (hours > 0) {
            return `${hours}:${minutes.toString().padStart(2, '0')}:${remainingSeconds.toString().padStart(2, '0')}`;
        }
        return `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`;
    }

    // Media details modal
    function showMediaDetails(mediaId) {
        fetch(`/admin/media/${mediaId}/details`)
            .then(response => response.json())
            .then(data => {
                // Update modal content
                const previewContainer = document.getElementById('details-image-container');
                if (data.mime_type.startsWith('video/')) {
                    previewContainer.innerHTML = `
                        <video src="${data.url}" controls class="img-fluid rounded shadow-sm"></video>
                    `;
                } else {
                    previewContainer.innerHTML = `
                        <img src="${data.url}" alt="${data.name}" class="img-fluid rounded shadow-sm">
                    `;
                }

                // Update URL input
                document.getElementById('media-url').value = data.url;

                // Update form fields
                const altText = data.custom_properties?.alt || '';
                document.getElementById('media-alt').value = altText;
                document.getElementById('media-caption').value = data.custom_properties?.caption || '';
                document.getElementById('media-description').value = data.custom_properties?.description || '';

                // Update HTML input
                updateHtmlField(data.url, altText || data.name, data.mime_type);

                // Add event listener for alt text changes
                document.getElementById('media-alt').addEventListener('input', function(e) {
                    updateHtmlField(data.url, e.target.value || data.name, data.mime_type);
                });

                // Update details content with additional video information if available
                const detailsContent = document.getElementById('media-details-content');
                let additionalInfo = '';
                if (data.mime_type.startsWith('video/')) {
                    const duration = data.custom_properties?.duration;
                    if (duration) {
                        additionalInfo = `<tr><td class="fw-semibold">Duration:</td><td>${formatDuration(duration)}</td></tr>`;
                    }
                }

                detailsContent.innerHTML = `
                    <div class="mb-3">
                        <h6 class="fw-bold text-primary">File Information</h6>
                        <table class="table table-sm">
                            <tr><td class="fw-semibold">ID:</td><td>${data.id}</td></tr>
                            <tr><td class="fw-semibold">Name:</td><td>${data.name}</td></tr>
                            <tr><td class="fw-semibold">File:</td><td>${data.file_name}</td></tr>
                            <tr><td class="fw-semibold">Type:</td><td>${data.mime_type}</td></tr>
                            <tr><td class="fw-semibold">Size:</td><td>${data.size_human}</td></tr>
                            ${data.dimensions ? `<tr><td class="fw-semibold">Dimensions:</td><td>${data.dimensions}</td></tr>` : ''}
                            ${additionalInfo}
                            <tr><td class="fw-semibold">Uploaded:</td><td>${data.created_at}</td></tr>
                        </table>
                    </div>
                `;

                // Set current media ID for form submission
                document.getElementById('media-properties-form').dataset.mediaId = mediaId;

                // Show modal
                new bootstrap.Modal(document.getElementById('mediaDetailsModal')).show();
            })
            .catch(error => {
                console.error('Error loading media details:', error);
                alert('Error loading media details. Please try again.');
            });
    }

    // Function to update HTML field
    function updateHtmlField(url, altText, type) {
        const htmlField = document.getElementById('media-html');
        if (type && type.startsWith('video/')) {
            htmlField.value = `<video src="${url}" controls${altText ? ` title="${altText.replace(/"/g, '&quot;')}"` : ''}></video>`;
        } else {
            htmlField.value = `<img src="${url}" alt="${altText.replace(/"/g, '&quot;')}" />`;
        }
    }

    // Media properties form
    document.getElementById('media-properties-form').addEventListener('submit', function (e) {
        e.preventDefault();

        const mediaId = this.dataset.mediaId;
        const formData = new FormData(this);
        const altText = formData.get('alt');

        fetch(`/admin/media/${mediaId}/properties`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(Object.fromEntries(formData))
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update HTML field with new alt text
                    const url = document.getElementById('media-url').value;
                    updateHtmlField(url, altText || document.getElementById('details-image').alt);

                    // Show success message in modal
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-success alert-dismissible fade show';
                    alertDiv.innerHTML = `
                        <i class="fas fa-check-circle me-2"></i>${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    this.parentNode.insertBefore(alertDiv, this);

                    // Auto-remove alert after 3 seconds
                    setTimeout(() => alertDiv.remove(), 3000);
                }
            })
            .catch(error => {
                console.error('Error updating properties:', error);
                alert('Error updating media properties. Please try again.');
            });
    });

    // Add this to handle pagination with filters
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('media-filter-form');
        
        if (filterForm) {
            filterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const params = new URLSearchParams(formData);
                window.location.href = `${this.action}?${params.toString()}`;
            });
        }
    });

function closeModal() {
    const modalElement = document.getElementById('mediaDetailsModal');
    const backdropElement = document.querySelector('.modal-backdrop');

    // Hide the modal
    modalElement.style.display = 'none';

    // Remove the backdrop
    if (backdropElement) {
        backdropElement.remove();
    }
}

</script>
@endpush