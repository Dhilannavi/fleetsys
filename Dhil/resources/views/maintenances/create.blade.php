@extends('layouts.app')
@section('header_title', 'Tambah Maintenance')
@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-gray-200 p-8 shadow-sm">
    <form action="{{ route('maintenances.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Maintenance <span class="text-red-500">*</span></label>
                <input type="date" name="maintenance_date" value="{{ old('maintenance_date') }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('maintenance_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Armada <span class="text-red-500">*</span></label>
                <select name="armada_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Armada --</option>
                    @foreach($armadas as $opt)
                    <option value="{{ $opt->id }}"
                        {{ (old('armada_id', $preselectedArmadaId) == $opt->id) ? 'selected' : '' }}>
                        {{ $opt->fleet_number }} — {{ $opt->nomor_polisi }}
                    </option>
                    @endforeach
                </select>
                @error('armada_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Maintenance <span class="text-red-500">*</span></label>
                <select name="maintenance_type_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Tipe --</option>
                    @foreach($maintenanceTypes as $opt)
                    <option value="{{ $opt->id }}" {{ old('maintenance_type_id') == $opt->id ? 'selected' : '' }}>{{ $opt->maintype_name }}</option>
                    @endforeach
                </select>
                @error('maintenance_type_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Odometer (km) <span class="text-red-500">*</span></label>
                <input type="number" name="odometer" value="{{ old('odometer') }}" step="0.01" min="0" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('odometer') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Biaya Maintenance (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="biaya_maintenance" value="{{ old('biaya_maintenance') }}" step="0.01" min="0" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('biaya_maintenance') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            {{-- Nilai ini menjaga pengguna kembali ke detail armada yang sama setelah data disimpan. --}}
            @if($preselectedArmadaId)
            <input type="hidden" name="armada_id_redirect" value="{{ $preselectedArmadaId }}">
            @endif
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Maintenance <span class="text-gray-400 text-xs font-normal">(opsional)</span></label>
                <textarea name="maintenance_description" rows="3"
                    placeholder="Contoh: Ganti oli mesin 10W-40, filter udara diganti karena kotor..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('maintenance_description') }}</textarea>
                @error('maintenance_description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="mt-6 flex justify-end space-x-3">
            @if($preselectedArmadaId)
            <a href="{{ route('maintenances.armada', $preselectedArmadaId) }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Batal</a>
            @else
            <a href="{{ route('maintenances.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Batal</a>
            @endif
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan</button>
        </div>
    </form>
</div>
@endsection
