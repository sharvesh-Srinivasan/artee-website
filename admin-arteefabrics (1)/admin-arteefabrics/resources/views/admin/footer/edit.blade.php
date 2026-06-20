@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="card">
        <div class="card-body">
            <h2 class="mb-4">Edit Footer and header</h2>
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <form action="{{ route('admin.footer.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('POST')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="company_name" class="form-label">Company Name</label>
                        <input type="text" id="company_name" name="company_name" class="form-control" value="{{ old('company_name', $footer->company_name ?? '') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="site_name" class="form-label">Site Name</label>
                        <input type="text" id="site_name" name="site_name" class="form-control" value="{{ old('site_name', $footer->site_name ?? '') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="site_logo" class="form-label">Site Logo</label>
                        <input type="file" id="site_logo" name="site_logo" class="form-control" accept="image/*">
                        @if(!empty($footer->site_logo))
                            <div class="mt-2">
                                <img src="{{ $footer->site_logo }}" alt="Site Logo" style="max-height: 60px;">
                            </div>
                        @endif
                        <div class="form-text">Upload a logo image (jpeg, png, gif, svg, max 2MB).</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" id="address" name="address" class="form-control" value="{{ old('address', $footer->address ?? '') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $footer->email ?? '') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $footer->phone ?? '') }}">
                    </div>
                </div>
                <hr class="my-4">
                <h5>Social Links</h5>
                @php
                    $social = old('social_links', $footer->social_links ?? []);
                @endphp
                <div class="row">
                    @foreach(['facebook', 'twitter', 'instagram'] as $platform)
                        <div class="col-md-4 mb-3">
                            <label for="social_{{ $platform }}" class="form-label">{{ ucfirst($platform) }}</label>
                            <input type="url" id="social_{{ $platform }}" name="social_links[{{ $platform }}]" class="form-control"
                                   value="{{ $social[$platform] ?? '' }}">
                        </div>
                    @endforeach
                </div>
               
                <hr class="my-4">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="newsletter_text" class="form-label">Newsletter Text</label>
                        <input type="text" id="newsletter_text" name="newsletter_text" class="form-control" value="{{ old('newsletter_text', $footer->newsletter_text ?? '') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="copyright" class="form-label">Copyright</label>
                        <input type="text" id="copyright" name="copyright" class="form-control" value="{{ old('copyright', $footer->copyright ?? '') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="footer_color" class="form-label">Footer Color</label>
                        <div class="input-group">
                            <input
                                type="color"
                                id="footer_color"
                                name="footer_color"
                                class="form-control form-control-color"
                                value="{{ old('footer_color', $footer->footer_color ?? '#ffffff') }}"
                                style="width: 3rem; height: 3rem; padding: 0;"
                                oninput="document.getElementById('footer_color_text').value = this.value"
                            >
                            <input
                                type="text"
                                id="footer_color_text"
                                class="form-control"
                                value="{{ old('footer_color', $footer->footer_color ?? '#ffffff') }}"
                                oninput="document.getElementById('footer_color').value = this.value"
                                maxlength="7"
                                pattern="^#([A-Fa-f0-9]{6})$"
                                placeholder="#ffffff"
                            >
                        </div>
                        <div class="form-text">Pick a color or enter a hex code (e.g., #123ABC).</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="header_color" class="form-label">Header Color</label>
                        <div class="input-group">
                            <input
                                type="color"
                                id="header_color"
                                name="header_color"
                                class="form-control form-control-color"
                                value="{{ old('header_color', $footer->header_color ?? '#ffffff') }}"
                                style="width: 3rem; height: 3rem; padding: 0;"
                                oninput="document.getElementById('header_color_text').value = this.value"
                            >
                            <input
                                type="text"
                                id="header_color_text"
                                class="form-control"
                                value="{{ old('header_color', $footer->header_color ?? '#ffffff') }}"
                                oninput="document.getElementById('header_color').value = this.value"
                                maxlength="7"
                                pattern="^#([A-Fa-f0-9]{6})$"
                                placeholder="#ffffff"
                            >
                        </div>
                        <div class="form-text">Pick a color or enter a hex code (e.g., #123ABC).</div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="map_link" class="form-label">Google Map Link (Get Directions)</label>
                        <input type="url" id="map_link" name="map_link" class="form-control" value="{{ old('map_link', $footer->map_link ?? '') }}" placeholder="https://maps.google.com/...">
                        <div class="form-text">Paste the Google Maps link for your location here.</div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 