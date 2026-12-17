<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EquipmentExport;

class ReportController extends Controller
{
    // Display equipment reports
    public function index(Request $request)
    {
        $query = auth()->user()->equipment();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('availability_status')) {
            $query->where(
                'availability_status',
                $request->availability_status
            );
        }

        $equipment = $query->latest()->get();

        return view('reports.index', compact('equipment'));
    }

    // Export equipment report to PDF
    public function exportPDF(Request $request)
    {
        $equipment = $this->getFilteredEquipment($request);

        $pdf = Pdf::loadView('reports.pdf', compact('equipment'));

        return $pdf->download('equipment-report.pdf');
    }

    // Export equipment report to Excel
    public function exportExcel(Request $request)
    {
        return Excel::download(
            new EquipmentExport(
                auth()->id(),
                $request->category,
                $request->availability_status
            ),
            'equipment-report.xlsx'
        );
    }

    // Get filtered equipment records
    private function getFilteredEquipment(Request $request)
    {
        $query = auth()->user()->equipment();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('availability_status')) {
            $query->where(
                'availability_status',
                $request->availability_status
            );
        }

        return $query->latest()->get();
    }
}
