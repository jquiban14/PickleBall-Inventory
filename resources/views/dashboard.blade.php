
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Dashboard</h2>
    <p class="text-muted">
        Welcome back, {{ Auth::user()->name }}!
        Here's your inventory overview.
    </p>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Total Equipment</p>
                <h2 class="fw-bold">{{ $totalEquipment }}</h2>
                <span class="text-primary">All inventory records</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Available</p>
                <h2 class="fw-bold text-success">
                    {{ $availableEquipment }}
                </h2>
                <span class="text-muted">Ready for use</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Unavailable</p>
                <h2 class="fw-bold text-danger">
                    {{ $unavailableEquipment }}
                </h2>
                <span class="text-muted">Not currently available</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Categories</p>
                <h2 class="fw-bold text-primary">
                    {{ $totalCategories }}
                </h2>
                <span class="text-muted">Equipment categories</span>
            </div>
        </div>
    </div>

</div>

<!-- Recent Equipment -->
<div class="card shadow-sm border-0">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Recent Equipment</h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Equipment Name</th>
                        <th>Category</th>
                        <th>Unit Price</th>
                        <th>Availability</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentEquipment as $item)
                        <tr>
                            <td>{{ $item->equipment_name }}</td>
                            <td>{{ $item->category }}</td>
                            <td>₱{{ number_format($item->unit_price, 2) }}</td>
                            <td>
                                @if($item->availability_status === 'Available')
                                    <span class="badge bg-success">Available</span>
                                @else
                                    <span class="badge bg-danger">Unavailable</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                No equipment records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <a href="{{ route('equipment.index') }}"
           class="btn btn-primary">
            Manage Equipment
        </a>

    </div>
</div>

@endsection
