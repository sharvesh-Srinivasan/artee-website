<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->title }}</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }

        /* Admin Bar */
        .admin-bar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .admin-bar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-bar-left h1 {
            font-size: 18px;
            font-weight: 600;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-published {
            background: #27ae60;
            color: white;
        }

        .status-draft {
            background: #f39c12;
            color: white;
        }

        .admin-bar-right {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .btn-white {
            background: white;
            color: #667eea;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        /* Page Content */
        .page-content {
            background: white;
            min-height: calc(100vh - 50px);
        }

        /* Injected CSS from editor */
        {!! $page->content['css'] ?? '' !!}
    </style>
</head>
<body>
    <!-- Admin Bar -->
    <div class="admin-bar">
        <div class="admin-bar-left">
            <h1>📄 {{ $page->title }}</h1>
            <span class="status-badge {{ $page->is_published ? 'status-published' : 'status-draft' }}">
                {{ $page->is_published ? '✓ Published' : '⏳ Draft' }}
            </span>
        </div>
        <div class="admin-bar-right">
            <a href="{{ route('page-builder.index') }}" class="btn btn-white">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <a href="{{ route('page-builder.edit', $page->id) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
            <button onclick="deletePage({{ $page->id }})" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete
            </button>
        </div>
    </div>

    <!-- Page Content -->
    <div class="page-content">
        {!! $page->content['html'] ?? '<p>No content available</p>' !!}
    </div>

    <!-- Delete Confirmation Script -->
    <script>
        function deletePage(pageId) {
            if (confirm('⚠️ Are you sure you want to delete this page?\n\nThis action cannot be undone!')) {
                fetch(`/admin/page-builder/delete/${pageId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ ' + data.message);
                        window.location.href = '{{ route('page-builder.index') }}';
                    } else {
                        alert('❌ Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ Failed to delete page!');
                });
            }
        }
    </script>
</body>
</html>