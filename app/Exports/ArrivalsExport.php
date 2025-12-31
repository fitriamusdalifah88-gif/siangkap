<?php

namespace App\Exports;

use App\Models\Arrival;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ArrivalsExport implements FromQuery, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;

    // Terima parameter tanggal dari Controller
    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    // Query data sesuai filter tanggal
    public function query()
    {
        return Arrival::query()
            ->with('user') // Load data user biar gak berat (Eager Loading)
            ->whereDate('eta', '>=', $this->startDate)
            ->whereDate('eta', '<=', $this->endDate);
    }

    // Judul Kolom di Excel
    public function headings(): array
    {
        return [
            'ID Sistem',
            'Nama Kapal',
            'Call Sign',
            'Bendera',
            'Agen / User',
            'Asal',
            'Tujuan',
            'Estimasi Tiba (ETA)',
            'Status',
            'Tanggal Input',
        ];
    }

    // Isi Baris per Data
    public function map($arrival): array
    {
        return [
            $arrival->id,
            $arrival->ship_name,
            $arrival->call_sign,
            $arrival->flag,
            $arrival->user->name, // Ambil nama agen
            $arrival->origin_port,
            $arrival->destination_port,
            $arrival->eta,
            strtoupper($arrival->status),
            $arrival->created_at->format('d-m-Y'),
        ];
    }
}