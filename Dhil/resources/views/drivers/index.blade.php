@extends('layouts.app')
@section('header_title', 'Kelola Driver')
@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-lg font-semibold text-gray-900">Daftar Driver</h2>
    <x-action-button href="{{ route('drivers.create') }}" variant="primary" icon="plus">Tambah Driver</x-action-button>
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Driver</th>
<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Penduduk / NIK</th>
<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>

                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($items as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->driver_name }}</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->nomor_penduduk }}</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->alamat }}</td>

                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        {{-- Tombol aksi memakai komponen bersama agar tampilan dan bahasa tetap konsisten. --}}
                        <x-action-button-group>
                        <x-action-button href="{{ route('drivers.edit', $item->id) }}" variant="primary" icon="edit">Ubah</x-action-button>
                        <form action="{{ route('drivers.destroy', $item->id) }}" method="POST" class="delete-form">
                            @csrf @method('DELETE')
                            <x-action-button type="submit" variant="danger" icon="delete">Hapus</x-action-button>
                        </form>
                        </x-action-button-group>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
