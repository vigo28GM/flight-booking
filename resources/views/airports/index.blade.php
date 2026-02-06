@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Airports</h1>
    <a href="{{ route('airports.create') }}" class="btn btn-primary">Add New Airport</a>
</div>

@if($airports->count())
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Code</th>
                    <th>City</th>
                    <th>Country</th>
                    <th>Coordinates</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($airports as $airport)
                <tr>
                    <td>{{ $airport->name }}</td>
                    <td><strong>{{ $airport->code }}</strong></td>
                    <td>{{ $airport->city }}</td>
                    <td>{{ $airport->country }}</td>
                    <td>{{ $airport->latitude }}, {{ $airport->longitude }}</td>
                    <td>
                        <a href="{{ route('airports.show', $airport->id) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('airports.edit', $airport->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('airports.destroy', $airport->id) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $airports->links() }}
@else
    <div class="alert alert-info">
        No airports found. <a href="{{ route('airports.create') }}">Create the first airport</a>.
    </div>
@endif
@endsection