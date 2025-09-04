<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form {{ $letter_types[$letter_type] ?? 'Surat' }} - Sistem Persuratan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Custom scrollbar for better mobile experience */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Smooth transitions */
        * {
            transition: all 0.2s ease-in-out;
        }

        /* Better focus styles for mobile */
        input:focus, select:focus, textarea:focus {
            transform: scale(1.02);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Mobile-first responsive design */
        @media (max-width: 640px) {
            .mobile-padding {
                padding-left: 1rem;
                padding-right: 1rem;
            }
            
            .mobile-text-sm {
                font-size: 0.875rem;
            }
            
            .mobile-icon-sm {
                font-size: 1.25rem;
            }
        }

        /* Prevent horizontal scroll on mobile */
        body {
            overflow-x: hidden;
        }

        /* Better touch targets for mobile */
        @media (max-width: 768px) {
            button, input[type="submit"], input[type="button"], .btn {
                min-height: 44px;
                min-width: 44px;
            }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="w-full px-3 sm:px-4 md:px-6 lg:px-8">
            <div class="flex justify-between items-center h-14 sm:h-16">
                <div class="flex items-center min-w-0 flex-1">
                    <a href="{{ route('dashboard.guru') }}" class="flex items-center space-x-2 sm:space-x-3 min-w-0">
                        <i class="fas fa-arrow-left text-blue-600 text-lg sm:text-xl flex-shrink-0"></i>
                        <i class="fas fa-school text-blue-600 text-xl sm:text-2xl flex-shrink-0"></i>
                        <div class="min-w-0">
                            <h1 class="text-lg sm:text-xl font-bold text-gray-800 truncate">Sistem Persuratan</h1>
                            <p class="text-xs sm:text-sm text-gray-600 truncate">Form Pengajuan</p>
                        </div>
                    </a>
                </div>
                <div class="flex items-center space-x-2 sm:space-x-4 flex-shrink-0">
                    <div class="text-right min-w-0">
                        <p class="text-xs sm:text-sm font-medium text-gray-800 truncate max-w-24 sm:max-w-none">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-600">GURU</p>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="w-full max-w-none sm:max-w-4xl mx-auto py-4 sm:py-6 lg:py-8 px-3 sm:px-4 md:px-6 lg:px-8">
        @if(session('success_message'))
            <div class="mb-4 sm:mb-6 bg-green-50 border border-green-200 text-green-700 px-4 sm:px-6 py-3 sm:py-4 rounded-lg flex items-start space-x-3">
                <i class="fas fa-check-circle text-lg sm:text-xl flex-shrink-0 mt-0.5"></i>
                <div class="min-w-0">
                    <h4 class="font-semibold text-sm sm:text-base">Berhasil!</h4>
                    <p class="text-sm sm:text-base break-words">{{ session('success_message') }}</p>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('form.surat.store') }}" class="bg-white rounded-2xl shadow-xl p-6 sm:p-8 border border-gray-100">
            @csrf
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-file-alt mr-2 text-blue-500"></i>Jenis Surat
                </label>
                <select name="letter_type" id="letter_type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                    @foreach($letter_types as $key => $value)
                        <option value="{{ $key }}" {{ $letter_type == $key ? 'selected' : '' }}>{{ $value }}</option>
                    @endforeach
                </select>
            </div>
            <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-user text-blue-600 mr-3 flex-shrink-0"></i>
                        <span>Data Pemohon</span>
                    </h3>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <input type="text" placeholder="Nama Lengkap"
                                   class="w-full px-3 sm:px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 text-sm sm:text-base">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">NIP</label>
                            <input type="text" name="nip" placeholder="Masukkan NIP" required
                                   class="w-full px-3 sm:px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Mata Pelajaran</label>
                            <select name="mapel" required
                                    class="w-full px-3 sm:px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                                <option value="">Pilih Mata Pelajaran</option>
                                <option value="Matematika">Matematika</option>
                                <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                                <option value="Bahasa Inggris">Bahasa Inggris</option>
                                <option value="Fisika">Fisika</option>
                                <option value="Kimia">Kimia</option>
                                <option value="Biologi">Biologi</option>
                                <option value="Sejarah">Sejarah</option>
                                <option value="Geografi">Geografi</option>
                                <option value="Ekonomi">Ekonomi</option>
                                <option value="Sosiologi">Sosiologi</option>
                                <option value="PKN">PKN</option>
                                <option value="Agama">Agama</option>
                                <option value="Olahraga">Olahraga</option>
                                <option value="Seni Budaya">Seni Budaya</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">No. Telepon</label>
                            <input type="tel" name="phone" placeholder="Masukkan nomor telepon" required
                                   class="w-full px-3 sm:px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                        </div>
                    </div>
                </div>
            <div id="extra-fields"></div>
            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 px-4 rounded-lg hover:from-blue-700 hover:to-indigo-700 transform hover:-translate-y-1 transition duration-200 font-semibold shadow-lg">
                <i class="fas fa-paper-plane mr-2"></i>Ajukan Surat
            </button>
        </form>
    </div>
    <script>
        // File upload preview
        document.getElementById('file-upload').addEventListener('change', function(e) {
            const files = e.target.files;
            if (files.length > 0) {
                const fileNames = Array.from(files).map(file => file.name).join(', ');
                const label = document.querySelector('label[for="file-upload"]');
                label.innerHTML = `<span class="text-green-600"><i class="fas fa-check mr-1"></i>${files.length} file dipilih</span>`;
            }
        });

        // Dynamic fields for Surat Perintah Tugas
        const addGuruBtn = document.getElementById('add-guru');
        const guruContainer = document.getElementById('guru-container');
        if (addGuruBtn) {
            addGuruBtn.addEventListener('click', function() {
                const newRow = document.createElement('div');
                newRow.classList.add('guru-row', 'space-y-3', 'sm:space-y-0', 'sm:grid', 'sm:grid-cols-3', 'sm:gap-4', 'p-4', 'bg-gray-50', 'rounded-lg');
                newRow.innerHTML = `
                    <div class="space-y-1">
                        <label class="block text-xs text-gray-600 sm:hidden">Nama Guru</label>
                        <input type="text" name="nama[]" placeholder="Nama Guru" required class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs text-gray-600 sm:hidden">NIP</label>
                        <input type="text" name="nip[]" placeholder="NIP" required class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs text-gray-600 sm:hidden">Keterangan</label>
                        <input type="text" name="keterangan[]" placeholder="Keterangan (peran)" required class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                    </div>
                    <div class="sm:col-span-3 flex justify-end">
                        <button type="button" class="remove-row text-red-600 hover:text-red-800 px-3 py-1 text-sm">
                            <i class="fas fa-times mr-1"></i>Hapus
                        </button>
                    </div>
                `;
                guruContainer.appendChild(newRow);
                
                // Add remove functionality
                const removeBtn = newRow.querySelector('.remove-row');
                removeBtn.addEventListener('click', function() {
                    newRow.remove();
                });
            });
        }

        // Dynamic fields for Surat Dispensasi
        const addSiswaDispensasiBtn = document.getElementById('add-siswa-dispensasi');
        const siswaDispensasiContainer = document.getElementById('siswa-dispensasi-container');
        if (addSiswaDispensasiBtn) {
            addSiswaDispensasiBtn.addEventListener('click', function() {
                const newRow = document.createElement('div');
                newRow.classList.add('siswa-row', 'space-y-3', 'sm:space-y-0', 'sm:grid', 'sm:grid-cols-3', 'sm:gap-4', 'p-4', 'bg-gray-50', 'rounded-lg');
                newRow.innerHTML = `
                    <div class="space-y-1">
                        <label class="block text-xs text-gray-600 sm:hidden">Nama Siswa</label>
                        <input type="text" name="nama[]" placeholder="Nama Siswa" required class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs text-gray-600 sm:hidden">NISN</label>
                        <input type="text" name="nisn[]" placeholder="NISN" required class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs text-gray-600 sm:hidden">Kelas</label>
                        <input type="text" name="kelas[]" placeholder="Kelas" required class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                    </div>
                    <div class="sm:col-span-3 flex justify-end">
                        <button type="button" class="remove-row text-red-600 hover:text-red-800 px-3 py-1 text-sm">
                            <i class="fas fa-times mr-1"></i>Hapus
                        </button>
                    </div>
                `;
                siswaDispensasiContainer.appendChild(newRow);
                
                // Add remove functionality
                const removeBtn = newRow.querySelector('.remove-row');
                removeBtn.addEventListener('click', function() {
                    newRow.remove();
                });
            });
        }

        // Dynamic fields for Surat Panggilan Orang Tua - Guru Ditemui
        const addGuruDitemuiBtn = document.getElementById('add-guru-ditemui');
        const guruDitemuiContainer = document.getElementById('guru-ditemui-container');
        if (addGuruDitemuiBtn) {
            addGuruDitemuiBtn.addEventListener('click', function() {
                const newRow = document.createElement('div');
                newRow.classList.add('guru-ditemui-row', 'p-4', 'bg-gray-50', 'rounded-lg');
                newRow.innerHTML = `
                    <div class="flex space-x-3">
                        <input type="text" name="guru_ditemui[]" placeholder="Nama Guru yang Ditemui" required class="flex-1 px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                        <button type="button" class="remove-row text-red-600 hover:text-red-800 px-3 py-1 text-sm flex-shrink-0">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `;
                guruDitemuiContainer.appendChild(newRow);
                
                // Add remove functionality
                const removeBtn = newRow.querySelector('.remove-row');
                removeBtn.addEventListener('click', function() {
                    newRow.remove();
                });
            });
        }

        // Dynamic fields for Surat Panggilan Orang Tua - Siswa dan Ortu
        const addSiswaOrtuBtn = document.getElementById('add-siswa-ortu');
        const siswaOrtuContainer = document.getElementById('siswa-ortu-container');
        if (addSiswaOrtuBtn) {
            addSiswaOrtuBtn.addEventListener('click', function() {
                const newRow = document.createElement('div');
                newRow.classList.add('siswa-ortu-row', 'space-y-3', 'sm:space-y-0', 'sm:grid', 'sm:grid-cols-3', 'sm:gap-4', 'p-4', 'bg-gray-50', 'rounded-lg');
                newRow.innerHTML = `
                    <div class="space-y-1">
                        <label class="block text-xs text-gray-600 sm:hidden">Nama Siswa</label>
                        <input type="text" name="nama_siswa[]" placeholder="Nama Siswa" required class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs text-gray-600 sm:hidden">Kelas</label>
                        <input type="text" name="kelas[]" placeholder="Kelas" required class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs text-gray-600 sm:hidden">Nama Orang Tua</label>
                        <input type="text" name="nama_ortu[]" placeholder="Nama Orang Tua" required class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                    </div>
                    <div class="sm:col-span-3 flex justify-end">
                        <button type="button" class="remove-row text-red-600 hover:text-red-800 px-3 py-1 text-sm">
                            <i class="fas fa-times mr-1"></i>Hapus
                        </button>
                    </div>
                `;
                siswaOrtuContainer.appendChild(newRow);
                
                // Add remove functionality
                const removeBtn = newRow.querySelector('.remove-row');
                removeBtn.addEventListener('click', function() {
                    newRow.remove();
                });
            });
        }

        // Enhanced mobile touch experience
        document.addEventListener('DOMContentLoaded', function() {
            // Add touch feedback for mobile devices
            const interactiveElements = document.querySelectorAll('button, input, select, textarea');
            
            interactiveElements.forEach(element => {
                element.addEventListener('touchstart', function() {
                    if (window.innerWidth <= 768) {
                        this.style.transform = 'scale(0.98)';
                    }
                });
                
                element.addEventListener('touchend', function() {
                    if (window.innerWidth <= 768) {
                        this.style.transform = 'scale(1)';
                    }
                });
            });
            
            // Smooth scroll to validation errors
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('invalid', function(e) {
                    e.preventDefault();
                    const firstInvalid = form.querySelector(':invalid');
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        firstInvalid.focus();
                    }
                }, true);
            }
        });

        // Prevent zoom on input focus for iOS
        if (/iPad|iPhone|iPod/.test(navigator.userAgent)) {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    if (this.style.fontSize !== '16px') {
                        this.style.fontSize = '16px';
                    }
                });
            });
        }
    </script>
</body>
</html>