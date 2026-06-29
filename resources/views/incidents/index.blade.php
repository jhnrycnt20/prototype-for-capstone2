@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Incident Reports</h4>
    <a href="{{ route('incidents.create') }}" class="btn btn-primary">New Report</a>
</div>
<form method="GET" class="mb-3">
    <input type="text" name="search" class="form-control" placeholder="Search incidents" value="{{ request('search') }}">
</form>
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead><tr><th>Title</th><th>Reported By</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($incidents as $incident)
                <tr>
                    <td>{{ $incident->title }}</td>
                    <td>{{ $incident->reported_by }}</td>
                    <td><span class="badge bg-warning text-dark">{{ $incident->status }}</span></td>
                    <td>{{ $incident->date_reported }}</td>
                    <td>
                        <a href="{{ route('incidents.edit', $incident) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('incidents.destroy', $incident) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $incidents->links() }}
    </div>
</div>
@endsection
