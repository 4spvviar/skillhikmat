@extends('Admin.template')
@section('content')
<div class="container mt-4">
    <h4>Add Category</h4>
    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Validate Invalid</strong>
        @foreach ($errors->all() as $item)
        <ul>
            <li>{{ $item }}</li>
        </ul>
        @endforeach
    </div>
    @endif
    <hr>
    <form action="{{ route('category.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="mb-3 mt3">
            <label for="name" class="form-label">Name Product</label>
            <input type="text" name="name" id="name" class="form-control">
        </div>
        <div class="mb-3 mt-3">
            <input type="submit" value="SAVE" class="btn btn-primary w-100">
        </div>
    </form>
</div>

@endsection
