<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Arrival;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            // --- DATA UNTUK ADMIN ---
            
            // 1. Prioritas Utama: Yang Menunggu Verifikasi (Pending)
            $pendingArrivals = Arrival::where('status', 'pending')->latest()->get();

            // 2. Data Arsip: Yang Sudah Diproses (Approved/Rejected)
            // Kita ambil semua data yang statusnya BUKAN pending
            $processedArrivals = Arrival::where('status', '!=', 'pending')->latest()->get();

            // 3. Statistik
            $stats = [
                'pending' => Arrival::where('status', 'pending')->count(),
                'approved' => Arrival::where('status', 'approved')->count(),
                'today' => Arrival::whereDate('eta', now())->count(),
                'total_month' => Arrival::whereMonth('created_at', now()->month)->count(),
            ];

            // Kirim variabel $processedArrivals ke view
            return view('dashboard.admin', compact('pendingArrivals', 'processedArrivals', 'stats'));

        } else {
            // ... (Bagian Agent Tetap Sama) ...
            $myArrivals = Arrival::where('user_id', $user->id)->latest()->get();
            
            $stats = [
                'total' => $myArrivals->count(),
                'pending' => $myArrivals->where('status', 'pending')->count(),
                'approved' => $myArrivals->where('status', 'approved')->count(),
                'rejected' => $myArrivals->where('status', 'rejected')->count(),
            ];

            return view('dashboard.agent', compact('myArrivals', 'stats'));
        }
    }
}