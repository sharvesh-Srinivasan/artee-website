@extends('layouts.app')
@section('title', 'Banner Collection')
@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col">
            <h1 class="h3">Banner Collection</h1>
        </div>
        <div class="col-auto">
            <!-- @can('create blog posts') -->
            <a href="{{ route('admin.bannercollection.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Create Banner
            </a>
            <!-- @endcan -->

            <a href="{{ route('admin.bannercollection.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Create Banner
            </a>
        </div>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card shadow-sm">

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Left Image</th>
                    <th>Right Image</th>
                    <th>Right Image Title</th>
                    <th>Right Image Description</th>
                    <th>Action</th>
                </tr>
            </thead>
          
            <tbody>
                <tr>
                    <td>{{ $bannerCollections->title }}</td>
                    <td>{{ $bannerCollections->description }}</td>
                    <td>{{ $bannerCollections->left_image }}</td>
                    <td>{{ $bannerCollections->right_image }}</td>
                    <td>{{ $bannerCollections->right_image_title }}</td>
                    <td>{{ $bannerCollections->right_image_description }}</td>
                    <td>
                        <a href="{{ route('admin.bannercollection.edit', $bannerCollections->id) }}" class="btn btn-primary">Edit</a>
                        <a href="{{ route('admin.bannercollection.destroy', $bannerCollections->id) }}" class="btn btn-danger">Delete</a>
                    </td>
                </tr>
            </tbody>
            
        </table>
    </div>
    </div>
    </div>
</div>
@endsection
