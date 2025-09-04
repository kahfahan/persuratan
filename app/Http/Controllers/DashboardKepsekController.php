<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardKepsekController extends Controller
{
    public function index()
    {
        $pending_approval = [
            [
                'id' => 1,
                'teacher' => 'Maya Sari',
                'nip' => '197801012005012001',
                'type' => 'Surat Cuti',
                'subject' => 'Matematika',
                'date_requested' => '2025-08-27',
                'approved_by_ktu' => true,
                'reason' => 'Cuti melahirkan',
                'duration' => '3 bulan',
                'priority' => 'high'
            ]
        ];

        $monthly_stats = [
            'total_letters' => 45,
            'approved_by_kepsek' => 12,
            'approved_by_ktu' => 33,
            'rejected' => 0,
            'pending' => 1
        ];

        $recent_activities = [
            [
                'action' => 'approved',
                'teacher' => 'Eko Prasetyo',
                'type' => 'Surat Tugas',
                'date' => '2025-08-26 15:30:00'
            ],
            [
                'action' => 'approved',
                'teacher' => 'Siti Nurjanah',
                'type' => 'Surat Keterangan',
                'date' => '2025-08-25 10:15:00'
            ]
        ];

        return view('dashboards.kepsek', compact('pending_approval', 'monthly_stats', 'recent_activities'));
    }

    public function handleAction(Request $request)
    {
        $action = $request->action;
        $request_id = $request->request_id;

        if ($action === 'approve') {
            return redirect()->back()->with('message', 'Surat berhasil disetujui dan diteruskan ke TU untuk diproses.');
        } elseif ($action === 'reject') {
            return redirect()->back()->with('message', 'Surat ditolak. Notifikasi telah dikirim ke guru yang bersangkutan.');
        }

        return redirect()->back();
    }
}