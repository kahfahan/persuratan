<?php

namespace App\Http\Controllers;

class DashboardGuruController extends Controller
{
    public function index()
    {
        $letter_requests = [
            [
                'id' => 1,
                'type' => 'Surat Perintah Tugas',
                'date' => '2025-08-25',
                'status' => 'approved',
                'approved_by' => 'KTU',
                'processed_by_tu' => true
            ],
            [
                'id' => 2,
                'type' => 'Surat Dispensasi',
                'date' => '2025-08-26',
                'status' => 'pending',
                'approved_by' => null,
                'processed_by_tu' => false
            ]
        ];

        $letter_types = [
            'surat-perintah-tugas' => 'Surat Perintah Tugas',
            'surat-dispensasi' => 'Surat Dispensasi',
            'surat-panggilan-ortu' => 'Surat Panggilan Orang Tua'
        ];

        return view('dashboards.guru', compact('letter_requests', 'letter_types'));
    }

    public function handleAction(Request $request)
    {
        // Logic untuk POST jika ada
        return redirect()->back()->with('message', 'Aksi berhasil!');
    }
}