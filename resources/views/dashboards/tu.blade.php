<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard TU - Sistem Persuratan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
         /* Custom styles for better mobile experience */
        @media (max-width: 640px) {
            .mobile-hide { display: none !important; }
            .mobile-text-sm { font-size: 0.875rem; }
            .mobile-text-xs { font-size: 0.75rem; }
            .mobile-p-2 { padding: 0.5rem; }
            .mobile-p-3 { padding: 0.75rem; }
            .mobile-p-4 { padding: 1rem; }
        }
        
        /* Smooth transitions */
        .transition-all { transition: all 0.3s ease; }
        
        /* Better scrolling on mobile */
        .overflow-x-auto {
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
        }
        
        /* Modal improvements for mobile */
        @media (max-width: 768px) {
            .modal-content {
                margin: 1rem;
                max-height: calc(100vh - 2rem);
            }
        }

        /* Responsive table */
        .responsive-table {
            display: block;
            width: 100%;
            overflow-x: auto;
            white-space: nowrap;
        }

        /* Card stacking improvements */
        .card-stack > * + * {
            margin-top: 1rem;
        }

        /* Button group responsive */
        .button-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        @media (min-width: 640px) {
            .button-group {
                flex-direction: row;
                align-items: center;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-8">
            <div class="flex justify-between items-center h-14 sm:h-16">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-school text-blue-600 text-2xl"></i>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Sistem Persuratan</h1>
                        <p class="text-sm text-gray-600">Dashboard TU</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-600">TU</p>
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
            <p class="opacity-90 text-sm sm:text-base">Kelola surat yang perlu diproses dengan mudah dan efisien.</p>
        </div>

        <div class="pending-card">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 sm:mb-6 flex items-center">
                <i class="fas fa-hourglass-half text-yellow-600 mr-2 sm:mr-3"></i>Surat yang Perlu Diproses
            </h3>

            <div class="responsive-table">
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Guru</th>
                            <th>Jenis Surat</th>
                            <th>Tanggal Persetujuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($approved_letters as $letter)
                            <tr>
                                <td class="font-medium text-sm sm:text-base">{{ $letter['teacher'] }} (NIP: {{ $letter['nip'] }})</td>
                                <td class="text-sm sm:text-base">{{ $letter['type'] }}</td>
                                <td class="text-sm text-gray-600">{{ $letter['approved_date'] }}</td>
                                <td>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-{{ $letter['status'] === 'need_processing' ? 'yellow' : 'blue' }}-100 text-{{ $letter['status'] === 'need_processing' ? 'yellow' : 'blue' }}-800">
                                        <i class="fas fa-{{ $letter['status'] === 'need_processing' ? 'hourglass-half' : 'cog' }} mr-1"></i>{{ $letter['status'] === 'need_processing' ? 'Perlu Diproses' : 'Sedang Diproses' }}
                                    </span>
                                </td>
                                <td class="text-sm font-medium">
                                    <button class="text-blue-600 hover:text-blue-900 mr-3" onclick="openPreviewModal({{ $letter['id'] }}, '{{ $letter['type'] }}', '{{ $letter['teacher'] }}')">
                                        <i class="fas fa-eye mr-1"></i>Preview
                                    </button>
                                    <form method="POST" action="{{ route('dashboard.tu.handleAction') }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="action" value="{{ $letter['status'] === 'need_processing' ? 'start_process' : 'complete' }}">
                                        <input type="hidden" name="letter_id" value="{{ $letter['id'] }}">
                                        <button type="submit" class="text-{{ $letter['status'] === 'need_processing' ? 'indigo' : 'green' }}-600 hover:text-{{ $letter['status'] === 'need_processing' ? 'indigo' : 'green' }}-900">
                                            <i class="fas fa-{{ $letter['status'] === 'need_processing' ? 'play' : 'check' }} mr-1"></i>{{ $letter['status'] === 'need_processing' ? 'Mulai Proses' : 'Selesai' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="activity-card">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 sm:mb-6 flex items-center">
                <i class="fas fa-check-circle text-green-600 mr-2 sm:mr-3"></i>Surat yang Selesai
            </h3>
            <div class="responsive-table">
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Guru</th>
                            <th>Jenis Surat</th>
                            <th>Tanggal Selesai</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($completed_letters as $letter)
                            <tr>
                                <td class="font-medium text-sm sm:text-base">{{ $letter['teacher'] }}</td>
                                <td class="text-sm sm:text-base">{{ $letter['type'] }}</td>
                                <td class="text-sm text-gray-600">{{ $letter['completed_date'] }}</td>
                                <td>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check mr-1"></i>Siap Diambil
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Preview Modal -->
        <div class="modal hidden" id="previewModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="text-base sm:text-lg font-bold text-gray-900" id="previewTitle">PREVIEW SURAT</h3>
                    <button onclick="closeModal('previewModal')" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="previewContent" class="text-sm sm:text-base text-gray-700 space-y-4">
                        <!-- Content will be populated by JS -->
                    </div>
                    <div class="mt-4 flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3">
                        <button onclick="closeModal('previewModal')" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm">
                            Tutup
                        </button>
                        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                            <i class="fas fa-print mr-1"></i>Cetak
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function openPreviewModal(letterId, letterType, teacherName) {
            document.getElementById('previewTitle').textContent = letterType.toUpperCase();
            
            // Populate preview content based on letter type
            let content = '';
            if (letterType === 'Surat Tugas') {
                content = `
                    <p class="mb-4">Yang bertanda tangan di bawah ini Kepala SMA Negeri 1 Surabaya dengan ini menugaskan:</p>
                    <div class="ml-4 sm:ml-8 my-4 space-y-1">
                        <p>Nama : ${teacherName}</p>
                        <p>NIP : 197801012005012001</p>
                        <p>Jabatan : Guru Matematika</p>
                    </div>
                    <p class="mb-4">Untuk melaksanakan tugas Pelatihan Kurikulum Merdeka yang akan dilaksanakan di Hotel Mercure Jakarta pada tanggal 01 September 2025 pukul 08:00 - 16:00 WIB.</p>
                    <p>Demikian surat tugas ini dibuat untuk dilaksanakan dengan penuh tanggung jawab.</p>
                `;
            } else if (letterType === 'Surat Keterangan') {
                content = `
                    <p class="mb-4">Yang bertanda tangan di bawah ini Kepala SMA Negeri 1 Surabaya dengan ini menerangkan bahwa:</p>
                    <div class="ml-4 sm:ml-8 my-4 space-y-1">
                        <p>Nama : ${teacherName}</p>
                        <p>NIP : 198205152008011002</p>
                        <p>Jabatan : Guru Fisika</p>
                    </div>
                    <p class="mb-4">Adalah benar guru yang aktif mengajar di SMA Negeri 1 Surabaya dan berkelakuan baik.</p>
                    <p>Surat keterangan ini dibuat untuk keperluan persyaratan beasiswa S2 di LPDP Kemenkeu RI.</p>
                `;
            }
            
            document.getElementById('previewContent').innerHTML = content;
            document.getElementById('previewModal').classList.remove('hidden');
            // Prevent body scroll when modal is open
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
            // Restore body scroll
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        document.getElementById('previewModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal('previewModal');
            }
        });

        // Handle escape key to close modal
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('previewModal');
                if (!modal.classList.contains('hidden')) {
                    closeModal('previewModal');
                }
            }
        });

        // Smooth scrolling for better UX
        document.documentElement.style.scrollBehavior = 'smooth';
    </script>
</body>
</html>