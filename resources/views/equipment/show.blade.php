
@extends('layouts.app')

@section('title', 'Equipment Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Equipment Details</h2>
        <p class="text-muted">View complete equipment information.</p>
    </div>

    <a href="{{ route('equipment.index') }}" class="btn btn-secondary">
        Back to Inventory
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Equipment Information</h5>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th width="220">Equipment ID</th>
                <td>{{ $equipment->id }}</td>
            </tr>

            <tr>
                <th>Equipment Name</th>
                <td>{{ $equipment->equipment_name }}</td>
            </tr>

            <tr>
                <th>Category</th>
                <td>{{ $equipment->category }}</td>
            </tr>

            <tr>
                <th>Unit Price</th>
                <td>₱{{ number_format($equipment->unit_price, 2) }}</td>
            </tr>

            <tr>
                <th>Description</th>
                <td>{{ $equipment->description }}</td>
            </tr>

            <tr>
                <th>Availability</th>
                <td>
                    @if($equipment->availability_status === 'Available')
                        <span class="badge bg-success">Available</span>
                    @else
                        <span class="badge bg-danger">Unavailable</span>
                    @endif
                </td>
            </tr>

        </table>

        <a href="{{ route('equipment.edit', $equipment->id) }}"
           class="btn btn-warning">
            Edit Equipment
        </a>

    </div>
</div>

@endsection
