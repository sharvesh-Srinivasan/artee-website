@extends('layouts.app')
@section('title', 'Create Blog Post')
@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col">
            <h1 class="h3">Create Blog Post</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.bannercollection.index') }}">Banner Collection</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create</li>
                </ol>
            </nav>
        </div>
    </div>
    <form action="@if($bannerCollection) {{ route('admin.bannercollection.store', $bannerCollection->id) }} @else {{ route('admin.bannercollection.store') }} @endif" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title">Create Banner Collection</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group my-3">
                            <label for="title">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ $bannerCollection->title ?? '' }}">
                            @error('title')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group my-3">
                            <label for="title">description</label>
                            <input type="text" name="description" class="form-control" value="{{ $bannerCollection->description ?? '' }}">
                            @error('description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group my-3">
                            <label for="title">left image</label>
                            <input type="file" name="left_image" class="form-control" value="{{ $bannerCollection->left_image ?? '' }}">
                            <img src="{{ url($bannerCollection->left_image) }}" alt="Left Image" class="img-fluid" width="100" height="100">
                            @error('left_image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group my-3">
                            <label for="title">right image</label>
                            <input type="file" name="right_image" class="form-control" value="{{ $bannerCollection->right_image ?? '' }}">
                            <img src="{{ url($bannerCollection->right_image) }}" alt="Right Image" class="img-fluid" width="100" height="100">
                            @error('right_image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group my-3">
                            <label for="title">right image title</label>
                            <input type="text" name="right_image_title" class="form-control" value="{{ $bannerCollection->right_image_title ?? '' }}">
                            <textarea name="right_image_title" class="form-control" >
                                {{ $bannerCollection->right_image_title ?? '' }}
                            </textarea>
                            @error('right_image_title')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group my-3">
                            <label for="title">right image description</label>
                            <input type="text" name="right_image_description" class="form-control" value="{{ $bannerCollection->right_image_description ?? '' }}">
                            @error('right_image_description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group my-3">
                            <button type="submit" class="btn btn-primary">Create</button>
                        </div>
</div>
                        
                    </div>
            </div>
        </div>
    </form>
</div>
@endsection
