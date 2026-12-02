@extends('layouts.app')

@section('title', 'Edit Courier')
@section('heading', 'Edit Courier')

@section('header-actions')
    <a href="{{ route('couriers.show', $courier) }}" class="btn">Back</a>
@endsection

@section('content')
    <div class="card">
        <form method="POST" action="{{ route('couriers.update', $courier) }}">
            @csrf
            @method('PUT')
            @include('couriers._form')
            <div style="margin-top: 1rem;">
                <button type="submit" class="btn btn-primary">Update Courier</button>
            </div>
        </form>
    </div>
@endsection
