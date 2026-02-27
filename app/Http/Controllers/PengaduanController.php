<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengaduan;

class PengaduanController extends Controller
{
    // halaman siswa - list pengaduan
   public function index(Request $request)
{
    $query = Pengaduan::query();

    if ($request->search) {
        $query->where('nama', 'like', '%' . $request->search . '%')
              ->orWhere('judul', 'like', '%' . $request->search . '%');
    }

    if ($request->status) {
        $query->where('status', $request->status);
    }

    $pengaduan = $query->orderBy('tanggal_pengajuan', 'desc')->get();

    return view('admin.pengaduan.index', compact('pengaduan'));
}
    // form tambah pengaduan
    public function create()
    {
        return view('siswa.pengaduan.create');
    }

    // simpan pengaduan
   public function store(Request $request)
{
    $request->validate([
        'judul' => 'required',
        'kategori' => 'required',
        'lokasi' => 'required',
        'deskripsi' => 'required',
        'foto' => 'image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $fotoPath = null;
    if ($request->hasFile('foto')) {
        $fotoPath = $request->file('foto')->store('pengaduan', 'public');
    }

    Pengaduan::create([
        'user_id' => Auth::id(),
        'judul' => $request->judul,
        'tanggal_pengajuan' => $request->tanggal_pengajuan,
        'kategori' => $request->kategori,
        'lokasi' => $request->lokasi,
        'deskripsi' => $request->deskripsi,
        'foto' => $fotoPath,
        'status' => 'pending'
    ]);

    return redirect()->route('siswa.dashboard')->with('success', 'Pengaduan berhasil dikirim!');
}

    // detail pengaduan
    public function show($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('siswa.pengaduan.show', compact('pengaduan'));
    }

    // hapus pengaduan
    public function destroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

    $pengaduan->delete();

    return redirect()->route('siswa.pengaduan.index')
                     ->with('success', 'Pengaduan berhasil dihapus');
    }
}
