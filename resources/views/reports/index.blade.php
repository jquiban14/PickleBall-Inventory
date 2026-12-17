
@extends('layouts.app')

@section('title', 'Equipment Reports')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Equipment Reports</h2>
    <p class="text-muted">Generate and export your inventory reports.</p>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Filter Equipment</h5>
    </div>

    <div class="card-body">

        <form action="{{ route('reports.index') }}" method="GET">
            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>

                        @foreach(['Paddles', 'Balls', 'Nets', 'Accessories'] as $category)
                            <option value="{{ $category }}"
                                {{ request('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Availability Status</label>
                    <select name="availability_status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="Available"
                            {{ request('availability_status') == 'Available' ? 'selected' : '' }}>
                            Available
                        </option>
                        <option value="Unavailable"
                            {{ request('availability_status') == 'Unavailable' ? 'selected' : '' }}>
                            Unavailable
                        </option>
                    </select>
                </div>

                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        Apply Filters
                    </button>

                    <a href="{{ route('reports.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>

    </div>
</div>

<div class="card shadow-sm border-0">

    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Equipment Report</h5>

        <div class="d-flex gap-2">
            <a href="{{ route('reports.pdf', request()->query()) }}"
               class="btn btn-danger btn-sm">
                Export PDF
            </a>

            <a href="{{ route('reports.excel', request()->query()) }}"
               class="btn btn-success btn-sm">
                Export Excel
            </a>
        </div>
    </div>

    <div class="card-body">

        <p class="text-muted">
            Total Records: {{ $equipment->count() }}
        </p>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Equipment Name</th>
                        <th>Category</th>
                        <th>Unit Price</th>
                        <th>Description</th>
                        <th>Availability</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($equipment as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->equipment_name }}</td>
                            <td>{{ $item->category }}</td>
                            <td>₱{{ number_format($item->unit_price, 2) }}</td>
                            <td>{{ $item->description }}</td>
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
                            <td colspan="6" class="text-center text-muted">
                                No equipment records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
