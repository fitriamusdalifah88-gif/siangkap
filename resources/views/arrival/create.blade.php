<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Input Notice of Arrival (NOR)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('arrival.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Nama Kapal</label>
                                <input type="text" name="ship_name" required class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full mt-1">
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700">Call Sign</label>
                                <input type="text" name="call_sign" required class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full mt-1">
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700">Bendera (Flag)</label>
                                <input type="text" name="flag" required class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full mt-1">
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700">GRT (Gross Tonnage)</label>
                                <input type="number" name="grt" required class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full mt-1">
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700">Pelabuhan Asal</label>
                                <input type="text" name="origin_port" required class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full mt-1">
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700">Pelabuhan Tujuan</label>
                                <input type="text" name="destination_port" placeholder="Masukkan nama pelabuhan..." required class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full mt-1">
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700">Estimasi Waktu Tiba (ETA)</label>
                                <input type="datetime-local" name="eta" required class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full mt-1">
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label class="block font-medium text-sm text-gray-700">Upload Dokumen NOR (PDF/JPG)</label>
                                <input type="file" name="nor_file" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 mt-2">
                                <p class="text-xs text-gray-500 mt-1">Maksimal 2MB.</p>
                            </div>

                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-800 text-white font-bold py-2 px-4 rounded">
                                Simpan & Ajukan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>