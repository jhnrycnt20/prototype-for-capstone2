@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0">Edit Guest</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('guests.update', $guest) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">First Name</label><input type="text" name="first_name" class="form-control" value="{{ $guest->first_name }}" required></div>
                <div class="col-md-6"><label class="form-label">Last Name</label><input type="text" name="last_name" class="form-control" value="{{ $guest->last_name }}" required></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ $guest->email }}" required></div>
                <div class="col-md-6"><label class="form-label">Contact Number</label><input type="text" name="contact_number" class="form-control" value="{{ $guest->contact_number }}" required></div>
                <div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control">{{ $guest->address }}</textarea></div>
            </div>
            <button class="btn btn-primary mt-3">Update Guest</button>
        </form>
    </div>
</div>
@endsection
