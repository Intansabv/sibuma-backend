@extends('layouts.admin')

@section('title', 'Data Pendapatan')
@section('page-title', 'Data Pendapatan')
@section('page-description', 'Monitoring semua data pendapatan usaha')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <!-- Header & Filter -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div>
            <h3 class="text-xl font-bold text-gray-800">Semua Data Pendapatan</h3>
            <p class="text-sm text-gray-600 mt-1">Total: {{ $pendapatans->total() }} data</p>
        </div>
        
        <div class="flex gap-2">
            <a href="{{ route('admin.export.pendapatan', request()->query()) }}" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                <i class="fas fa-file-excel mr-2"></i>Export
            </a>
        </div>
    </div>
    
    <!-- Filter Form -->
    <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 p-4 bg-gray-50 rounded-lg">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori Usaha</label>
            <select name="kategori" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Kategori</option>
                <option value="perdagangan" {{ request('kategori') == 'perdagangan' ? 'selected' : '' }}>Perdagangan</option>
                <option value="manufaktur" {{ request('kategori') == 'manufaktur' ? 'selected' : '' }}>Manufaktur</option>
                <option value="jasa" {{ request('kategori') == 'jasa' ? 'selected' : '' }}>Jasa</option>
            </select>
        </div>
        
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Bulan</label>
            <input type="month" name="bulan" value="{{ request('bulan') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>
        
        <div class="flex items-end">
            <button type="submit" class="w-full px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
        </div>
    </form>
    
    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b-2 border-gray-200">
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">No</th>
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Usaha</th>
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Pemilik</th>
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Kategori</th>
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Bulan</th>
                    <th class="text-right py-4 px-4 text-sm font-semibold text-gray-700">Jumlah</th>
                    <th class="text-center py-4 px-4 text-sm font-semibold text-gray-700">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendapatans as $index => $item)
                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                    <td class="py-4 px-4 text-gray-800">{{ ($pendapatans->currentPage() - 1) * $pendapatans->perPage() + $index + 1 }}</td>
                    <td class="py-4 px-4">
                        <p class="font-semibold text-gray-800">{{ $item->usaha->nama_usaha }}</p>
                        <p class="text-sm text-gray-500">{{ $item->usaha->kode_kategori }}</p>
                    </td>
                    <td class="py-4 px-4">
                        <p class="text-gray-800">{{ $item->usaha->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $item->usaha->user->email }}</p>
                    </td>
                    <td class="py-4 px-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($item->usaha->kategori == 'perdagangan') bg-blue-100 text-blue-600
                            @elseif($item->usaha->kategori == 'manufaktur') bg-purple-100 text-purple-600
                            @else bg-green-100 text-green-600
                            @endif">
                            {{ ucfirst($item->usaha->kategori) }}
                        </span>
                    </td>
                    <td class="py-4 px-4 text-gray-700">{{ $item->formatted_bulan }}</td>
                    <td class="py-4 px-4 text-right">
                        <p class="font-bold text-gray-800">{{ $item->formatted_jumlah }}</p>
                    </td>
                    <td class="py-4 px-4 text-center">
                        @if($item->catatan)
                        <button onclick="showCatatan('{{ $item->catatan->isi_catatan }}')" class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition text-sm">
                            <i class="fas fa-comment-dots mr-1"></i>Lihat
                        </button>
                        @else
                        <span class="text-gray-400 text-sm">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-2"></i>
                        <p>Tidak ada data</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="mt-6">
        {{ $pendapatans->links() }}
    </div>
</div>

<!-- Modal Catatan -->
<div id="catatanModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-gray-800">
                <i class="fas fa-comment-dots text-yellow-500 mr-2"></i>
                Catatan / Keluhan
            </h3>
            <button onclick="closeCatatan()" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div id="catatanContent" class="p-4 bg-yellow-50 rounded-lg text-gray-700">
        </div>
        <button onclick="closeCatatan()" class="mt-4 w-full px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
            Tutup
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script>
function showCatatan(text) {
    document.getElementById('catatanContent').textContent = text;
    document.getElementById('catatanModal').classList.remove('hidden');
}

function closeCatatan() {
    document.getElementById('catatanModal').classList.add('hidden');
}
</script>
@endsection
