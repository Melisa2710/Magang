<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengambilanMaterial;
use App\Services\TelegramService;

class PengambilanMaterialController extends Controller
{
    public function index()
    {
        return view('material.index', [
            'data' => PengambilanMaterial::with('user')->latest()->get()
        ]);
    }

    public function create()
    {
        return view('material.create');
    }

    public function store(Request $request)
    {
        $material = PengambilanMaterial::create([
            'user_id' => $request->user()->id,
            'tanggal' => $request->tanggal,
            'nama_material' => $request->nama_material,
            'jumlah' => $request->jumlah,
            'gudang' => $request->gudang,
            'keterangan' => $request->keterangan
        ]);

        TelegramService::sendMessage(
            "*PENGAMBILAN MATERIAL*\n".
            "{$material->user->name}\n".
            "{$material->nama_material}\n".
            "{$material->jumlah}\n".
            "{$material->gudang}"
        );

        return redirect('/material')->with('success','Material tercatat');
    }
}

