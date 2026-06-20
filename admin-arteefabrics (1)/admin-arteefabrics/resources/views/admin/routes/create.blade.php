@include('header')

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.routes.store') }}" method="POST">
            @csrf
            @include('admin.routes._form', ['route' => null])
        </form>
    </div>
</div>
@include('footer')