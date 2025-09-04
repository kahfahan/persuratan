<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - Sistem Persuratan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f9fafb;
        }
        nav {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .welcome-card {
            background: linear-gradient(to right, #3b82f6, #6366f1);
            color: white;
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 1rem;
        }
        @media (min-width: 640px) {
            .card {
                padding: 1.5rem;
            }
        }
        .letter-card {
            background: linear-gradient(to bottom right, #eff6ff, #dbeafe);
            padding: 1rem;
            border-radius: 0.5rem;
            border: 2px solid transparent;
            transition: all 0.2s;
            cursor: pointer;
        }
        @media (min-width: 640px) {
            .letter-card {
                padding: 1.5rem;
            }
        }
        .letter-card:hover {
            border-color: #bfdbfe;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transform: translateY(-4px);
        }
        .table-container {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 600px;
        }
        th {
            background: #f3f4f6;
            padding: 0.75rem 0.5rem;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 500;
            color: #6b7280;
            text-transform: uppercase;
            white-space: nowrap;
        }
        @media (min-width: 640px) {
            th {
                padding: 0.75rem 1.5rem;
            }
        }
        td {
            padding: 0.75rem 0.5rem;
            border-top: 1px solid #e5e7eb;
            vertical-align: middle;
        }
        @media (min-width: 640px) {
            td {
                padding: 1rem 1.5rem;
            }
        }
        .status-approved {
            background: #dcfce7;
            color: #15803d;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            white-space: nowrap;
        }
        .status-pending {
            background: #fef9c3;
            color: #a16207;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            white-space: nowrap;
        }
        .progress-dot {
            width: 0.75rem;
            height: 0.75rem;
            border-radius: 50%;
            flex-shrink: 0;
        }
        @media (max-width: 639px) {
            .progress-dot {
                width: 0.5rem;
                height: 0.5rem;
            }
        }
        .progress-line {
            width: 1rem;
            height: 0.125rem;
            flex-shrink: 0;
        }
        @media (min-width: 640px) {
            .progress-line {
                width: 2rem;
            }
        }
        .notification {
            border-left-width: 4px;
            padding: 1rem;
            border-radius: 0.5rem;
        }
        .mobile-card {
            display: block;
        }
        @media (min-width: 768px) {
            .mobile-card {
                display: none;
            }
            .desktop-table {
                display: block;
            }
        }
        .desktop-table {
            display: none;
        }
        @media (min-width: 768px) {
            .desktop-table {
                display: block;
            }
            .mobile-card {
                display: none;
            }
        }
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .action-btn {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            transition: all 0.2s;
        }
    </style>
</head>
<body>
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-8">
            <div class="flex justify-between items-center h-14 sm:h-16">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-school text-blue-600 text-2xl"></i>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Sistem Persuratan</h1>
                        <p class="text-sm text-gray-600">Dashboard Guru</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-600">GURU</p>
                    </div>
                    <a href="{{ route('logout') }}" class="text-red-600 hover:text-red-800">
                        <i class="fas fa-sign-out-alt text-lg"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-4 sm:py-8 px-3 sm:px-6 lg:px-8">
        <div class="welcome-card">
            <h2 class="text-xl sm:text-2xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}!</h2>
            <p class="opacity-90 text-sm sm:text-base">Kelola permintaan surat Anda dengan mudah dan efisien.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-8">
            @foreach($letter_types as $key => $type)
                <a href="{{ route('form.surat') }}?type={{ $key }}" class="letter-card">
                    <div class="flex items-center space-x-4">
                        <div class="icon-bg bg-indigo-100 text-indigo-600">
                            <i class="fas fa-file-alt text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-gray-800">{{ $type }}</h3>
                            <p class="text-xs sm:text-sm text-gray-600">Ajukan sekarang</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="card mb-8">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 sm:mb-6 flex items-center">
                <i class="fas fa-envelope-open-text text-indigo-600 mr-2 sm:mr-3"></i>Permohonan Surat Anda
            </h3>

            <div class="table-container">
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Jenis Surat</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th>Progres</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($letter_requests as $request)
                            <tr>
                                <td class="font-medium text-sm sm:text-base">{{ $request['type'] }}</td>
                                <td class="text-sm text-gray-600">{{ $request['date'] }}</td>
                                <td>
                                    @if($request['status'] === 'approved' && $request['processed_by_tu'])
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-check mr-1"></i>Selesai
                                        </span>
                                    @elseif($request['status'] === 'approved')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <i class="fas fa-hourglass-half mr-1"></i>Diproses TU
                                        </span>
                                    @elseif($request['status'] === 'pending')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-clock mr-1"></i>Menunggu Persetujuan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <i class="fas fa-times mr-1"></i>Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center space-x-1">
                                        <div class="progress-dot bg-green-500"></div>
                                        <div class="progress-line bg-{{ $request['status'] === 'approved' ? 'green' : 'gray' }}-300"></div>
                                        <div class="progress-dot bg-{{ $request['status'] === 'approved' ? 'green' : 'gray' }}-{{ $request['status'] === 'approved' ? '500' : '300' }}"></div>
                                        <div class="progress-line bg-{{ $request['processed_by_tu'] ? 'green' : 'gray' }}-300"></div>
                                        <div class="progress-dot bg-{{ $request['processed_by_tu'] ? 'green' : 'gray' }}-{{ $request['processed_by_tu'] ? '500' : '300' }}"></div>
                                    </div>
                                </td>
                                <td class="text-sm font-medium">
                                    <button class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="fas fa-eye mr-1"></i>Lihat
                                    </button>
                                    @if($request['processed_by_tu'])
                                        <button class="text-green-600 hover:text-green-900">
                                            <i class="fas fa-download mr-1"></i>Cetak
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Notifikasi -->
        <div class="card">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 sm:mb-6 flex items-center">
                <i class="fas fa-bell text-orange-600 mr-2 sm:mr-3"></i>Notifikasi Terbaru
            </h3>
            
            <div class="space-y-3 sm:space-y-4">
                <div class="notification bg-green-50 border-green-500">
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mr-3 mt-1 flex-shrink-0"></i>
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-gray-800 text-sm sm:text-base">Surat Tugas Anda telah disetujui KTU</p>
                            <p class="text-xs sm:text-sm text-gray-600">25 Agustus 2025, 14:30</p>
                        </div>
                    </div>
                </div>
                
                <div class="notification bg-blue-50 border-blue-500">
                    <div class="flex items-start">
                        <i class="fas fa-file-alt text-blue-500 mr-3 mt-1 flex-shrink-0"></i>
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-gray-800 text-sm sm:text-base">Surat Tugas telah selesai diproses TU</p>
                            <p class="text-xs sm:text-sm text-gray-600">Silakan ambil di ruang TU. 26 Agustus 2025, 09:15</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        // JS dari dashboard-guru.php
        // (Kosong di kode asli yang diberikan, tapi jika ada di file lengkap, salin di sini)
    </script>
</body>
</html>