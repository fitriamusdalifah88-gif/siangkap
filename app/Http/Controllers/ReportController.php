<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\ArrivalsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    // Tampilkan Halaman Laporan
    public function index()
    {
        // Hanya Admin yang boleh akses
        if (Auth::user()->role !== 'admin') abort(403);

        return view('report.index');
    }

    // Proses Download Excel
    public function export(Request $request)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $namaFile = 'Laporan_Kapal_' . $request->start_date . '_sd_' . $request->end_date . '.xlsx';

        return Excel::download(new ArrivalsExport($request->start_date, $request->end_date), $namaFile);
    }
}