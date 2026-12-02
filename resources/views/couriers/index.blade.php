@extends('layouts.app')

@section('title', 'Couriers')
@section('heading', 'Couriers')

@section('header-actions')
    <a href="{{ route('couriers.create') }}" class="btn btn-primary">Add Courier</a>
@endsection

@section('content')
    <div class="card">
        <form method="GET" action="{{ route('couriers.index') }}" class="filters">
            <div class="field">
                <label for="search">Search Name</label>
                <input type="text" id="search" name="search" value="{{ $search }}" placeholder="e.g. budi agung">
            </div>

            <div class="field">
                <label>Level</label>
                <div class="level-checks">
                    @for ($lvl = \App\Models\Courier::LEVEL_MIN; $lvl <= \App\Models\Courier::LEVEL_MAX; $lvl++)
                        <label>
                            <input type="checkbox" name="level[]" value="{{ $lvl }}" @checked(in_array($lvl, $selectedLevels, true))>
                            {{ $lvl }}
                        </label>
                    @endfor
                </div>
            </div>

            <div class="field">
                <label for="sort">Sort By</label>
                <select id="sort" name="sort">
                    <option value="name" @selected($sort === 'name')>Name</option>
                    <option value="created_at" @selected($sort === 'created_at')>Registration Date</option>
                </select>
            </div>

            <div class="field">
                <label for="direction">Direction</label>
                <select id="direction" name="direction">
                    <option value="" @selected($direction === '')>Default</option>
                    <option value="asc" @selected($direction === 'asc')>Ascending</option>
                    <option value="desc" @selected($direction === 'desc')>Descending</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Apply</button>
            <a href="{{ route('couriers.index') }}" class="btn">Reset</a>
        </form>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Vehicle</th>
                    <th>Level</th>
                    <th>Status</th>
                    <th>Registered At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($couriers as $courier)
                    <tr>
                        <td>{{ $courier->name }}</td>
                        <td>{{ $courier->phone }}</td>
                        <td>
                            {{ ucfirst($courier->vehicle_type) }}
                            @if ($courier->vehicle_plate)
                                ({{ $courier->vehicle_plate }})
                            @endif
                        </td>
                        <td>Level {{ $courier->level }}</td>
                        <td>{{ ucfirst($courier->status) }}</td>
                        <td>{{ $courier->created_at?->format('Y-m-d H:i') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('couriers.show', $courier) }}" class="btn btn-sm">View</a>
                                <a href="{{ route('couriers.edit', $courier) }}" class="btn btn-sm">Edit</a>
                                <form method="POST" action="{{ route('couriers.destroy', $courier) }}" onsubmit="return confirm('Delete this courier?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No couriers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $couriers->links() }}
    </div>
@endsection
