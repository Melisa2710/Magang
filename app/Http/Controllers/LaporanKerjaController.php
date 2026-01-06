<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaporanKerja;
use App\Services\TelegramService;

class LaporanKerjaController extends Controller
{
    public function index()
    {
        return view('laporan.index', [
            'data' => LaporanKerja::with('user')->latest()->get()
        ]);
    }

    public function create()
    {
        return view('laporan.create');
    }

    public function store(Request $request)
    {
        $laporan = LaporanKerja::create([
            'user_id' => $request->user()->id,
            'tanggal' => $request->tanggal,
            'lokasi' => $request->lokasi,
            'jenis_pekerjaan' => $request->jenis_pekerjaan,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        TelegramService::sendMessage(
            " *LAPORAN KERJA*\n".
            " {$laporan->user->name}\n".
            " {$laporan->tanggal}\n".
            " {$laporan->lokasi}\n".
            " {$laporan->jenis_pekerjaan}\n".
            " {$laporan->deskripsi}"
        );

        return redirect('/laporan')->with('success','Laporan terkirim');
    }

}
