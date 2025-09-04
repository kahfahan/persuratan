<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard KTU - Sistem Persuratan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Custom scrollbar untuk semua device */
        .custom-scroll::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }
        .custom-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .custom-scroll::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 2px;
        }
        .custom-scroll::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        
        /* Animasi untuk modal */
        .modal-enter {
            animation: modalEnter 0.3s ease-out;
        }
        
        @keyframes modalEnter {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        /* Custom break untuk text panjang */
        .break-word {
            word-wrap: break-word;
            overflow-wrap: break-word;
            hyphens: auto;
        }

        /* Responsive font sizes */
        .text-responsive-xs { font-size: clamp(0.6rem, 2vw, 0.75rem); }
        .text-responsive-sm { font-size: clamp(0.75rem, 2.5vw, 0.875rem); }
        .text-responsive-base { font-size: clamp(0.875rem, 3vw, 1rem); }
        .text-responsive-lg { font-size: clamp(1rem, 3.5vw, 1.125rem); }
        .text-responsive-xl { font-size: clamp(1.125rem, 4vw, 1.25rem); }
        .text-responsive-2xl { font-size: clamp(1.25rem, 5vw, 1.5rem); }
        .text-responsive-3xl { font-size: clamp(1.5rem, 6vw, 1.875rem); }

        /* Improved button touch targets for mobile */
        .btn-touch {
            min-height: 44px;
            min-width: 44px;
        }

        /* Safe area padding untuk iPhone */
        .safe-area-padding {
            padding-left: max(1rem, env(safe-area-inset-left));
            padding-right: max(1rem, env(safe-area-inset-right));
        }

        /* Smooth transitions */
        .transition-all {
            transition: all 0.2s ease-in-out;
        }

        /* Hover effects yang disabled di touch device */
        @media (hover: hover) {
            .hover-lift:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            }
        }

        /* Layout improvements untuk landscape mobile */
        @media screen and (max-height: 500px) and (orientation: landscape) {
            .landscape-compact {
                padding-top: 0.5rem;
                padding-bottom: 0.5rem;
            }
            .landscape-compact .welcome-card {
                padding: 1rem;
            }
            .landscape-compact .stats-card {
                padding: 0.75rem;
            }
        }

        /* Fixes untuk very small screens */
        @media screen and (max-width: 320px) {
            .ultra-small {
                font-size: 0.7rem;
            }
            .ultra-small-padding {
                padding: 0.5rem;
            }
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
                        <p class="text-sm text-gray-600">Dashboard KTU</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-600">KTU</p>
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
            <p class="opacity-90 text-sm sm:text-base">Kelola permohonan surat dengan mudah dan efisien.</p>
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
                        @foreach($pending_requests as $request)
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
            <div class="modal-content modal-enter">
                <div class="modal-header">
                    <h3 class="text-base sm:text-lg font-bold text-gray-900">Konfirmasi Persetujuan</h3>
                    <button onclick="closeModal('approvalModal')" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="flex items-center justify-center mb-4 sm:mb-6">
                        <i class="fas fa-check-circle text-green-500 text-4xl"></i>
                    </div>
                    <p class="text-center text-gray-700 text-sm sm:text-base mb-4 sm:mb-6">
                        Apakah Anda yakin ingin menyetujui <span id="approvalRequestType" class="font-semibold"></span> 
                        dari <span id="approvalTeacherName" class="font-semibold"></span>?
                    </p>
                    <form method="POST" action="{{ route('dashboard.ktu.handleAction') }}">
                        @csrf
                        <input type="hidden" name="action" value="approve">
                        <input type="hidden" name="request_id" id="approvalRequestId">
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Tambahan</label>
                            <textarea name="ktu_note" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm"
                                      placeholder="Catatan tambahan (opsional)..."></textarea>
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
        </div>

        <!-- Modal Rejection -->
        <div class="modal hidden" id="rejectionModal">
            <div class="modal-content modal-enter">
                <div class="modal-header">
                    <h3 class="text-base sm:text-lg font-bold text-gray-900">Konfirmasi Penolakan</h3>
                    <button onclick="closeModal('rejectionModal')" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="flex items-center justify-center mb-4 sm:mb-6">
                        <i class="fas fa-times-circle text-red-500 text-4xl"></i>
                    </div>
                    <p class="text-center text-gray-700 text-sm sm:text-base mb-4 sm:mb-6">
                        Apakah Anda yakin ingin menolak <span id="rejectionRequestType" class="font-semibold"></span> 
                        dari <span id="rejectionTeacherName" class="font-semibold"></span>?
                    </p>
                    <form method="POST" action="{{ route('dashboard.ktu.handleAction') }}">
                        @csrf
                        <input type="hidden" name="action" value="reject">
                        <input type="hidden" name="request_id" id="rejectionRequestId">
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan <span class="text-red-500">*</span></label>
                            <textarea name="rejection_reason" rows="3" required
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
        </div>

        <!-- Approved Requests -->
        <div class="activity-card">
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 sm:mb-6 flex items-center">
                <i class="fas fa-check-circle text-green-600 mr-2 sm:mr-3"></i>Surat yang Telah Disetujui
            </h3>
            <div class="responsive-table">
                <table class="w-full">
                    <thead>
                        <tr>
                            <th>Guru</th>
                            <th>Jenis Surat</th>
                            <th>Tanggal Persetujuan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($approved_requests as $request)
                            <tr>
                                <td class="font-medium text-sm sm:text-base">{{ $request['teacher'] }}</td>
                                <td class="text-sm sm:text-base">{{ $request['type'] }}</td>
                                <td class="text-sm text-gray-600">{{ $request['date_approved'] }}</td>
                                <td>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check mr-1"></i>Disetujui
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        // PERBAIKAN: Fungsi untuk menangani form submission dengan loading state
        function handleFormSubmit(form) {
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Set loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Memproses...';
            
            // Reset button setelah 5 detik jika tidak redirect
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }, 5000);
            
            return true; // Allow form submission
        }

        function openApprovalModal(requestId, teacherName, requestType) {
            console.log('Opening approval modal for:', requestId, teacherName, requestType); // Debug log
            
            document.getElementById('approvalRequestId').value = requestId;
            document.getElementById('approvalTeacherName').textContent = teacherName;
            document.getElementById('approvalRequestType').textContent = requestType;
            document.getElementById('approvalModal').classList.remove('hidden');
            
            // Prevent body scroll when modal is open
            document.body.style.overflow = 'hidden';
            
            // Focus pada tombol setujui untuk accessibility
            setTimeout(() => {
                document.getElementById('approveBtn').focus();
            }, 100);
        }

        function openRejectionModal(requestId, teacherName, requestType) {
            console.log('Opening rejection modal for:', requestId, teacherName, requestType); // Debug log
            
            document.getElementById('rejectionRequestId').value = requestId;
            document.getElementById('rejectionTeacherName').textContent = teacherName;
            document.getElementById('rejectionRequestType').textContent = requestType;
            document.getElementById('rejectionModal').classList.remove('hidden');
            
            // Prevent body scroll when modal is open
            document.body.style.overflow = 'hidden';
            
            // Focus pada textarea untuk user experience yang lebih baik
            setTimeout(() => {
                document.querySelector('textarea[name="rejection_reason"]').focus();
            }, 100);
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('hidden');
                
                // Restore body scroll when modal is closed
                document.body.style.overflow = 'auto';
                
                // Reset form jika ada
                const form = modal.querySelector('form');
                if (form) {
                    form.reset();
                    // Reset button state
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        const icon = submitBtn.querySelector('i');
                        const text = submitBtn.dataset.action === 'approve' ? 'Setujui' : 'Tolak';
                        const iconClass = submitBtn.dataset.action === 'approve' ? 'fa-check' : 'fa-times';
                        submitBtn.innerHTML = `<i class="fas ${iconClass} mr-1"></i>${text}`;
                    }
                }
            }
        }

        // Close modal when clicking outside
        document.getElementById('approvalModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal('approvalModal');
            }
        });

        document.getElementById('rejectionModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal('rejectionModal');
            }
        });

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal('approvalModal');
                closeModal('rejectionModal');
            }
        });

        // PERBAIKAN: Validasi form rejection sebelum submit
        document.addEventListener('DOMContentLoaded', function() {
            const rejectionForm = document.querySelector('#rejectionModal form');
            if (rejectionForm) {
                rejectionForm.addEventListener('submit', function(e) {
                    const textarea = this.querySelector('textarea[name="rejection_reason"]');
                    if (!textarea.value.trim()) {
                        e.preventDefault();
                        alert('Alasan penolakan harus diisi!');
                        textarea.focus();
                        return false;
                    }
                });
            }

            /* Auto-hide success message setelah 5 detik
            const successMessage = document.querySelector('.bg-green-50');
            if (successMessage) {
                setTimeout(function() {
                    successMessage.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
                    successMessage.style.opacity = '0';
                    successMessage.style.transform = 'translateY(-10px)';
                    setTimeout(function() {
                        successMessage.remove();
                    }, 500);
                }, 5000);
            } */

            // Set button data attributes for proper reset
            document.getElementById('approveBtn').dataset.action = 'approve';
            document.getElementById('rejectBtn').dataset.action = 'reject';
        });

        // Improved touch handling untuk mobile devices
        let touchStartY = 0;
        document.addEventListener('touchstart', function(e) {
            touchStartY = e.touches[0].clientY;
        });

        document.addEventListener('touchmove', function(e) {
            // Prevent rubber band scrolling on iOS
            if (e.target.closest('.modal-enter')) {
                const touchY = e.touches[0].clientY;
                const touchYDelta = touchStartY - touchY;
                const modal = e.target.closest('.modal-enter');
                
                if (modal.scrollTop === 0 && touchYDelta < 0) {
                    e.preventDefault();
                } else if (modal.scrollHeight - modal.scrollTop === modal.clientHeight && touchYDelta > 0) {
                    e.preventDefault();
                }
            }
        });

        // Handle window resize dan orientation changes
        window.addEventListener('resize', function() {
            updateResponsiveElements();
        });

        window.addEventListener('orientationchange', function() {
            setTimeout(function() {
                updateResponsiveElements();
            }, 100);
        });

        function updateResponsiveElements() {
            const viewportHeight = window.innerHeight;
            const modals = document.querySelectorAll('.modal-enter');
            modals.forEach(modal => {
                modal.style.maxHeight = Math.min(viewportHeight * 0.9, 600) + 'px';
            });
        }

        // Performance optimization: Debounce resize events
        let resizeTimeout;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(updateResponsiveElements, 250);
        });

        // Add haptic feedback untuk supported devices
        function hapticFeedback(type = 'light') {
            if ('vibrate' in navigator) {
                switch(type) {
                    case 'light':
                        navigator.vibrate(10);
                        break;
                    case 'medium':
                        navigator.vibrate(20);
                        break;
                    case 'heavy':
                        navigator.vibrate(40);
                        break;
                }
            }
        }

        // Add haptic feedback ke important buttons
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.bg-green-600, .bg-red-600').forEach(button => {
                button.addEventListener('click', () => hapticFeedback('light'));
            });
        });

        // Prevent zoom on double tap untuk iOS
        let lastTouchEnd = 0;
        document.addEventListener('touchend', function (event) {
            const now = (new Date()).getTime();
            if (now - lastTouchEnd <= 300) {
                event.preventDefault();
            }
            lastTouchEnd = now;
        }, false);

        // Add keyboard navigation support
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Tab') {
                const activeModal = document.querySelector('[id$="Modal"]:not(.hidden)');
                if (activeModal) {
                    const focusableElements = activeModal.querySelectorAll(
                        'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
                    );
                    const firstElement = focusableElements[0];
                    const lastElement = focusableElements[focusableElements.length - 1];

                    if (e.shiftKey) {
                        if (document.activeElement === firstElement) {
                            lastElement.focus();
                            e.preventDefault();
                        }
                    } else {
                        if (document.activeElement === lastElement) {
                            firstElement.focus();
                            e.preventDefault();
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>