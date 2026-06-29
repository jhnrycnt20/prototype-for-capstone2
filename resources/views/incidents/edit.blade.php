@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0">Edit Incident Report</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('incidents.update', $incident) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Title</label><input type="text" name="title" class="form-control" value="{{ $incident->title }}" required></div>
                <div class="col-md-6"><label class="form-label">Reported By</label><input type="text" name="reported_by" class="form-control" value="{{ $incident->reported_by }}" required></div>
                <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option {{ $incident->status == 'Open' ? 'selected' : '' }}>Open</option><option {{ $incident->status == 'Resolved' ? 'selected' : '' }}>Resolved</option><option {{ $incident->status == 'Pending' ? 'selected' : '' }}>Pending</option></select></div>
                <div class="col-md-6"><label class="form-label">Date Reported</label><input type="date" name="date_reported" class="form-control" value="{{ $incident->date_reported }}" required></div>
                <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" required>{{ $incident->description }}</textarea></div>
            </div>
            <button class="btn btn-primary mt-3">Update Incident</button>
        </form>
    </div>
</div>
@endsection
