<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kepala Sekolah - Sistem Persuratan</title>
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
            background: linear-gradient(to right, #7c3aed, #6366f1);
            color: white;
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .stat-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
        }
        .icon-bg {
            width: 3rem;
            height: 3rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .pending-card, .activity-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            z-index: 50;
        }
        .modal-content {
            background: white;
            border-radius: 0.5rem;
            max-width: 28rem;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            padding: 1.5rem;
            margin: auto;
        }
        
        /* Mobile optimizations */
        @media (max-width: 640px) {
            .welcome-card {
                padding: 1rem;
                margin-bottom: 1.5rem;
            }
            .stat-card {
                padding: 1rem;
            }
            .pending-card, .activity-card {
                padding: 1rem;
            }
            .modal-content {
                padding: 1rem;
                max-width: 90%;
            }
            .icon-bg {
                width: 2.5rem;
                height: 2.5rem;
            }
            .text-responsive-xs { font-size: clamp(0.6rem, 2vw, 0.75rem); }
            .text-responsive-sm { font-size: clamp(0.75rem, 2.5vw, 0.875rem); }
            .text-responsive-base { font-size: clamp(0.875rem, 3vw, 1rem); }
            .text-responsive-lg { font-size: clamp(1rem, 3.5vw, 1.125rem); }
            .text-responsive-xl { font-size: clamp(1.125rem, 4vw, 1.25rem); }
            .text-responsive-2xl { font-size: clamp(1.25rem, 5vw, 1.5rem); }
            .text-responsive-3xl { font-size: clamp(1.5rem, 5.5vw, 1.75rem); }
            .text-responsive-4xl { font-size: clamp(1.875rem, 6vw, 2.25rem); }
        }

        /* Smooth transitions */
        .transition-all { transition: all 0.3s ease; }
        
        /* Better scrolling on mobile */
        .overflow-x-auto {
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
        }

        /* Enhanced modal styles */
        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            z-index: 50;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 0.5rem;
            max-width: 28rem;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            padding: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Custom styles for touch devices */
        @media (pointer: coarse) {
            .btn {
                min-height: 44px;
                min-width: 44px;
            }
        }

        /* Prevent double tap zoom on iOS */
        html {
            touch-action: manipulation;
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
                        <p class="text-sm text-gray-600">Dashboard Kepala Sekolah</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-600">KEPSEK</p>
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
            <p class="opacity-90 text-sm sm:text-base">Pantau dan setujui permohonan surat dengan mudah.</p>
        </div>

        <div class="stat-card">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 sm:mb-6 flex items-center">
                <i class="fas fa-chart-bar text-purple-600 mr-2 sm:mr-3"></i>Statistik Bulanan
            </h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-6">
                <div class="flex items-center space-x-4">
                    <div class="icon-bg bg-indigo-100 text-indigo-600">
                        <i class="fas fa-envelope text-xl"></i>
                    </div>
                    <div>
                        <p class="text-responsive-lg font-bold text-gray-800">{{ $monthly_stats['total_letters'] }}</p>
                        <p class="text-responsive-xs text-gray-600">Total Surat</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="icon-bg bg-green-100 text-green-600">
                        <i class="fas fa-check text-xl"></i>
                    </div>
                    <div>
                        <p class="text-responsive-lg font-bold text-gray-800">{{ $monthly_stats['approved_by_kepsek'] }}</p>
                        <p class="text-responsive-xs text-gray-600">Disetujui Kepsek</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="icon-bg bg-blue-100 text-blue-600">
                        <i class="fas fa-check-double text-xl"></i>
                    </div>
                    <div>
                        <p class="text-responsive-lg font-bold text-gray-800">{{ $monthly_stats['approved_by_ktu'] }}</p>
                        <p class="text-responsive-xs text-gray-600">Disetujui KTU</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="icon-bg bg-red-100 text-red-600">
                        <i class="fas fa-times text-xl"></i>
                    </div>
                    <div>
                        <p class="text-responsive-lg font-bold text-gray-800">{{ $monthly_stats['rejected'] }}</p>
                        <p class="text-responsive-xs text-gray-600">Ditolak</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="icon-bg bg-yellow-100 text-yellow-600">
                        <i class="fas fa-clock text-xl"></i>
                    </div>
                    <div>
                        <p class="text-responsive-lg font-bold text-gray-800">{{ $monthly_stats['pending'] }}</p>
                        <p class="text-responsive-xs text-gray-600">Menunggu</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="pending-card">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 sm:mb-6 flex items-center">
                <i class="fas fa-hourglass-half text-yellow-600 mr-2 sm:mr-3"></i>Permohonan Surat Menunggu Persetujuan
            </h3>

            <div class="responsive-table">
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Guru</th>
                            <th>Jenis Surat</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Alasan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pending_approval as $request)
                            <tr>
                                <td class="font-medium text-sm sm:text-base">{{ $request['teacher'] }} (NIP: {{ $request['nip'] }})</td>
                                <td class="text-sm sm:text-base">{{ $request['type'] }}</td>
                                <td class="text-sm text-gray-600">{{ $request['date_requested'] }}</td>
                                <td class="text-sm text-gray-600">{{ $request['reason'] }}</td>
                                <td class="text-sm font-medium">
                                    <button onclick="openApprovalModal({{ $request['id'] }}, '{{ $request['teacher'] }}', '{{ $request['type'] }}')" class="text-green-600 hover:text-green-900 mr-3">
                                        <i class="fas fa-check mr-1"></i>Setujui
                                    </button>
                                    <button onclick="openRejectionModal({{ $request['id'] }}, '{{ $request['teacher'] }}', '{{ $request['type'] }}')" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-times mr-1"></i>Tolak
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Approval -->
        <div class="modal hidden" id="approvalModal">
            <div class="modal-content">
                <div class="flex items-center justify-center mb-4 sm:mb-6">
                    <i class="fas fa-check text-green-600 text-2xl"></i>
                </div>
                <p class="text-center text-gray-700 text-sm sm:text-base">
                    Apakah Anda yakin ingin menyetujui <span id="approvalRequestType" class="font-semibold"></span> 
                    dari <span id="approvalTeacherName" class="font-semibold"></span>?
                </p>
                
                <form method="POST" action="{{ route('dashboard.kepsek.handleAction') }}">
                    @csrf
                    <input type="hidden" name="action" value="approve">
                    <input type="hidden" name="request_id" id="approvalRequestId">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Tambahan (opsional)</label>
                        <textarea name="kepsek_note" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm"
                                  placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3">
                        <button type="button" onclick="closeModal('approvalModal')" 
                                class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">
                            <i class="fas fa-check mr-1"></i>Setujui
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Rejection -->
        <div class="modal hidden" id="rejectionModal">
            <div class="modal-content">
                <div class="flex items-center justify-center mb-4 sm:mb-6">
                    <i class="fas fa-times text-red-600 text-2xl"></i>
                </div>
                <p class="text-center text-gray-700 text-sm sm:text-base">
                    Apakah Anda yakin ingin menolak <span id="rejectionRequestType" class="font-semibold"></span> 
                    dari <span id="rejectionTeacherName" class="font-semibold"></span>?
                </p>
                
                <form method="POST" action="{{ route('dashboard.kepsek.handleAction') }}">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <input type="hidden" name="request_id" id="rejectionRequestId">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan <span class="text-red-500">*</span></label>
                        <textarea name="kepsek_rejection_reason" rows="3" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm"
                                  placeholder="Jelaskan alasan penolakan secara detail..."></textarea>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3">
                        <button type="button" onclick="closeModal('rejectionModal')" 
                                class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm">
                            <i class="fas fa-times mr-1"></i>Tolak
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="activity-card">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 sm:mb-6 flex items-center">
                <i class="fas fa-history text-indigo-600 mr-2 sm:mr-3"></i>Aktivitas Terbaru
            </h3>
            <div class="space-y-3 sm:space-y-4">
                @foreach($recent_activities as $activity)
                    <div class="notification bg-{{ $activity['action'] === 'approved' ? 'green' : 'red' }}-50 border-{{ $activity['action'] === 'approved' ? 'green' : 'red' }}-500">
                        <div class="flex items-start">
                            <i class="fas fa-{{ $activity['action'] === 'approved' ? 'check' : 'times' }}-circle text-{{ $activity['action'] === 'approved' ? 'green' : 'red' }}-500 mr-3 mt-1 flex-shrink-0"></i>
                            <div class="min-w-0 flex-1">
                                <p class="font-medium text-gray-800 text-sm sm:text-base">Surat {{ $activity['type'] }} dari {{ $activity['teacher'] }} telah {{ $activity['action'] === 'approved' ? 'disetujui' : 'ditolak' }}</p>
                                <p class="text-xs sm:text-sm text-gray-600">{{ $activity['date'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <script>
        function openApprovalModal(requestId, teacherName, requestType) {
            document.getElementById('approvalRequestId').value = requestId;
            document.getElementById('approvalTeacherName').textContent = teacherName;
            document.getElementById('approvalRequestType').textContent = requestType;
            document.getElementById('approvalModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function openRejectionModal(requestId, teacherName, requestType) {
            document.getElementById('rejectionRequestId').value = requestId;
            document.getElementById('rejectionTeacherName').textContent = teacherName;
            document.getElementById('rejectionRequestType').textContent = requestType;
            document.getElementById('rejectionModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target === document.getElementById('approvalModal')) {
                closeModal('approvalModal');
            }
            if (e.target === document.getElementById('rejectionModal')) {
                closeModal('rejectionModal');
            }
        });

        // Handle keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal('approvalModal');
                closeModal('rejectionModal');
            }
        });
    </script>
</body>
</html>