@extends('layouts.app')
@section('header_title', 'Ubah Klien')
@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-gray-200 p-8 shadow-sm">
    <form action="{{ route('clients.update', $item->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Klien</label>
                <input type="text" name="client_name" value="{{ old('client_name', $item->client_name) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('client_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('clients.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Perbarui</button>
        </div>
    </form>
</div>
@endsection
