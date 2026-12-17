
@extends('layouts.app')

@section('title', 'Equipment List')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Equipment Inventory</h2>
        <p class="text-muted">Manage your pickleball equipment records.</p>
    </div>

    <a href="{{ route('equipment.create') }}" class="btn btn-primary">
        + Add Equipment
    </a>

</div>

<!-- Equipment Table -->
<div class="card shadow-sm border-0">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Equipment Records</h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Equipment Name</th>
                        <th>Category</th>
                        <th>Unit Price</th>
                        <th>Availability</th>
                        <th width="220">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($equipment as $item)

                        <tr>
                            <td>{{ $item->id }}</td>

                            <td class="fw-semibold">
                                {{ $item->equipment_name }}
                            </td>

                            <td>{{ $item->category }}</td>

                            <td>
                                ₱{{ number_format($item->unit_price, 2) }}
                            </td>

                            <td>
                                @if($item->availability_status === 'Available')
                                    <span class="badge bg-success">
                                        Available
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Unavailable
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('equipment.show', $item->id) }}"
                                   class="btn btn-info btn-sm text-white">
                                    View
                                </a>

                                <a href="{{ route('equipment.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('equipment.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this equipment?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Delete
                                    </button>

                                </form>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No equipment records found.
                                Click Add Equipment to create your first record.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $equipment->links() }}
        </div>

    </div>
</div>

@endsection
