<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormSuratController extends Controller
{
    public function index(Request $request)
    {
        $letter_type = $request->query('type', 'surat-perintah-tugas');
        $letter_types = [
            'surat-perintah-tugas' => 'Surat Perintah Tugas',
            'surat-dispensasi' => 'Surat Dispensasi',
            'surat-panggilan-ortu' => 'Surat Panggilan Orang Tua'
        ];

        return view('forms.surat', compact('letter_type', 'letter_types'));
    }

    public function store(Request $request)
    {
        // Proses form submission (data statis untuk sekarang)
        return redirect()->back()->with('success_message', 'Permintaan surat berhasil diajukan dan akan diproses oleh KTU.');
    }
}