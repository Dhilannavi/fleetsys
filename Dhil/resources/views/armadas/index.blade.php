@extends('layouts.app')
@section('header_title', 'Kelola Armada')
@section('header_subtitle', 'Ringkasan dan pengelolaan armada')
@section('content')
{{-- Toolbar halaman dibuat setinggi tombol aksi agar judul dan tombol terlihat satu garis. --}}
<div class="mb-6 flex min-h-9 items-center justify-between gap-4">
    <h2 class="text-lg font-semibold leading-none text-gray-900">Daftar Armada</h2>
    <x-action-button href="{{ route('armadas.create') }}" variant="primary" icon="plus">Tambah Armada</x-action-button>
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Armada</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Polisi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe Kendaraan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Merk Kendaraan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Mesin</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Rangka</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Armada</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($items as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->fleet_number }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->nomor_polisi }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->tipe_kendaraan }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->merk_kendaraan }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->tahun ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->no_mesin }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->no_rangka ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $badgeClass = match($item->status_armada) {
                                'aktif'       => 'bg-green-100 text-green-800',
                                'maintenance' => 'bg-orange-100 text-orange-800',
                                'tidak aktif' => 'bg-gray-100 text-gray-700',
                                default       => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $badgeClass }}">
                            {{ ucfirst($item->status_armada) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        {{-- Tombol aksi memakai komponen bersama agar tampilan dan bahasa tetap konsisten. --}}
                        <x-action-button-group>
                            <x-action-button href="{{ route('armadas.edit', $item->id) }}" variant="primary" icon="edit">Ubah</x-action-button>
                            <form action="{{ route('armadas.destroy', $item->id) }}" method="POST" class="delete-form">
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
