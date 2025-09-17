@extends('Admin.template')
@section('content')
<div class="container mt-4">
    <h4>Data Member</h4>
    <a href="/admin/member/create" class="btn btn-primary">New product</a>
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
                <td>Name Member</td>
                {{-- <td>Email</td> --}}
                <td>Number_phone</td>
                <td>Address</td>
                <td>Level</td>
                {{-- <td>Image</td> --}}
                <td>User</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($member as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->name }}</td>
                {{-- <td>{{ $item->user->email }}</td> --}}
                <td>{{ $item->number_phone }}</td>
                <td>{{ $item->address }}</td>
                <td>{{ $item->user->level }}</td>
                <td>
                    <img src="{{ asset('storage/member/'. $item->image) }}" alt="" width="100" height="100">
                </td>
                <td>{{ $item->user->id }}</td>
                <td>
                    <a href="{{ route('admin.edit-member', Crypt::encrypt($item->id)) }}" class="btn btn-info" >Edit</a>
                    <a href="{{ route('admin.delete-member', Crypt::encrypt($item->id)) }}" class="btn btn-danger" onclick="return confirm('Delete This Data?')">Delete</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
