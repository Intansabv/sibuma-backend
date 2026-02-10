@extends('layouts.admin')

@section('title', 'Detail Usaha')
@section('page-title', 'Detail Usaha')
@section('page-description', 'Informasi lengkap usaha dan riwayat pendapatan')

@section('content')
<!-- Back Button -->
<a href="{{ route('admin.usaha') }}" class="inline-block mb-6 text-blue-600 hover:text-blue-700">
    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Usaha
</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Usaha Info Card -->
    <div class="lg:col-span-1 bg-white rounded-xl shadow-md p-6">
        <div class="text-center mb-6">
            <div class="w-20 h-20 mx-auto bg-gradient-to-br
                @if($usaha->kategori == 'perdagangan') from-blue-400 to-blue-600
                @elseif($usaha->kategori == 'manufaktur') from-purple-400 to-purple-600
                @else from-green-400 to-green-600
                @endif
                rounded-full flex items-center justify-center mb-4">
                <i class="fas 
                    @if($usaha->kategori == 'perdagangan') fa-shopping-cart
                    @elseif($usaha->kategori == 'manufaktur') fa-industry
                    @else fa-concierge-bell
                    @endif
                    text-3xl text-white"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $usaha->nama_usaha }}</h3>
            <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold
                @if($usaha->kategori == 'perdagangan') bg-blue-100 text-blue-600
                @elseif($usaha->kategori == 'manufaktur') bg-purple-100 text-purple-600
                @else bg-green-100 text-green-600
                @endif">
                {{ $usaha->kode_kategori }} - {{ ucfirst($usaha->kategori) }}
            </span>
        </div>
        
        <div class="border-t border-gray-200 pt-6 space-y-4">
            <div>
                <p class="text-sm text-gray-500 mb-1">Pemilik</p>
                <p class="font-semibold text-gray-800">{{ $usaha->user->name }}</p>
            </div>
            
            <div>
                <p class="text-sm text-gray-500 mb-1">Email</p>
                <p class="font-semibold text-gray-800">{{ $usaha->user->email }}</p>
            </div>
            
            <div>
                <p class="text-sm text-gray-500 mb-1">Label Pendapatan</p>
                <p class="font-semibold text-gray-800">{{ $usaha->label_pendapatan }}</p>
            </div>
            
            <div>
                <p class="text-sm text-gray-500 mb-1">Terdaftar Sejak</p>
                <p class="font-semibold text-gray-800">{{ $usaha->created_at->format('d M Y') }}</p>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Total Pendapatan</p>
                    <h4 class="text-2xl font-bold text-gray-800">Rp {{ number_format($statistics['total'], 0, ',', '.') }}</h4>
                </div>
                <div class="w-12 h-12 gradient-primary rounded-full flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-white"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Rata-rata</p>
                    <h4 class="text-2xl font-bold text-gray-800">Rp {{ number_format($statistics['average'], 0, ',', '.') }}</h4>
                </div>
                <div class="w-12 h-12 gradient-success rounded-full flex items-center justify-center">
                    <i class="fas fa-chart-line text-white"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Jumlah Data</p>
                    <h4 class="text-2xl font-bold text-gray-800">{{ $statistics['count'] }}</h4>
                </div>
                <div class="w-12 h-12 gradient-warning rounded-full flex items-center justify-center">
                    <i class="fas fa-database text-white"></i>
                </div>
            </div>
        </div>
        
        <!-- Chart -->
        <div class="md:col-span-3 bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fas fa-chart-area text-blue-600 mr-2"></i>
                Grafik Pendapatan
            </h3>
            <canvas id="usahaChart" height="100"></canvas>
        </div>
    </div>
</div>

<!-- Riwayat Pendapatan -->
<div class="bg-white rounded-xl shadow-md p-6">
    <h3 class="text-xl font-bold text-gray-800 mb-6">
        <i class="fas fa-history text-blue-600 mr-2"></i>
        Riwayat Pendapatan
    </h3>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b-2 border-gray-200">
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">No</th>
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Bulan</th>
                    <th class="text-right py-4 px-4 text-sm font-semibold text-gray-700">Jumlah</th>
                    <th class="text-center py-4 px-4 text-sm font-semibold text-gray-700">Catatan</th>
                    <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Tanggal Input</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usaha->pendapatans as $index => $item)
                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                    <td class="py-4 px-4 text-gray-800">{{ $index + 1 }}</td>
                    <td class="py-4 px-4 font-semibold text-gray-800">{{ $item->formatted_bulan }}</td>
                    <td class="py-4 px-4 text-right font-bold text-gray-800">{{ $item->formatted_jumlah }}</td>
                    <td class="py-4 px-4 text-center">
                        @if($item->catatan)
                        <button onclick="showCatatan('{{ $item->catatan->isi_catatan }}')" class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition text-sm">
                            <i class="fas fa-comment-dots mr-1"></i>Lihat
                        </button>
                        @else
                        <span class="text-gray-400 text-sm">-</span>
                        @endif
                    </td>
                    <td class="py-4 px-4 text-sm text-gray-600">{{ $item->created_at->format('d M Y, H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-gray-500">
                        Belum ada data pendapatan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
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
// Chart
const ctx = document.getElementById('usahaChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($usaha->pendapatans->pluck('bulan')) !!},
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: {!! json_encode($usaha->pendapatans->pluck('jumlah')) !!},
            borderColor: '#2563EB',
            backgroundColor: 'rgba(37, 99, 235, 0.1)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#2563EB',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + (value / 1000000).toFixed(0) + 'jt';
                    }
                }
            }
        }
    }
});

function showCatatan(text) {
    document.getElementById('catatanContent').textContent = text;
    document.getElementById('catatanModal').classList.remove('hidden');
}

function closeCatatan() {
    document.getElementById('catatanModal').classList.add('hidden');
}
</script>
@endsection
