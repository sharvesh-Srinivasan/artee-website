<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->title }}</title>
    <meta name="description" content="{{ $product->small_description }}">
    <meta property="og:title" content="{{ $product->title }}">
    <meta property="og:description" content="{{ $product->small_description }}">
    <meta property="og:image" content="{{ $product->getImageUrl() }}">
    <meta property="og:url" content="{{ route('products.show', $product->slug) }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <img src="{{ $product->getImageUrl() }}" alt="{{ $product->img_src_alt ?: $product->title }}" class="img-fluid">
            </div>
            <div class="col-md-6">
                <h1>{{ $product->title }}</h1>
                <p class="text-muted">{{ $product->small_description }}</p>
                
                <div class="mb-3">
                    <span class="h3 text-primary">${{ number_format($product->price, 2) }}</span>
                    @if($product->old_price)
                        <span class="text-muted text-decoration-line-through ms-2">${{ number_format($product->old_price, 2) }}</span>
                    @endif
                </div>

                @if($product->big_description)
                    <div class="mb-3">
                        <h5>Description</h5>
                        <p>{{ $product->big_description }}</p>
                    </div>
                @endif

                <div class="mb-3">
                    <strong>SKU:</strong> {{ $product->sku }}<br>
                    <strong>Stock:</strong> {{ $product->stock }}<br>
                    @if($product->category)
                        <strong>Category:</strong> {{ $product->category->name }}
                    @endif
                </div>

                @if($product->colors)
                    <div class="mb-3">
                        <strong>Colors:</strong>
                        @foreach($product->colors as $color)
                            <span class="badge bg-secondary me-1">{{ $color }}</span>
                        @endforeach
                    </div>
                @endif

                @if($product->sizes)
                    <div class="mb-3">
                        <strong>Sizes:</strong>
                        @foreach($product->sizes as $size)
                            <span class="badge bg-info me-1">{{ $size }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 