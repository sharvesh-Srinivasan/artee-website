@extends('layouts.app')

@section('title', 'Footer Menu Management')

@section('content')
<div class="container-fluid my-5">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Page Management</h3>
                    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary ms-auto">
                        <i class="bi bi-plus"></i>
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        {!! $dataTable->table(['class' => 'table table-bordered table-striped'], true) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
@endpush
@push('script')
    <script>
        function deletePage(pageId) {
            if (confirm('Are you sure you want to delete this page?')) {
                var token = "{{ csrf_token() }}";
                $.ajax({
                    url: '/admin/pages/' + pageId,
                    type: 'DELETE',
                    data: {
                        _token: token
                    },
                    success: function(result) {
                        if (result.success) {
                            alert(result.message);
                            location.reload();
                        } else {
                            alert(result.message);
                        }
                    }
                });
            }
        }
    </script>
@endpush