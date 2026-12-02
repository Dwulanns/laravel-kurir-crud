@extends('layouts.app')

@section('title', 'Add Courier')
@section('heading', 'Add Courier')

@section('header-actions')
    <a href="{{ route('couriers.index') }}" class="btn">Back</a>
@endsection

@section('content')
    <div class="card">
        <form method="POST" action="{{ route('couriers.store') }}">
            @csrf
            @include('couriers._form')
            <div style="margin-top: 1rem;">
                <button type="submit" class="btn btn-primary">Save Courier</button>
            </div>
        </form>
    </div>
@endsection
