<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category->name }}</title>
    <meta name="description" content="Browse products in {{ $category->name }} category">
    <meta property="og:title" content="{{ $category->name }}">
    <meta property="og:description" content="Browse products in {{ $category->name }} category">
    <meta property="og:image" content="{{ $category->getImageUrl() }}">
    <meta property="og:url" content="{{ route('categories.show', $category->slug) }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col-md-4">
                @if($category->image)
                    <img src="{{ $category->getImageUrl() }}" alt="{{ $category->image_alt ?: $category->name }}" class="img-fluid">
                @endif
            </div>
            <div class="col-md-8">
                <h1>{{ $category->name }}</h1>
                <p class="text-muted">Browse our collection of {{ $category->name }} products</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <h2>Products in this category</h2>
                @if($category->products->count() > 0)
                    <div class="row">
                        @foreach($category->products as $product)
                            <div class="col-md-4 mb-4">
                                <div class="card">
                                    <img src="{{ $product->getImageUrl() }}" class="card-img-top" alt="{{ $product->img_src_alt ?: $product->title }}">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $product->title }}</h5>
                                        <p class="card-text">{{ $product->small_description }}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="h5 text-primary">${{ number_format($product->price, 2) }}</span>
                                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">No products found in this category.</p>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 