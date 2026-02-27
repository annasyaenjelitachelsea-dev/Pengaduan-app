<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class AdminPengaduanController extends Controller
{
   public function index(Request $request)
{
    $query = Pengaduan::with('user');

    // Urut berdasarkan nama A-Z
    if ($request->sort == 'nama') {
        $query->join('users', 'pengaduans.user_id', '=', 'users.id')
              ->orderBy('users.name', 'asc')
              ->select('pengaduans.*');
    }

    // Urut berdasarkan tanggal terbaru
    elseif ($request->sort == 'tanggal') {
        $query->orderBy('created_at', 'desc');
    }

    // Default (terbaru dulu)
    else {
        $query->orderBy('created_at', 'desc');
    }

    $pengaduan = $query->get();

    return view('admin.pengaduan.index', compact('pengaduan'));
}

    public function show($id)
{
    $pengaduan = Pengaduan::with('user')->findOrFail($id);
    return view('admin.pengaduan.show', compact('pengaduan'));
}

public function update(Request $request, $id)
{
    $pengaduan = Pengaduan::findOrFail($id);

    $pengaduan->status = $request->status;
    $pengaduan->tanggapan_admin = $request->tanggapan_admin;
    $pengaduan->save();

    return redirect()->back()->with('success', 'Tanggapan berhasil disimpan');
}
}

