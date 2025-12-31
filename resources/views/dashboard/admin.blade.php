<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Ringkasan Operasional
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col items-center text-center">
                        <span class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-2">Menunggu Verifikasi</span>
                        <div class="flex items-center text-orange-600">
                            <span class="text-4xl font-extrabold mr-2">{{ $stats['pending'] }}</span>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col items-center text-center">
                        <span class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-2">Kapal Tiba Hari Ini</span>
                        <div class="flex items-center text-blue-600">
                            <span class="text-4xl font-extrabold mr-2">{{ $stats['today'] }}</span>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col items-center text-center">
                        <span class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-2">Total Disetujui</span>
                        <div class="flex items-center text-green-600">
                            <span class="text-4xl font-extrabold mr-2">{{ $stats['approved'] }}</span>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col items-center text-center">
                        <span class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-2">Total Bulan Ini</span>
                        <div class="flex items-center text-gray-700">
                            <span class="text-4xl font-extrabold mr-2">{{ $stats['total_month'] }}</span>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center bg-orange-50/50">
                    <div class="bg-orange-100 p-2 rounded-lg mr-3">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-800">Permintaan Verifikasi Masuk</h3>
                    @if($pendingArrivals->count() > 0)
                        <span class="ml-auto px-3 py-1 bg-red-600 text-white text-xs font-bold rounded-full animate-pulse shadow">
                            {{ $pendingArrivals->count() }} Perlu Tindakan
                        </span>
                    @endif
                </div>

                @if($pendingArrivals->isEmpty())
                    <div class="p-12 text-center">
                        <p class="text-gray-500">Tidak ada dokumen pending. Semua aman!</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-gray-50 text-gray-700 uppercase font-bold text-xs">
                                <tr>
                                    <th class="px-6 py-4">Nama Kapal</th>
                                    <th class="px-6 py-4">Agen Pengajuan</th>
                                    <th class="px-6 py-4">Jadwal Tiba (ETA)</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($pendingArrivals as $item)
                                <tr class="hover:bg-orange-50/30 transition">
                                    <td class="px-6 py-4 font-bold text-gray-900">{{ $item->ship_name }}</td>
                                    <td class="px-6 py-4">{{ $item->user->name }}</td>
                                    <td class="px-6 py-4 text-orange-600 font-medium">
                                        {{ \Carbon\Carbon::parse($item->eta)->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('arrival.show', $item->id) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded shadow transition">
                                                Periksa Dokumen
                                            </a>
                                            <a href="{{ route('arrival.edit', $item->id) }}" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-bold rounded shadow transition">
                                                Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center bg-gray-50">
                    <div class="bg-blue-100 p-2 rounded-lg mr-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-gray-800">🗂️ Arsip & Data Kapal (History)</h3>
                        <p class="text-xs text-gray-500">Daftar kapal yang sudah disetujui atau ditolak. Anda tetap bisa melihat detail atau mengeditnya.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-100 text-gray-700 uppercase font-bold text-xs">
                            <tr>
                                <th class="px-6 py-4">Nama Kapal</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Tanggal Input</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($processedArrivals as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-semibold text-gray-800">{{ $item->ship_name }}</td>
                                <td class="px-6 py-4">
                                    @if($item->status == 'approved')
                                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Approved ✅</span>
                                    @else
                                        <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">Rejected ❌</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $item->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('arrival.show', $item->id) }}" class="px-3 py-1.5 bg-blue-100 text-blue-700 hover:bg-blue-200 text-xs font-bold rounded transition">
                                            👁 Detail / Cetak
                                        </a>
                                        <a href="{{ route('arrival.edit', $item->id) }}" class="px-3 py-1.5 bg-yellow-100 text-yellow-700 hover:bg-yellow-200 text-xs font-bold rounded transition">
                                            ✏️ Edit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-gray-400">Belum ada data history.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>