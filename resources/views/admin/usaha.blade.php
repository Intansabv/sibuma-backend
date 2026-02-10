@extends('layouts.admin')

@section('title', 'Data Usaha')
@section('page-title', 'Data Usaha')
@section('page-description', 'Daftar semua usaha yang terdaftar di SIBUMA')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-xl font-bold text-gray-800">Semua Usaha Terdaftar</h3>
            <p class="text-sm text-gray-600 mt-1">Total: {{ $usahas->count() }} usaha</p>
        </div>
        
        <a href="{{ route('admin.export.all') }}" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
            <i class="fas fa-file-excel mr-2"></i>Export ke Excel
        </a>
    </div>
    
    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b-2 border-gray-200">
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">No</th>
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Nama Usaha</th>
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Pemilik</th>
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Kategori</th>
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Kode</th>
                    <th class="text-center py-4 px-4 text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usahas as $index => $usaha)
                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                    <td class="py-4 px-4 text-gray-800">{{ $index + 1 }}</td>
                    <td class="py-4 px-4">
                        <p class="font-semibold text-gray-800">{{ $usaha->nama_usaha }}</p>
                    </td>
                    <td class="py-4 px-4">
                        <p class="text-gray-800">{{ $usaha->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $usaha->user->email }}</p>
                    </td>
                    <td class="py-4 px-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($usaha->kategori == 'perdagangan') bg-blue-100 text-blue-600
                            @elseif($usaha->kategori == 'manufaktur') bg-purple-100 text-purple-600
                            @else bg-green-100 text-green-600
                            @endif">
                            {{ ucfirst($usaha->kategori) }}
                        </span>
                    </td>
                    <td class="py-4 px-4">
                        <span class="font-mono font-bold text-gray-700">{{ $usaha->kode_kategori }}</span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <a href="{{ route('admin.usaha.detail', $usaha->id) }}" class="inline-block px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition text-sm">
                            <i class="fas fa-eye mr-1"></i>Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
