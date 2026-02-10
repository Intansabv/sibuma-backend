@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-description', 'Overview statistik pendapatan usaha di Kota Madiun')

@section('content')
<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Usaha -->
    <div class="bg-white rounded-xl shadow-md p-6 card-hover transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium mb-1">Total Usaha</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $totalUsaha }}</h3>
                <p class="text-sm text-green-600 mt-2">
                    <i class="fas fa-arrow-up mr-1"></i>
                    Usaha Terdaftar
                </p>
            </div>
            <div class="w-16 h-16 gradient-primary rounded-full flex items-center justify-center">
                <i class="fas fa-store text-2xl text-white"></i>
            </div>
        </div>
    </div>
    
    <!-- Total Responden -->
    <div class="bg-white rounded-xl shadow-md p-6 card-hover transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium mb-1">Total Responden</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $totalResponden }}</h3>
                <p class="text-sm text-green-600 mt-2">
                    <i class="fas fa-users mr-1"></i>
                    Pengguna Aktif
                </p>
            </div>
            <div class="w-16 h-16 gradient-success rounded-full flex items-center justify-center">
                <i class="fas fa-users text-2xl text-white"></i>
            </div>
        </div>
    </div>
    
    <!-- Total Pendapatan -->
    <div class="bg-white rounded-xl shadow-md p-6 card-hover transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium mb-1">Total Pendapatan</p>
                <h3 class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                <p class="text-sm text-green-600 mt-2">
                    <i class="fas fa-chart-line mr-1"></i>
                    Akumulasi
                </p>
            </div>
            <div class="w-16 h-16 gradient-warning rounded-full flex items-center justify-center">
                <i class="fas fa-money-bill-wave text-2xl text-white"></i>
            </div>
        </div>
    </div>
    
    <!-- Total Entries -->
    <div class="bg-white rounded-xl shadow-md p-6 card-hover transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium mb-1">Total Entri Data</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $totalEntries }}</h3>
                <p class="text-sm text-green-600 mt-2">
                    <i class="fas fa-database mr-1"></i>
                    Data Tercatat
                </p>
            </div>
            <div class="w-16 h-16 gradient-info rounded-full flex items-center justify-center">
                <i class="fas fa-chart-bar text-2xl text-white"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Pendapatan per Bulan Chart -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-800">
                <i class="fas fa-chart-line text-blue-600 mr-2"></i>
                Trend Pendapatan Bulanan
            </h3>
            <a href="{{ route('admin.export.all') }}" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition text-sm">
                <i class="fas fa-download mr-2"></i>Export
            </a>
        </div>
        <canvas id="monthlyChart" height="250"></canvas>
    </div>
    
    <!-- Pendapatan by Kategori Chart -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">
            <i class="fas fa-chart-pie text-blue-600 mr-2"></i>
            Pendapatan per Kategori
        </h3>
        <canvas id="categoryChart" height="250"></canvas>
    </div>
</div>

<!-- Usaha by Kategori & Recent Data -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Usaha by Kategori -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">
            <i class="fas fa-layer-group text-blue-600 mr-2"></i>
            Usaha per Kategori
        </h3>
        
        <div class="space-y-4">
            @foreach($usahaByKategori as $item)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    @if($item->kategori == 'perdagangan')
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-shopping-cart text-blue-600"></i>
                        </div>
                    @elseif($item->kategori == 'manufaktur')
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-industry text-purple-600"></i>
                        </div>
                    @else
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-concierge-bell text-green-600"></i>
                        </div>
                    @endif
                    
                    <div>
                        <p class="font-semibold text-gray-800">{{ ucfirst($item->kategori) }}</p>
                        <p class="text-sm text-gray-500">
                            @if($item->kategori == 'perdagangan') (PDG)
                            @elseif($item->kategori == 'manufaktur') (MNF)
                            @else (JSA)
                            @endif
                        </p>
                    </div>
                </div>
                <span class="text-2xl font-bold text-gray-800">{{ $item->total }}</span>
            </div>
            @endforeach
        </div>
    </div>
    
    <!-- Recent Pendapatan -->
    <div class="bg-white rounded-xl shadow-md p-6 lg:col-span-2">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-800">
                <i class="fas fa-clock text-blue-600 mr-2"></i>
                Data Pendapatan Terbaru
            </h3>
            <a href="{{ route('admin.pendapatan') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Usaha</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Kategori</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Bulan</th>
                        <th class="text-right py-3 px-4 text-sm font-semibold text-gray-700">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentPendapatan->take(5) as $item)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-3 px-4">
                            <p class="font-medium text-gray-800">{{ $item->usaha->nama_usaha }}</p>
                            <p class="text-sm text-gray-500">{{ $item->usaha->user->name }}</p>
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($item->usaha->kategori == 'perdagangan') bg-blue-100 text-blue-600
                                @elseif($item->usaha->kategori == 'manufaktur') bg-purple-100 text-purple-600
                                @else bg-green-100 text-green-600
                                @endif">
                                {{ $item->usaha->kode_kategori }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-600">{{ $item->formatted_bulan }}</td>
                        <td class="py-3 px-4 text-right font-semibold text-gray-800">{{ $item->formatted_jumlah }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Monthly Chart
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    const monthlyChart = new Chart(monthlyCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData->pluck('bulan')) !!},
            datasets: [{
                label: 'Total Pendapatan (Rp)',
                data: {!! json_encode($chartData->pluck('total')) !!},
                borderColor: '#2563EB',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#2563EB',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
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
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
    
    // Category Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryChart = new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($pendapatanByKategori->pluck('kategori')->map(fn($k) => ucfirst($k))) !!},
            datasets: [{
                data: {!! json_encode($pendapatanByKategori->pluck('total')) !!},
                backgroundColor: ['#2563EB', '#9333EA', '#10B981'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': Rp ' + context.parsed.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
