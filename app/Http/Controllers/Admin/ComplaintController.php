<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = Aspirasi::with('siswa', 'kategori')->get();
        return view('admin.complaints.index', compact('complaints'));
    }

    public function update(Request $request, $id)
    {
        $complaint = Aspirasi::findOrFail($id);
        $complaint->update([
            'status' => $request->status,
            'feedback' => $request->feedback,
        ]);

        return redirect()->back()->with('success', 'Status pengaduan berhasil diperbarui!');
    }
}
