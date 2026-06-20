@extends('layouts.app')
@section('header_title', 'Ubah Tipe Maintenance')
@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
    <form action="{{ route('maintenance_types.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Tipe Maintenance</label>
            <input type="text" name="maintype_name" value="{{ old('maintype_name', $item->maintype_name) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('maintype_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('maintenance_types.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Perbarui</button>
        </div>
    </form>
</div>
@endsection
