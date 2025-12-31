<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Arrival;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    // Simpan Aktivitas Baru
    public function store(Request $request, $arrival_id)
    {
        $arrival = Arrival::findOrFail($arrival_id);

        // Validasi: Cuma boleh isi aktivitas kalau status sudah APPROVED
        if ($arrival->status !== 'approved') {
            return back()->with('error', 'Kapal belum disetujui, tidak bisa input aktivitas.');
        }

        $request->validate([
            'activity_name' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
            'remarks' => 'nullable|string',
        ]);

        Activity::create([
            'arrival_id' => $arrival->id,
            'activity_name' => $request->activity_name,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'remarks' => $request->remarks,
        ]);

        return back()->with('success', 'Aktivitas berhasil ditambahkan.');
    }

    // Hapus Aktivitas (Kalau salah input)
    public function destroy($id)
    {
        $activity = Activity::findOrFail($id);
        
        // Pastikan yang hapus adalah pemilik data atau admin
        if(Auth::user()->role !== 'admin' && Auth::user()->id !== $activity->arrival->user_id){
             abort(403);
        }

        $activity->delete();

        return back()->with('success', 'Aktivitas dihapus.');
    }
}