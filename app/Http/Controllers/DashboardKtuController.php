<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardKtuController extends Controller
{
    public function index()
    {
        $pending_requests = [
            [
                'id' => 1,
                'teacher' => 'Maya Sari',
                'nip' => '197801012005012001',
                'type' => 'Surat Izin',
                'subject' => 'Matematika',
                'date_requested' => '2025-08-27 09:30:00',
                'reason' => 'Keperluan keluarga mendadak',
                'status' => 'pending'
            ],
            [
                'id' => 2,
                'teacher' => 'Eko Prasetyo',
                'nip' => '198205152008011002',
                'type' => 'Surat Tugas',
                'subject' => 'Fisika',
                'date_requested' => '2025-08-27 08:15:00',
                'reason' => 'Pelatihan Kurikulum Merdeka di Jakarta',
                'status' => 'pending'
            ]
        ];

        $approved_requests = [
            [
                'id' => 3,
                'teacher' => 'Siti Nurjanah',
                'type' => 'Surat Keterangan',
                'date_approved' => '2025-08-26',
                'status' => 'approved',
                'forwarded_to_tu' => true
            ]
        ];

        return view('dashboards.ktu', compact('pending_requests', 'approved_requests'));
    }

    public function handleAction(Request $request)
    {
        $action = $request->action;
        $request_id = (int)$request->request_id;

        if (in_array($action, ['approve', 'reject']) && $request_id > 0) {
            if ($action === 'approve') {
                return redirect()->back()->with('message', 'Surat berhasil disetujui dan diteruskan ke TU untuk diproses.');
            } elseif ($action === 'reject') {
                $rejection_reason = $request->rejection_reason ?? '';
                if (!empty($rejection_reason)) {
                    return redirect()->back()->with('message', 'Surat ditolak. Notifikasi telah dikirim ke guru yang bersangkutan.');
                } else {
                    return redirect()->back()->with('message', 'Error: Alasan penolakan harus diisi.');
                }
            }
        }

        return redirect()->back();
    }
}