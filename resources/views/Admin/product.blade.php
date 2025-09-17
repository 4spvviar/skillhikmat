@extends('Admin.template')
@section('content')
<div class="container mt-4">
    <h4>Data Product</h4>
    <a href="/admin/create" class="btn btn-primary">New product</a>
    <hr>
    @if (Session::get('success') !== null)
    <div class="alert alert-success">
        <strong>Success</strong> {{ Session::get('success') }}
    </div>
    @endif
    <table class="table table-striped">
        <thead>
            <tr>
                <td>NO</td>
                <td>Name Product</td>
                <td>Price</td>
                <td>Description</td>
                <td>Category Name</td>
                <td>Image</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($product as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->price }}</td>
                <td>{{ $item->description }}</td>
                <td>{{ $item->category->name }}</td>
                <td>
                    <img src="{{ asset('storage/image/'. $item->image) }}" alt="" width="100" height="100">
                </td>
                <td>
                    <a href="{{ route('admin.edit', Crypt::encrypt($item->id)) }}" class="btn btn-info" >Edit</a>
                    <a href="{{ route('admin.delete', Crypt::encrypt($item->id)) }}" class="btn btn-danger" onclick="return confirm('Delete This Data?')">Delete</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
