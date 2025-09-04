<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardTuController extends Controller
{
    public function index()
    {
        $approved_letters = [
            [
                'id' => 1,
                'teacher' => 'Maya Sari',
                'nip' => '197801012005012001',
                'type' => 'Surat Tugas',
                'subject' => 'Matematika',
                'approved_date' => '2025-08-26',
                'approved_by' => 'KTU',
                'status' => 'need_processing',
                'keperluan' => 'Pelatihan Kurikulum Merdeka di Jakarta',
                'tempat' => 'Hotel Mercure Jakarta',
                'tanggal_tugas' => '2025-09-01',
                'waktu' => '08:00 - 16:00'
            ],
            [
                'id' => 2,
                'teacher' => 'Eko Prasetyo', 
                'nip' => '198205152008011002',
                'type' => 'Surat Keterangan',
                'subject' => 'Fisika',
                'approved_date' => '2025-08-25',
                'approved_by' => 'KTU',
                'status' => 'processing',
                'jenis_keterangan' => 'Keterangan Aktif Mengajar',
                'keperluan' => 'Persyaratan beasiswa S2',
                'ditujukan' => 'LPDP Kemenkeu RI'
            ]
        ];

        $completed_letters = [
            [
                'id' => 3,
                'teacher' => 'Siti Nurjanah',
                'type' => 'Surat Izin',
                'completed_date' => '2025-08-26',
                'status' => 'ready_pickup',
                'pickup_notified' => true
            ]
        ];

        return view('dashboards.tu', compact('approved_letters', 'completed_letters'));
    }

    public function handleAction(Request $request)
    {
        $action = $request->action;
        $letter_id = $request->letter_id;

        if ($action === 'start_process') {
            return redirect()->back()->with('message', 'Proses pembuatan surat dimulai. Status telah diupdate.');
        } elseif ($action === 'complete') {
            return redirect()->back()->with('message', 'Surat berhasil diselesaikan. Notifikasi telah dikirim ke guru untuk pengambilan.');
        }

        return redirect()->back();
    }
}