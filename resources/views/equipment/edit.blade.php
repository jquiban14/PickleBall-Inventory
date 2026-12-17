
@extends('layouts.app')

@section('title', 'Edit Equipment')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Edit Equipment</h2>
        <p class="text-muted">Update equipment information.</p>
    </div>

    <a href="{{ route('equipment.index') }}" class="btn btn-secondary">
        Back to Inventory
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Update Equipment Details</h5>
    </div>

    <div class="card-body">

        <form action="{{ route('equipment.update', $equipment->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Equipment Name</label>

                <input type="text"
                       name="equipment_name"
                       class="form-control"
                       value="{{ old('equipment_name', $equipment->equipment_name) }}"
                       required>

                @error('equipment_name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>

                <select name="category" class="form-select" required>
                    <option value="Paddles" {{ old('category', $equipment->category) == 'Paddles' ? 'selected' : '' }}>Paddles</option>
                    <option value="Balls" {{ old('category', $equipment->category) == 'Balls' ? 'selected' : '' }}>Balls</option>
                    <option value="Nets" {{ old('category', $equipment->category) == 'Nets' ? 'selected' : '' }}>Nets</option>
                    <option value="Accessories" {{ old('category', $equipment->category) == 'Accessories' ? 'selected' : '' }}>Accessories</option>
                </select>

                @error('category')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Unit Price (₱)</label>

                <input type="number"
                       name="unit_price"
                       class="form-control"
                       step="0.01"
                       min="0"
                       value="{{ old('unit_price', $equipment->unit_price) }}"
                       required>

                @error('unit_price')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>

                <textarea name="description"
                          class="form-control"
                          rows="3"
                          required>{{ old('description', $equipment->description) }}</textarea>

                @error('description')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Availability Status</label>

                <select name="availability_status"
                        class="form-select"
                        required>

                    <option value="Available" {{ old('availability_status', $equipment->availability_status) == 'Available' ? 'selected' : '' }}>
                        Available
                    </option>

                    <option value="Unavailable" {{ old('availability_status', $equipment->availability_status) == 'Unavailable' ? 'selected' : '' }}>
                        Unavailable
                    </option>

                </select>

                @error('availability_status')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update Equipment
            </button>

            <a href="{{ route('equipment.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>

@endsection
