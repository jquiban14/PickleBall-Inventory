<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    // Display all equipment belonging to the logged-in user
    public function index()
    {
        $equipment = auth()->user()
            ->equipment()
            ->latest()
            ->paginate(10);

        return view('equipment.index', compact('equipment'));
    }

    // Show the form for adding equipment
    public function create()
    {
        return view('equipment.create');
    }

    // Save new equipment
    public function store(Request $request)
    {
        $validated = $request->validate([
            'equipment_name' => 'required|string|max:255',
            'category' => 'required|in:Paddles,Balls,Nets,Accessories',
            'unit_price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'availability_status' => 'required|in:Available,Unavailable',
        ]);

        auth()->user()->equipment()->create($validated);

        return redirect()->route('equipment.index')
            ->with('success', 'Equipment added successfully!');
    }

    // Display one equipment record
    public function show(Equipment $equipment)
    {
        abort_unless($equipment->user_id === auth()->id(), 403);

        return view('equipment.show', compact('equipment'));
    }

    // Show the edit form
    public function edit(Equipment $equipment)
    {
        abort_unless($equipment->user_id === auth()->id(), 403);

        return view('equipment.edit', compact('equipment'));
    }

    // Update equipment
    public function update(Request $request, Equipment $equipment)
    {
        abort_unless($equipment->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'equipment_name' => 'required|string|max:255',
            'category' => 'required|in:Paddles,Balls,Nets,Accessories',
            'unit_price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'availability_status' => 'required|in:Available,Unavailable',
        ]);

        $equipment->update($validated);

        return redirect()->route('equipment.index')
            ->with('success', 'Equipment updated successfully!');
    }

    // Delete equipment
    public function destroy(Equipment $equipment)
    {
        abort_unless($equipment->user_id === auth()->id(), 403);

        $equipment->delete();

        return redirect()->route('equipment.index')
            ->with('success', 'Equipment deleted successfully!');
    }
}
