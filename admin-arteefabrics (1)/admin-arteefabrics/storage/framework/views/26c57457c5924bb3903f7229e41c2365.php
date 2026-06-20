<?php
    $previewSelector = $previewSelector ?? '#image-preview';
    $inputSelector = $inputSelector ?? '#media-library-image';
?>
<!-- Media Library Modal -->
<div class="modal fade" id="mediaLibraryModal" tabindex="-1" aria-labelledby="mediaLibraryModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header bg-gradient-primary text-white rounded-top-4 p-4 d-flex align-items-center justify-content-between"
                style="background: linear-gradient(120deg, #1976d2 0%, #21cbf3 100%) !important;">
                <h5 class="modal-title fw-bold mb-0" id="mediaLibraryModalLabel"><i class="fas fa-images me-2"></i>Media
                    Library</h5>
                <button type="button"
                    class="btn btn-light btn-sm rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                    data-bs-dismiss="modal" aria-label="Close" style="width: 36px; height: 36px;"><i
                        class="fas fa-times"></i></button>
            </div>
            <div class="modal-body p-4">
                
                <div class="mb-3 border-bottom pb-3">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="modal-search"
                                    placeholder="Search by filename...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select form-select-sm" id="modal-type-filter">
                                <option value="image/">Images Only</option>
                                <option value="image/jpeg">JPEG</option>
                                <option value="image/png">PNG</option>
                                <option value="image/gif">GIF</option>
                                <option value="image/webp">WebP</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-sm btn-outline-secondary w-100" id="modal-clear-filters">
                                <i class="fas fa-times me-1"></i>Clear
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mb-3 border-bottom pb-2 d-flex align-items-center justify-content-between">
                    <span class="fw-semibold text-secondary">Select an image to use</span>
                    <small class="text-muted" id="modal-results-count"></small>
                </div>
                <div id="media-library-grid" class="row g-4">
                    <!-- Images will be loaded here via AJAX -->
                </div>
                <div id="media-library-pagination" class="d-flex justify-content-center mt-4"></div>
                <div id="media-library-loading" class="text-center py-3 d-none">
                    <div class="spinner-border text-primary" role="status"><span
                            class="visually-hidden">Loading...</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <style>
        /* Scoped styles for the media modal */
        #mediaLibraryModal .modal-content {
            border-radius: 1.5rem;
            box-shadow: 0 1.5rem 2.5rem rgba(33, 203, 243, 0.13) !important;
        }

        #mediaLibraryModal .modal-header {
            border-top-left-radius: 1.5rem;
            border-top-right-radius: 1.5rem;
            border-bottom: none;
        }

        #mediaLibraryModal .modal-title {
            font-size: 1.4rem;
            letter-spacing: -1px;
        }

        .media-modal-thumb-wrapper {
            transition: box-shadow .2s, transform .2s;
            border: 2px solid transparent;
        }

        .media-modal-thumb-wrapper:hover,
        .media-modal-thumb-wrapper.selected {
            box-shadow: 0 0.5rem 1.5rem rgba(25, 118, 210, 0.13) !important;
            border-color: #21cbf3;
            transform: translateY(-4px) scale(1.04);
        }

        .media-modal-thumb-wrapper.selected .media-thumb-overlay {
            display: block !important;
            background: rgba(33, 203, 243, 0.22);
        }

        .media-modal-thumb-wrapper .media-thumb-overlay {
            pointer-events: none;
            z-index: 2;
        }

        #mediaLibraryModal .btn-close {
            background: none;
            border: none;
            font-size: 1.2rem;
            color: #1976d2;
        }
    </style>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            let mediaPage = 1;
            let mediaLastPage = false;
            let mediaLoading = false;
            let currentPreviewSelector = '#image-preview';
            let currentInputSelector = '#media-library-image';
            let searchQuery = '';
            let typeFilter = '';

            const grid = document.getElementById('media-library-grid');
            const pagination = document.getElementById('media-library-pagination');
            const loading = document.getElementById('media-library-loading');
            const resultsCount = document.getElementById('modal-results-count');
            const modalElement = document.getElementById('mediaLibraryModal');

            // Search and filter controls
            const searchInput = document.getElementById('modal-search');
            const typeSelect = document.getElementById('modal-type-filter');
            const clearBtn = document.getElementById('modal-clear-filters');

            // Initialize Bootstrap modal
            const mediaModal = new bootstrap.Modal(modalElement);

            // Debounced search function
            let searchTimeout;
            function debounceSearch() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    searchQuery = searchInput.value;
                    resetAndLoad();
                }, 500);
            }

            // Reset pagination and load first page
            function resetAndLoad() {
                grid.innerHTML = '';
                pagination.innerHTML = '';
                mediaPage = 1;
                mediaLastPage = false;
                loadMediaPage(1, true);
            }

            // Event listeners for search and filter
            if (searchInput) {
                searchInput.addEventListener('input', debounceSearch);
            }

            if (typeSelect) {
                typeSelect.addEventListener('change', function () {
                    typeFilter = this.value;
                    resetAndLoad();
                });
            }

            if (clearBtn) {
                clearBtn.addEventListener('click', function () {
                    searchInput.value = '';
                    typeSelect.value = '';
                    searchQuery = '';
                    typeFilter = '';
                    resetAndLoad();
                });
            }

            // Update selectors when modal is opened
            modalElement.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                if (button) {
                    currentPreviewSelector = button.getAttribute('data-preview-selector') || '#image-preview';
                    currentInputSelector = button.getAttribute('data-input-selector') || '#media-library-image';
                }
            });

            function renderMediaItems(items) {
                if (!items || items.length === 0) {
                    grid.innerHTML = '<div class="col-12 text-center text-muted"><i class="fas fa-images me-2"></i>No images found in media library</div>';
                    return;
                }

                items.forEach(item => {
                    const col = document.createElement('div');
                    col.className = 'col-6 col-sm-4 col-md-3 col-lg-2';
                    col.innerHTML = `
                <div class="media-modal-thumb-wrapper position-relative rounded-3 overflow-hidden shadow-sm h-100 d-flex align-items-center justify-content-center bg-light" 
                    style="min-height:120px; cursor:pointer; transition:box-shadow .2s, transform .2s;" 
                    data-bs-toggle="tooltip" 
                    data-bs-title="Select this image"
                    data-media-id="${item.id}">
                    <img src="${item.url}" 
                        class="img-fluid media-library-image" 
                        data-url="${item.url}"
                        data-id="${item.id}"
                        data-mime-type="${item.mime_type}"
                        alt="${item.name}" 
                        style="object-fit:cover; width:100%; height:120px; border-radius:.5rem; transition:transform .2s, box-shadow .2s;">
                    <span class="media-thumb-overlay position-absolute top-0 start-0 w-100 h-100 d-none" 
                        style="background:rgba(33,203,243,0.18); border-radius:.5rem;">
                    </span>
                </div>
            `;
                    grid.appendChild(col);
                });
                // Re-init tooltips
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
                // Selection handler
                document.querySelectorAll('.media-modal-thumb-wrapper').forEach(function (wrapper) {
                    wrapper.addEventListener('click', function (event) {
                        // Prevent any default behavior
                        event.preventDefault();

                        // Remove selected class from all wrappers
                        document.querySelectorAll('.media-modal-thumb-wrapper').forEach(function (w) {
                            w.classList.remove('selected');
                        });

                        // Add selected class to clicked wrapper
                        this.classList.add('selected');

                        const img = this.querySelector('.media-library-image');
                        const mediaId = img.getAttribute('data-id');
                        const url = img.getAttribute('data-url');
                        const mimeType = img.getAttribute('data-mime-type');

                        // Dispatch the mediaSelected event
                        const mediaEvent = new CustomEvent('mediaSelected', {
                            detail: {
                                id: parseInt(mediaId), // Convert to integer
                                url: url,
                                mimeType: mimeType,
                                forEditor: document.querySelector('[data-for-editor="true"]')?.contains(event.target) || false,
                                previewSelector: currentPreviewSelector,
                                inputSelector: currentInputSelector
                            }
                        });
                        document.dispatchEvent(mediaEvent);

                        // Get the modal instance and hide it
                        const modalInstance = bootstrap.Modal.getInstance(modalElement);
                        if (modalInstance) {
                            modalInstance.hide();
                        }

                        // Clean up modal effects
                        setTimeout(() => {
                            const backdrop = document.querySelector('.modal-backdrop');
                            if (backdrop) backdrop.remove();
                            document.body.classList.remove('modal-open');
                            document.body.style.removeProperty('overflow');
                            document.body.style.removeProperty('padding-right');
                        }, 300);
                    });
                });
            }
function renderPagination(current, last) {
    if (last <= 1) {
        pagination.innerHTML = '';
        return;
    }
    let html = '<ul class="pagination">';
    if (current > 1) {
        html += `<li class="page-item"><a class="page-link" href="#" data-page="${current - 1}">&laquo;</a></li>`;
    }
    
    // First page
    html += `<li class="page-item${current === 1 ? ' active' : ''}"><a class="page-link" href="#" data-page="1">1</a></li>`;
    
    // Ellipsis if needed
    if (current > 3) {
        html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
    }
    
    // Pages around current page
    let startPage = Math.max(2, current - 1);
    let endPage = Math.min(last - 1, current + 1);
    
    for (let i = startPage; i <= endPage; i++) {
        html += `<li class="page-item${i === current ? ' active' : ''}"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
    }
    
    // Ellipsis if needed
    if (current < last - 2) {
        html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
    }
    
    // Last page
    if (last > 1) {
        html += `<li class="page-item${current === last ? ' active' : ''}"><a class="page-link" href="#" data-page="${last}">${last}</a></li>`;
    }
    
    if (current < last) {
        html += `<li class="page-item"><a class="page-link" href="#" data-page="${current + 1}">&raquo;</a></li>`;
    }
    html += '</ul>';
    pagination.innerHTML = html;
    pagination.querySelectorAll('a[data-page]').forEach(a => {
        a.addEventListener('click', function (e) {
            e.preventDefault();
            mediaPage = parseInt(this.getAttribute('data-page'));
            grid.innerHTML = '';
            loadMediaPage(mediaPage, true);
        });
    });
}
            function loadMediaPage(page = 1, reset = false) {
                if (mediaLoading) return;
                mediaLoading = true;
                loading.classList.remove('d-none');

                console.log('Loading media page:', page);

                // Get CSRF token from meta tag
                const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                if (!csrfMeta) {
                    console.error('CSRF token meta tag not found');
                    grid.innerHTML = '<div class="col-12 text-center text-danger"><i class="fas fa-exclamation-triangle me-2"></i>CSRF token not found. Please refresh the page.</div>';
                    loading.classList.add('d-none');
                    mediaLoading = false;
                    return;
                }

                const token = csrfMeta.getAttribute('content');
                console.log('CSRF token found:', token ? 'Yes' : 'No');

                // Build query parameters
                const params = new URLSearchParams();
                params.append('page', page);
                if (searchQuery) params.append('search', searchQuery);
                if (typeFilter) params.append('type', typeFilter);

                fetch(`/admin/media/ajax?${params.toString()}`, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'include'
                })
                    .then(res => {
                        console.log('Response status:', res.status);
                        console.log('Response headers:', res.headers);
                        if (!res.ok) {
                            if (res.status === 401) {
                                throw new Error('Authentication required. Please log in again.');
                            } else if (res.status === 403) {
                                throw new Error('Access denied. You may not have permission to access media.');
                            } else if (res.status === 404) {
                                throw new Error('Media endpoint not found. Please check the route configuration.');
                            } else {
                                throw new Error(`Server error: ${res.status}`);
                            }
                        }
                        return res.json();
                    })
                    .then(data => {
                        console.log('Media data received:', data);
                        if (reset) grid.innerHTML = '';
                        if (data && data.data) {
                            renderMediaItems(data.data);
                            renderPagination(data.current_page, data.last_page);
                            mediaLastPage = data.current_page >= data.last_page;

                            // Update results count
                            if (resultsCount) {
                                const total = data.total || 0;
                                const showing = data.data.length || 0;
                                const start = showing > 0 ? ((data.current_page - 1) * data.per_page) + 1 : 0;
                                const end = Math.min(start + showing - 1, total);
                                resultsCount.textContent = `Showing ${start}-${end} of ${total} results`;
                            }
                        } else {
                            grid.innerHTML = '<div class="col-12 text-center text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Invalid response format from server.</div>';
                        }
                        mediaLoading = false;
                        loading.classList.add('d-none');
                    })
                    .catch(error => {
                        console.error('Error loading media:', error);
                        loading.classList.add('d-none');
                        mediaLoading = false;
                        // Show error message
                        grid.innerHTML = `<div class="col-12 text-center text-danger"><i class="fas fa-exclamation-triangle me-2"></i>${error.message || 'Failed to load media. Please try again.'}</div>`;
                    });
            }
            // Load media when modal is shown
            modalElement.addEventListener('shown.bs.modal', function () {
                // Reset filters
                searchInput.value = '';
                typeSelect.value = '';
                searchQuery = '';
                typeFilter = '';

                grid.innerHTML = '';
                pagination.innerHTML = '';
                mediaPage = 1;
                mediaLastPage = false;
                loadMediaPage(1, true);
            });
            // Infinite scroll (bottom scroll)
            modalElement.querySelector('.modal-body').addEventListener('scroll', function () {
                const el = this;
                if (!mediaLastPage && !mediaLoading && el.scrollTop + el.clientHeight >= el.scrollHeight - 60) {
                    mediaPage++;
                    loadMediaPage(mediaPage);
                }
            });
        });
    </script>
    <script>
        // When a media item is selected
        function selectMedia(mediaId, url, mimeType) {
            const event = new CustomEvent('mediaSelected', {
                detail: {
                    id: mediaId,         // Make sure this is the numeric ID from the database
                    url: url,            // The CDN/public URL of the image
                    mimeType: mimeType,  // The mime type for validation
                    forEditor: document.querySelector('[data-for-editor="true"]')?.contains(event.target) || false,
                    previewSelector: event.target.closest('[data-preview-selector]')?.dataset.previewSelector,
                    inputSelector: event.target.closest('[data-input-selector]')?.dataset.inputSelector
                }
            });
            document.dispatchEvent(event);

            // Close the modal
            bootstrap.Modal.getInstance(document.getElementById('mediaLibraryModal')).hide();
        }
    </script>
<?php $__env->stopPush(); ?><?php /**PATH D:\p\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/components/media-library-modal.blade.php ENDPATH**/ ?>