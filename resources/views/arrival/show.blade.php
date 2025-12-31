<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Kedatangan: {{ $arrival->ship_name }}
            </h2>
            <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
                &larr; Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                @if($arrival->status == 'pending')
                    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 shadow-sm" role="alert">
                        <div class="flex items-center">
                            <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="font-bold">Status: MENUNGGU VERIFIKASI (PENDING)</p>
                        </div>
                        <p class="mt-1 text-sm">Dokumen sedang ditinjau oleh petugas pelabuhan.</p>
                    </div>

                @elseif($arrival->status == 'approved')
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 shadow-sm flex flex-col md:flex-row justify-between items-center" role="alert">
                        <div>
                            <div class="flex items-center">
                                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="font-bold text-lg">Status: APPROVED ✅</p>
                            </div>
                            <p class="text-sm">Kapal diizinkan bersandar. Silakan cetak Arrival Notice.</p>
                        </div>
                        
                        <div class="mt-4 md:mt-0 flex flex-col md:flex-row gap-2">
                            <a href="{{ route('arrival.print', $arrival->id) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-green-700 hover:bg-green-800 text-white font-bold rounded shadow text-sm">
                                📄 Arrival Notice
                            </a>

                            <a href="{{ route('arrival.print_out', $arrival->id) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-indigo-700 hover:bg-indigo-800 text-white font-bold rounded shadow text-sm">
                                🚢 Clearance Out
                            </a>
                        </div>
                    </div>

                @elseif($arrival->status == 'rejected')
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 shadow-sm" role="alert">
                        <div class="flex items-center">
                            <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="font-bold">Status: DITOLAK (REJECTED) ❌</p>
                        </div>
                        <p class="mt-2 font-semibold">Alasan Penolakan:</p>
                        <p class="bg-white/50 p-2 rounded mt-1 italic">"{{ $arrival->admin_comment }}"</p>
                    </div>
                @endif
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                
                <div>
                    <h3 class="text-lg font-bold mb-4 border-b pb-2 text-gray-800">🚢 Data Kapal & Pelayaran</h3>
                    
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div class="text-gray-500">Nama Kapal</div>
                        <div class="font-bold text-gray-900">{{ $arrival->ship_name }}</div>

                        <div class="text-gray-500">Call Sign</div>
                        <div class="font-bold text-gray-900">{{ $arrival->call_sign }}</div>

                        <div class="text-gray-500">Bendera (Flag)</div>
                        <div class="font-bold text-gray-900">{{ $arrival->flag }}</div>

                        <div class="text-gray-500">Gross Tonnage</div>
                        <div class="font-bold text-gray-900">{{ number_format($arrival->grt) }} GT</div>

                        <div class="text-gray-500">Agen Pengajuan</div>
                        <div class="font-bold text-gray-900">{{ $arrival->user->name }}</div>
                        
                        <div class="col-span-2 border-t my-2"></div>

                        <div class="text-gray-500">Pelabuhan Asal</div>
                        <div class="font-bold text-gray-900">{{ $arrival->origin_port }}</div>

                        <div class="text-gray-500">Pelabuhan Tujuan</div>
                        <div class="font-bold text-gray-900">{{ $arrival->destination_port }}</div>

                        <div class="text-gray-500">Estimasi Tiba (ETA)</div>
                        <div class="font-bold text-blue-600">
                            {{ \Carbon\Carbon::parse($arrival->eta)->format('d F Y, H:i') }} WIB
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-4 border-b pb-2 text-gray-800">📄 Dokumen & Verifikasi</h3>
                    
                    <div class="mb-6 bg-gray-50 p-4 rounded border">
                        <p class="text-sm text-gray-500 mb-2">Dokumen Pendukung (NOR) yang diupload:</p>
                        @if($arrival->nor_file_path)
                            <a href="{{ asset('storage/' . $arrival->nor_file_path) }}" target="_blank" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-bold hover:underline">
                                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Lihat / Download File
                            </a>
                        @else
                            <span class="text-red-500 italic">File tidak ditemukan.</span>
                        @endif
                    </div>

                    @if(Auth::user()->role == 'admin' && $arrival->status == 'pending')
                        <div class="bg-indigo-50 p-5 rounded-lg border border-indigo-100">
                            <h4 class="font-bold text-indigo-800 mb-3 text-center border-b border-indigo-200 pb-2">PANEL ADMIN</h4>
                            
                            <form action="{{ route('arrival.approve', $arrival->id) }}" method="POST" class="mb-4">
                                @csrf
                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded shadow transition transform hover:scale-105" onclick="return confirm('Yakin menyetujui dokumen ini? Kapal akan diizinkan sandar.')">
                                    ✅ SETUJUI (APPROVE)
                                </button>
                                <p class="text-xs text-center text-green-700 mt-1">Klik untuk menerbitkan izin sandar.</p>
                            </form>

                            <div class="relative flex py-2 items-center">
                                <div class="flex-grow border-t border-indigo-200"></div>
                                <span class="flex-shrink-0 mx-4 text-indigo-300 text-xs">ATAU</span>
                                <div class="flex-grow border-t border-indigo-200"></div>
                            </div>

                            <form action="{{ route('arrival.reject', $arrival->id) }}" method="POST">
                                @csrf
                                <label class="block text-sm font-bold text-red-700 mb-1">Tolak Dokumen:</label>
                                <textarea name="admin_comment" required class="w-full border-red-300 bg-red-50 rounded-md shadow-sm text-sm focus:border-red-500 focus:ring-red-500" rows="2" placeholder="Tulis alasan penolakan di sini..."></textarea>
                                <button type="submit" class="w-full mt-2 bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded shadow transition" onclick="return confirm('Yakin menolak dokumen ini?')">
                                    ❌ TOLAK (REJECT)
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-800 flex items-center">
                        ⏱ Statement of Facts (Timeline Aktivitas)
                    </h3>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">Total Activities: {{ $arrival->activities->count() }}</span>
                </div>

                <div class="overflow-x-auto mb-6 border rounded-lg">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs leading-normal">
                            <tr>
                                <th class="py-3 px-6 text-left">Kegiatan</th>
                                <th class="py-3 px-6 text-left">Mulai</th>
                                <th class="py-3 px-6 text-left">Selesai</th>
                                <th class="py-3 px-6 text-left">Durasi</th>
                                <th class="py-3 px-6 text-left">Keterangan</th>
                                <th class="py-3 px-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-light">
                            @forelse($arrival->activities as $activity)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="py-3 px-6 text-left whitespace-nowrap">
                                    <span class="font-medium text-gray-800">{{ $activity->activity_name }}</span>
                                </td>
                                <td class="py-3 px-6 text-left">
                                    {{ \Carbon\Carbon::parse($activity->start_time)->format('d/m/Y H:i') }}
                                </td>
                                <td class="py-3 px-6 text-left">
                                    {{ $activity->end_time ? \Carbon\Carbon::parse($activity->end_time)->format('d/m/Y H:i') : '-' }}
                                </td>
                                <td class="py-3 px-6 text-left">
                                    @if($activity->end_time)
                                        <span class="bg-gray-200 text-gray-700 py-1 px-3 rounded-full text-xs">
                                            {{ \Carbon\Carbon::parse($activity->start_time)->diffForHumans(\Carbon\Carbon::parse($activity->end_time), true) }}
                                        </span>
                                    @else
                                        <span class="bg-blue-100 text-blue-600 py-1 px-3 rounded-full text-xs animate-pulse">Berjalan...</span>
                                    @endif
                                </td>
                                <td class="py-3 px-6 text-left">
                                    {{ $activity->remarks ?? '-' }}
                                </td>
                                <td class="py-3 px-6 text-center">
                                    @if(Auth::user()->id == $arrival->user_id || Auth::user()->role == 'admin')
                                        <form action="{{ route('activity.destroy', $activity->id) }}" method="POST" onsubmit="return confirm('Hapus aktivitas ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-6 h-6 transform hover:text-red-500 hover:scale-110">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-400">
                                    <p class="mb-2 text-3xl">📝</p>
                                    <p>Belum ada aktivitas yang dicatat.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($arrival->status == 'approved')
                <div class="bg-blue-50 p-6 rounded-lg border border-blue-200 shadow-inner">
                    <h4 class="font-bold text-blue-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Tambah Aktivitas Baru
                    </h4>
                    
                    <form action="{{ route('activity.store', $arrival->id) }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                            
                            <div class="md:col-span-3">
                                <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Kegiatan</label>
                                <select name="activity_name" class="w-full border-gray-300 rounded-md text-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="Berthing / Sandar">⚓ Berthing (Sandar)</option>
                                    <option value="Commence Loading">⬆️ Mulai Muat</option>
                                    <option value="Commence Discharging">⬇️ Mulai Bongkar</option>
                                    <option value="Completed Loading">✅ Selesai Muat</option>
                                    <option value="Completed Discharging">✅ Selesai Bongkar</option>
                                    <option value="Waiting Pilot">⏳ Menunggu Pandu</option>
                                    <option value="Departure / Cast Off">🚢 Keberangkatan</option>
                                    <option value="Lainnya">📝 Lainnya</option>
                                </select>
                            </div>

                            <div class="md:col-span-3">
                                <label class="block text-xs font-bold text-gray-700 mb-1">Waktu Mulai</label>
                                <input type="datetime-local" name="start_time" required class="w-full border-gray-300 rounded-md text-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div class="md:col-span-3">
                                <label class="block text-xs font-bold text-gray-700 mb-1">Waktu Selesai (Opsional)</label>
                                <input type="datetime-local" name="end_time" class="w-full border-gray-300 rounded-md text-sm focus:border-blue-500 focus:ring-blue-500">
                                <p class="text-[10px] text-gray-500 mt-1">Kosongkan jika masih berlangsung</p>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-gray-700 mb-1">Keterangan</label>
                                <input type="text" name="remarks" placeholder="Catatan..." class="w-full border-gray-300 rounded-md text-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div class="md:col-span-1">
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-2 rounded shadow text-sm h-[38px] mb-[2px]">
                                    Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                @else
                    <div class="text-center bg-gray-100 p-4 rounded text-gray-500 text-sm mt-4 border border-gray-200">
                        🔒 Fitur input aktivitas terkunci karena dokumen belum disetujui (Approved).
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>