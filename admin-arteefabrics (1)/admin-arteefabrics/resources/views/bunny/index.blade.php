@include('header')

<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col">
            <h1 class="h3">BuunyCDN</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">BuunyCDN</li>
                </ol>
            </nav>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="row">
        <div class="col-md-8 offset-md-2">



            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Save BuunyCDN</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.bunny.save') }}" method="POST">
                        @csrf

                        <div class="row">

                            <div class="col-md-6 col-12 mb-3">
                                <label for="storage_zone" class="form-label">Storage zone</label>
                                <input type="text" class="form-control" id="storage_zone" name="storage_zone"
                                    value="{{ old('storage_zone', optional($bunny)->storage_zone) }}" required>
                                @error('storage_zone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 col-12 mb-3">
                                <label for="storage_password" class="form-label">Storage password</label>
                                <input type="text" class="form-control" id="storage_password" name="storage_password"
                                    value="{{ old('storage_password', optional($bunny)->storage_password) }}" required>
                                @error('storage_password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 col-12 mb-3">
                                <label for="storage_region" class="form-label">Storage region</label>
                                <input type="text" class="form-control" id="storage_region" name="storage_region"
                                    value="{{ old('storage_region', optional($bunny)->storage_region) }}" required>
                                @error('storage_region')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 col-12 mb-3">
                                <label for="cdn_url" class="form-label">CDN URL</label>
                                <input type="text" class="form-control" id="cdn_url" name="cdn_url"
                                    value="{{ old('cdn_url', optional($bunny)->cdn_url) }}" required>
                                @error('cdn_url')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



@include('footer')