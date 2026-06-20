@include('header')

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.routes.update', $route->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.routes._form', ['route' => $route])
        </form>
    </div>
</div>
@include('footer')