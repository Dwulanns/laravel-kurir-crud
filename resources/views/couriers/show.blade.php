@extends('layouts.app')

@section('title', $courier->name)
@section('heading', $courier->name)

@section('header-actions')
    <div class="actions">
        <a href="{{ route('couriers.index') }}" class="btn">Back</a>
        <a href="{{ route('couriers.edit', $courier) }}" class="btn btn-primary">Edit</a>
        <form method="POST" action="{{ route('couriers.destroy', $courier) }}" onsubmit="return confirm('Delete this courier?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
    </div>
@endsection

@section('content')
    <div class="card">
        <dl>
            <dt>ID</dt>
            <dd>{{ $courier->id }}</dd>

            <dt>Name</dt>
            <dd>{{ $courier->name }}</dd>

            <dt>Phone</dt>
            <dd>{{ $courier->phone }}</dd>

            <dt>Email</dt>
            <dd>{{ $courier->email ?? '-' }}</dd>

            <dt>Identity Number</dt>
            <dd>{{ $courier->identity_number }}</dd>

            <dt>Address</dt>
            <dd>{{ $courier->address }}</dd>

            <dt>Vehicle Type</dt>
            <dd>{{ ucfirst($courier->vehicle_type) }}</dd>

            <dt>Vehicle Plate</dt>
            <dd>{{ $courier->vehicle_plate ?? '-' }}</dd>

            <dt>Level</dt>
            <dd>Level {{ $courier->level }}</dd>

            <dt>Status</dt>
            <dd>{{ ucfirst($courier->status) }}</dd>

            <dt>Created At</dt>
            <dd>{{ $courier->created_at }}</dd>

            <dt>Updated At</dt>
            <dd>{{ $courier->updated_at }}</dd>
        </dl>
    </div>
@endsection
