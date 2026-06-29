@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Guests</h4>
    <a href="{{ route('guests.create') }}" class="btn btn-primary">Add Guest</a>
</div>
<form method="GET" class="mb-3">
    <input type="text" name="search" class="form-control" placeholder="Search guests" value="{{ request('search') }}">
</form>
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead><tr><th>Name</th><th>Email</th><th>Contact</th><th>Address</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($guests as $guest)
                <tr>
                    <td>{{ $guest->first_name }} {{ $guest->last_name }}</td>
                    <td>{{ $guest->email }}</td>
                    <td>{{ $guest->contact_number }}</td>
                    <td>{{ $guest->address }}</td>
                    <td>
                        <a href="{{ route('guests.edit', $guest) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('guests.destroy', $guest) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $guests->links() }}
    </div>
</div>
@endsection
