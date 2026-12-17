<?php

namespace App\Exports;

use App\Models\Equipment;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EquipmentExport implements FromCollection, WithHeadings
{
    protected $userId;
    protected $category;
    protected $availabilityStatus;

    public function __construct($userId, $category = null, $availabilityStatus = null)
    {
        $this->userId = $userId;
        $this->category = $category;
        $this->availabilityStatus = $availabilityStatus;
    }

    public function collection(): Collection
    {
        $query = Equipment::where('user_id', $this->userId);

        if ($this->category) {
            $query->where('category', $this->category);
        }

        if ($this->availabilityStatus) {
            $query->where('availability_status', $this->availabilityStatus);
        }

        return $query->latest()->get([
            'id',
            'equipment_name',
            'category',
            'unit_price',
            'description',
            'availability_status',
        ]);
    }

    public function headings(): array
    {
        return [
            'ID',
            'Equipment Name',
            'Category',
            'Unit Price',
            'Description',
            'Availability Status',
        ];
    }
}
