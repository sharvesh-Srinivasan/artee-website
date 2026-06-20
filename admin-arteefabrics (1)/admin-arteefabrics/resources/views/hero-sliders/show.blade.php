<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $slider->heading }}</title>
    <meta name="description" content="{{ $slider->subheading }}">
    <meta property="og:title" content="{{ $slider->heading }}">
    <meta property="og:description" content="{{ $slider->subheading }}">
    <meta property="og:image" content="{{ $slider->getImageUrl() }}">
    <meta property="og:url" content="{{ route('hero-sliders.show', $slider->slug) }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                @if($slider->image)
                    <img src="{{ $slider->getImageUrl() }}" alt="{{ $slider->image_alt ?: $slider->heading }}" class="img-fluid">
                @endif
            </div>
            <div class="col-md-6">
                <h1>{{ $slider->heading }}</h1>
                @if($slider->subheading)
                    <p class="lead text-muted">{{ $slider->subheading }}</p>
                @endif
                
                @if($slider->button_text)
                    <button class="btn btn-primary btn-lg">{{ $slider->button_text }}</button>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 