<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="p-8">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Edit Data Kedatangan (NOR)</h2>
                        <span class="text-sm text-gray-500">Edit data: {{ $arrival->ship_name }}</span>
                    </div>

                    <form action="{{ route('arrival.update', $arrival->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div>
                                <label class="block font-semibold text-sm text-gray-700 mb-1">Nama Kapal</label>
                                <input type="text" name="ship_name" value="{{ old('ship_name', $arrival->ship_name) }}" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block font-semibold text-sm text-gray-700 mb-1">Call Sign</label>
                                <input type="text" name="call_sign" value="{{ old('call_sign', $arrival->call_sign) }}" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block font-semibold text-sm text-gray-700 mb-1">Bendera (Flag)</label>
                                <input type="text" name="flag" value="{{ old('flag', $arrival->flag) }}" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block font-semibold text-sm text-gray-700 mb-1">GRT (Gross Tonnage)</label>
                                <input type="number" name="grt" value="{{ old('grt', $arrival->grt) }}" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block font-semibold text-sm text-gray-700 mb-1">Pelabuhan Asal</label>
                                <input type="text" name="origin_port" value="{{ old('origin_port', $arrival->origin_port) }}" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block font-semibold text-sm text-gray-700 mb-1">Pelabuhan Tujuan</label>
                                <input type="text" name="destination_port" value="{{ old('destination_port', $arrival->destination_port) }}" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block font-semibold text-sm text-gray-700 mb-1">Estimasi Waktu Tiba (ETA)</label>
                                <input type="datetime-local" name="eta" value="{{ old('eta', $arrival->eta) }}" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div class="col-span-1 md:col-span-2 bg-blue-50 p-4 rounded-lg border border-blue-100">
                                <label class="block font-semibold text-sm text-gray-700 mb-1">Update Dokumen NOR (Opsional)</label>
                                <div class="flex items-center gap-4">
                                    <input type="file" name="nor_file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-200">
                                    @if($arrival->nor_file_path)
                                        <span class="text-xs text-green-600 font-bold">✓ File saat ini ada</span>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-500 mt-2">*Biarkan kosong jika tidak ingin mengubah dokumen.</p>
                            </div>

                        </div>

                        <div class="flex items-center justify-end mt-8 gap-3">
                            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-gray-200 text-gray-700 font-bold rounded-lg hover:bg-gray-300 transition">Batal</a>
                            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-lg transition">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>