@extends('layouts.app')
@section('header_title', 'Ubah Delivery Order')
@section('content')
<div class="max-w-4xl bg-white rounded-xl border border-gray-200 p-8 shadow-sm">
    <form action="{{ route('delivery_orders.update', $item->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            {{-- Baris utama: klien dan tanggal pengiriman wajib diisi untuk mengikat transaksi ke periode operasional. --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Klien <span class="text-red-500">*</span></label>
                <select name="client_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Klien --</option>
                    @foreach($clients as $opt)
                    <option value="{{ $opt->id }}" {{ old('client_id', $item->client_id) == $opt->id ? 'selected' : '' }}>{{ $opt->client_name ?? $opt->id }}</option>
                    @endforeach
                </select>
                @error('client_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pengiriman <span class="text-red-500">*</span></label>
                <input type="date" name="delivery_date" value="{{ old('delivery_date', $item->delivery_date) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('delivery_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Kontrak bersifat opsional, sedangkan status dipakai untuk monitoring progres pengiriman. --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kontrak <span class="text-gray-400 text-xs font-normal">(opsional)</span></label>
                <select name="contract_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    {{-- Opsi kosong berarti pengiriman tidak dikaitkan dengan kontrak tertentu. --}}
                    <option value="">Tanpa Kontrak</option>
                    @foreach($contracts as $opt)
                    <option value="{{ $opt->id }}" {{ old('contract_id', $item->contract_id) == $opt->id ? 'selected' : '' }}>{{ $opt->contract_number ?? $opt->id }}</option>
                    @endforeach
                </select>
                @error('contract_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Status --</option>
                    <option value="Selesai"          {{ old('status', $item->status) == 'Selesai'          ? 'selected' : '' }}>Selesai</option>
                    <option value="Dalam Perjalanan" {{ old('status', $item->status) == 'Dalam Perjalanan' ? 'selected' : '' }}>Dalam Perjalanan</option>
                    <option value="Pending"          {{ old('status', $item->status) == 'Pending'          ? 'selected' : '' }}>Pending</option>
                    <option value="Dibatalkan"       {{ old('status', $item->status) == 'Dibatalkan'       ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Driver dan armada wajib diisi sebagai pelaksana operasional. --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Driver <span class="text-red-500">*</span></label>
                <select name="driver_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Driver --</option>
                    @foreach($drivers as $opt)
                    <option value="{{ $opt->id }}" {{ old('driver_id', $item->driver_id) == $opt->id ? 'selected' : '' }}>{{ $opt->driver_name ?? $opt->id }}</option>
                    @endforeach
                </select>
                @error('driver_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Armada <span class="text-red-500">*</span></label>
                <select name="armada_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Armada --</option>
                    @foreach($armadas as $opt)
                    <option value="{{ $opt->id }}" {{ old('armada_id', $item->armada_id) == $opt->id ? 'selected' : '' }}>{{ $opt->fleet_number }} — {{ $opt->nomor_polisi }}</option>
                    @endforeach
                </select>
                @error('armada_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Rute pengiriman dicatat sebagai area muat dan tujuan akhir. --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Area Muat <span class="text-red-500">*</span></label>
                <input type="text" name="loading_area" value="{{ old('loading_area', $item->loading_area) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('loading_area') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tujuan <span class="text-red-500">*</span></label>
                <input type="text" name="tujuan" value="{{ old('tujuan', $item->tujuan) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('tujuan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Jarak dan muatan menjadi dasar evaluasi produktivitas armada. --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jarak (KM) <span class="text-red-500">*</span></label>
                <input type="number" name="jarak" value="{{ old('jarak', $item->jarak) }}" step="0.01" min="0" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('jarak') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Beban Muatan (kg) <span class="text-red-500">*</span></label>
                <input type="number" name="beban_muatan" value="{{ old('beban_muatan', $item->beban_muatan) }}" step="0.01" min="0" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('beban_muatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Uang jalan menjadi salah satu komponen biaya operasional untuk analisis DEA. --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Muatan (unit) <span class="text-red-500">*</span></label>
                <input type="number" name="jumlah_muatan" value="{{ old('jumlah_muatan', $item->jumlah_muatan) }}" step="0.01" min="0" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('jumlah_muatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Uang Jalan (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="uang_jalan" value="{{ old('uang_jalan', $item->uang_jalan) }}" step="0.01" min="0" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('uang_jalan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Pendapatan menjadi output utama untuk analisis efisiensi. --}}
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pendapatan (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="income" value="{{ old('income', $item->income) }}" step="0.01" min="0" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('income') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('delivery_orders.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Perbarui</button>
        </div>
    </form>
</div>
@endsection
