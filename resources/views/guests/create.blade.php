@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0">Create Guest</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('guests.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">First Name</label><input type="text" name="first_name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Last Name</label><input type="text" name="last_name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Contact Number</label><input type="text" name="contact_number" class="form-control" required></div>
                <div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control"></textarea></div>
            </div>
            <button class="btn btn-primary mt-3">Save Guest</button>
        </form>
    </div>
</div>
@endsection
