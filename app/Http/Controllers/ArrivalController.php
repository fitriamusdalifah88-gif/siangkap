<?php

namespace App\Http\Controllers;

use App\Models\Arrival;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ArrivalController extends Controller
{
    // Menampilkan Form Input
    public function create()
    {
        return view('arrival.create');
    }

    // Menyimpan Data ke Database
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'ship_name' => 'required|string|max:255',
            'call_sign' => 'required|string|max:50',
            'flag' => 'required|string',
            'grt' => 'required|integer',
            'origin_port' => 'required|string',
            'destination_port' => 'required|string',
            'eta' => 'required|date',
            'nor_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048', // Max 2MB
        ]);

        // 2. Handle Upload File
        $filePath = null;
        if ($request->hasFile('nor_file')) {
            // Simpan di folder: storage/app/public/nor_documents
            $filePath = $request->file('nor_file')->store('nor_documents', 'public');
        }

        // 3. Simpan ke Database
        Arrival::create([
            'user_id' => Auth::id(), // Ambil ID user yang sedang login
            'ship_name' => $request->ship_name,
            'call_sign' => $request->call_sign,
            'flag' => $request->flag,
            'grt' => $request->grt,
            'origin_port' => $request->origin_port,
            'destination_port' => $request->destination_port,
            'eta' => $request->eta,
            'nor_file_path' => $filePath,
            'status' => 'pending', // Default status
        ]);

        // 4. Redirect kembali ke Dashboard dengan pesan sukses
        return redirect()->route('dashboard')->with('success', 'Dokumen Kedatangan berhasil diajukan!');
    }

    // Menampilkan Detail (Bisa dilihat Admin & Agent pemilik data)
    public function show($id)
    {
        $arrival = Arrival::findOrFail($id);

        // Keamanan: Pastikan yang lihat cuma Admin atau Pemilik Data
        if (Auth::user()->role !== 'admin' && Auth::user()->id !== $arrival->user_id) {
            abort(403, 'Unauthorized action.');
        }

        return view('arrival.show', compact('arrival'));
    }

    // Logic Approve (Khusus Admin)
    public function approve($id)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $arrival = Arrival::findOrFail($id);
        $arrival->update(['status' => 'approved']);

        return redirect()->back()->with('success', 'Dokumen Kedatangan berhasil disetujui (Approved).');
    }

    // Logic Reject (Khusus Admin)
    public function reject(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $request->validate(['admin_comment' => 'required|string']);

        $arrival = Arrival::findOrFail($id);
        $arrival->update([
            'status' => 'rejected',
            'admin_comment' => $request->admin_comment
        ]);

        return redirect()->back()->with('error', 'Dokumen ditolak.');
    }

    // Generate PDF Arrival Notice
    public function downloadPdf($id)
    {
        $arrival = Arrival::findOrFail($id);

        // Hanya boleh download jika status sudah APPROVED
        if ($arrival->status !== 'approved') {
            return redirect()->back()->with('error', 'Dokumen belum disetujui, tidak bisa cetak PDF.');
        }

        // Generate PDF dari view
        $pdf = Pdf::loadView('pdf.arrival_notice', compact('arrival'));
        
        // Download file dengan nama otomatis
        return $pdf->download('Arrival_Notice_' . $arrival->ship_name . '.pdf');
    }

    // Generate PDF Port Clearance Out
    public function downloadClearanceOut($id)
    {
        $arrival = Arrival::findOrFail($id);

        // Syarat 1: Status harus Approved
        if ($arrival->status !== 'approved') {
            return back()->with('error', 'Dokumen belum disetujui.');
        }

        // Syarat 2: (Opsional) Minimal ada 1 aktivitas tercatat
        if ($arrival->activities->count() == 0) {
            return back()->with('error', 'Tidak bisa cetak Clearance Out karena belum ada aktivitas (SOF) yang dicatat.');
        }

        $pdf = Pdf::loadView('pdf.clearance_out', compact('arrival'));
        return $pdf->download('Port_Clearance_Out_' . $arrival->ship_name . '.pdf');
    }
    // 1. TAMPILKAN FORM EDIT
    public function edit($id)
    {
        $arrival = Arrival::findOrFail($id);

        // Cek Hak Akses:
        // Admin boleh edit semua.
        // Agent cuma boleh edit punya sendiri.
        if (Auth::user()->role !== 'admin' && Auth::user()->id !== $arrival->user_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit data ini.');
        }

        // Opsional: Jika kapal sudah Approved, Agent tidak boleh edit lagi (takut data berubah saat kapal sudah sandar)
        if (Auth::user()->role === 'agent' && $arrival->status === 'approved') {
            return back()->with('error', 'Data sudah disetujui (Approved) dan terkunci. Hubungi Admin untuk perubahan.');
        }

        return view('arrival.edit', compact('arrival'));
    }

    // 2. PROSES SIMPAN PERUBAHAN (UPDATE)
    public function update(Request $request, $id)
    {
        $arrival = Arrival::findOrFail($id);

        // Validasi input (sedikit beda dengan create, file nor jadi nullable/opsional)
        $request->validate([
            'ship_name' => 'required|string|max:255',
            'call_sign' => 'required|string|max:50',
            'flag' => 'required|string',
            'grt' => 'required|integer',
            'origin_port' => 'required|string',
            'destination_port' => 'required|string',
            'eta' => 'required|date',
            'nor_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048', // Boleh kosong kalau gak mau ganti file
        ]);

        // Siapkan data yang mau diupdate
        $data = [
            'ship_name' => $request->ship_name,
            'call_sign' => $request->call_sign,
            'flag' => $request->flag,
            'grt' => $request->grt,
            'origin_port' => $request->origin_port,
            'destination_port' => $request->destination_port,
            'eta' => $request->eta,
        ];

        // Cek apakah user upload file baru?
        if ($request->hasFile('nor_file')) {
            // Hapus file lama jika ada (biar gak menuhin server)
            if ($arrival->nor_file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($arrival->nor_file_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($arrival->nor_file_path);
            }
            // Simpan file baru
            $data['nor_file_path'] = $request->file('nor_file')->store('nor_documents', 'public');
        }

        // LOGIKA STATUS:
        // Jika yang edit adalah Agent, status reset jadi 'pending' biar Admin cek lagi.
        // Jika yang edit Admin, status tidak berubah (tetap sesuai kondisi terakhir).
        if (Auth::user()->role === 'agent') {
            $data['status'] = 'pending';
        }

        // Eksekusi Update
        $arrival->update($data);

        return redirect()->route('dashboard')->with('success', 'Data kapal berhasil diperbarui!');
    }
}