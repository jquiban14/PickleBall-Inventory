
@extends('layouts.app')

@section('title', 'Add Equipment')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Add New Equipment</h5>
    </div>

    <div class="card-body">

        <form action="{{ route('equipment.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Equipment Name</label>
                <input type="text"
                       name="equipment_name"
                       class="form-control"
                       value="{{ old('equipment_name') }}"
                       required>
                @error('equipment_name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select" required>
                    <option value="">Select Category</option>
                    <option value="Paddles">Paddles</option>
                    <option value="Balls">Balls</option>
                    <option value="Nets">Nets</option>
                    <option value="Accessories">Accessories</option>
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
                       value="{{ old('unit_price') }}"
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
                          required>{{ old('description') }}</textarea>
                @error('description')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Availability Status</label>
                <select name="availability_status"
                        class="form-select"
                        required>
                    <option value="">Select Status</option>
                    <option value="Available">Available</option>
                    <option value="Unavailable">Unavailable</option>
                </select>
                @error('availability_status')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Save Equipment
            </button>

            <a href="{{ route('equipment.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>

@endsection
