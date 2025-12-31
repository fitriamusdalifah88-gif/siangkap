<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-3xl p-8 text-white shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                
                <div class="relative z-10 flex flex-col md:flex-row justify-between items-center">
                    <div>
                        <h2 class="text-3xl font-extrabold mb-2">Halo, {{ Auth::user()->name }}!</h2>
                        <p class="text-blue-100 max-w-xl">
                            Selamat datang di portal keagenan PT. Lintang Ocean Nusantara. 
                            Kelola dokumen kedatangan dan keberangkatan kapal Anda dengan mudah di sini.
                        </p>
                    </div>
                    <div class="mt-6 md:mt-0">
                        <a href="{{ route('arrival.create') }}" class="inline-flex items-center px-6 py-3 bg-white text-blue-800 font-bold rounded-xl shadow-lg hover:bg-gray-100 transition transform hover:scale-105">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Ajukan Kedatangan (NOR)
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col items-center justify-center text-center">
                    <span class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total Kapal</span>
                    <span class="text-3xl font-extrabold text-gray-800 mt-1">{{ $stats['total'] }}</span>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col items-center justify-center text-center">
                    <span class="text-orange-500 text-xs font-bold uppercase tracking-wider">Pending</span>
                    <span class="text-3xl font-extrabold text-orange-600 mt-1">{{ $stats['pending'] }}</span>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col items-center justify-center text-center">
                    <span class="text-green-500 text-xs font-bold uppercase tracking-wider">Approved</span>
                    <span class="text-3xl font-extrabold text-green-600 mt-1">{{ $stats['approved'] }}</span>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col items-center justify-center text-center">
                    <span class="text-red-500 text-xs font-bold uppercase tracking-wider">Ditolak</span>
                    <span class="text-3xl font-extrabold text-red-600 mt-1">{{ $stats['rejected'] }}</span>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <h3 class="font-bold text-lg text-gray-800">🚢 Daftar Kapal Saya</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Kapal</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tujuan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">ETA</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($myArrivals as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-semibold text-gray-800">{{ $item->ship_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $item->destination_port }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($item->eta)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($item->status == 'pending')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            ⏳ Menunggu
                                        </span>
                                    @elseif($item->status == 'approved')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            ✅ Disetujui
                                        </span>
                                    @elseif($item->status == 'rejected')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            ❌ Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 flex gap-2">
                                    <a href="{{ route('arrival.show', $item->id) }}" class="text-blue-600 hover:text-blue-900 font-semibold text-sm hover:underline">
                                        Detail
                                    </a>

                                    @if($item->status != 'approved')
                                        <span class="text-gray-300">|</span>
                                        <a href="{{ route('arrival.edit', $item->id) }}" class="text-orange-500 hover:text-orange-700 font-semibold text-sm hover:underline">
                                            Edit
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                        <p>Belum ada pengajuan kapal.</p>
                                        <a href="{{ route('arrival.create') }}" class="mt-2 text-blue-600 hover:underline">Ajukan sekarang</a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>