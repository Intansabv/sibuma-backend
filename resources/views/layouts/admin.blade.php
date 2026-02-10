<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - SIBUMA Admin</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563EB',
                        secondary: '#10B981',
                        accent: '#F59E0B',
                    }
                }
            }
        }
    </script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .sidebar-active {
            background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
            color: white;
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .gradient-primary {
            background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        }
        
        .gradient-success {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        }
        
        .gradient-warning {
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
        }
        
        .gradient-info {
            background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%);
        }
    </style>
    
    @yield('styles')
</head>
<body class="bg-gray-50">
    <!-- Sidebar -->
    <aside class="fixed top-0 left-0 h-screen w-64 bg-white shadow-lg z-50">
        <div class="p-6 gradient-primary">
            <h1 class="text-2xl font-bold text-white">SIBUMA</h1>
            <p class="text-sm text-blue-100 mt-1">Admin Dashboard</p>
        </div>
        
        <nav class="mt-6 px-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 mb-2 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'sidebar-active' : 'text-gray-700 hover:bg-blue-50' }}">
                <i class="fas fa-home w-5"></i>
                <span class="ml-3 font-medium">Dashboard</span>
            </a>
            
            <a href="{{ route('admin.usaha') }}" class="flex items-center px-4 py-3 mb-2 rounded-lg transition {{ request()->routeIs('admin.usaha*') ? 'sidebar-active' : 'text-gray-700 hover:bg-blue-50' }}">
                <i class="fas fa-store w-5"></i>
                <span class="ml-3 font-medium">Data Usaha</span>
            </a>
            
            <a href="{{ route('admin.pendapatan') }}" class="flex items-center px-4 py-3 mb-2 rounded-lg transition {{ request()->routeIs('admin.pendapatan') ? 'sidebar-active' : 'text-gray-700 hover:bg-blue-50' }}">
                <i class="fas fa-chart-line w-5"></i>
                <span class="ml-3 font-medium">Data Pendapatan</span>
            </a>
            
            <a href="{{ route('admin.catatan') }}" class="flex items-center px-4 py-3 mb-2 rounded-lg transition {{ request()->routeIs('admin.catatan') ? 'sidebar-active' : 'text-gray-700 hover:bg-blue-50' }}">
                <i class="fas fa-comment-dots w-5"></i>
                <span class="ml-3 font-medium">Catatan & Keluhan</span>
            </a>
            
            <div class="border-t border-gray-200 my-4"></div>
            
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center w-full px-4 py-3 mb-2 rounded-lg text-red-600 hover:bg-red-50 transition">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span class="ml-3 font-medium">Logout</span>
                </button>
            </form>
        </nav>
        
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                    <i class="fas fa-user text-blue-600"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500">Administrator</p>
                </div>
            </div>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="ml-64 p-8">
        <!-- Header -->
        <header class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800">@yield('page-title')</h2>
            <p class="text-gray-600 mt-1">@yield('page-description')</p>
        </header>
        
        <!-- Content -->
        @yield('content')
    </main>
    
    @yield('scripts')
</body>
</html>
