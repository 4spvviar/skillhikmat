@extends('Admin.template')
@section('content')
<div class="container mt-4">
    <h4>Add Member</h4>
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
    <form action="{{ route('admin.store-post') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="mb-3 mt3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control">
        </div>
        <div class="mb-3 mt3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control">
        </div>
        <div class="mb-3 mt3">
            <label for="number_phone" class="form-label">Number</label>
            <input type="number" name="number_phone" id="number_phone" class="form-control">
        </div>
        <div class="mb-3 mt3">
            <label for="address" class="form-label">Address</label>
            <textarea type="text" name="address" id="address" class="form-control"></textarea>
        </div>
        <div class="mb-3 mt3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control">
        </div>
        {{-- <div class="mb-3 mt3">
            <label for="level" class="form-label">Level</label>
            <select name="level" id="level" class="form-select">
                 @foreach ($user as $item)
                <option value="{{ $item->id }}">{{ $item->level }}</option>
                 @endforeach
            </select>
        </div> --}}
        {{-- <div class="mb-3 mt3">
            <label for="foto" class="form-label">Image</label>
            <input type="file" name="foto" id="foto" class="form-control">
        </div> --}}

        <div class="mb-3 mt-3">
            <input type="submit" value="SAVE" class="btn btn-primary w-100">
        </div>
    </form>
</div>

@endsection
