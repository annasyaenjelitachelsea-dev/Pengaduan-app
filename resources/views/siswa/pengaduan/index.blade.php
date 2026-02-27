<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaduan Saya</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
     <style>
        /* TABEL */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #4f6f52;
            color: white;
        }

        thead th {
            padding: 14px;
            text-align: center;
        }

        tbody td {
            padding: 18px 12px;
            text-align: center;
            border-bottom: 1px solid #e5e5e5;
        }

        tbody tr:hover {
            background: #f9f9f9;
            transition: 0.2s;
        }

        .foto-table {
            width: 85px;
            height: 85px;
            object-fit: cover;
            border-radius: 12px;
            border: 3px solid #ddd;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            color: white;
        }

        .status-menunggu { background: #e6a23c; }
        .status-diproses { background: #409eff; }
        .status-selesai { background: #67c23a; }
        .status-ditolak { background: #f56c6c; }

        .detail-link {
            color: #6c2bd9;
            text-decoration: none;
            font-weight: 500;
        }

        .detail-link:hover {
            text-decoration: underline;
        }
    </style>

</head>
<body>
   
@php
    $pengaduan = $pengaduan ?? collect();
@endphp

<div class="container">

    {{-- Header --}}
    <div class="header">
        <h2>📢 Pengaduan Saya</h2>
        <div class="header-user">
    <p>Login sebagai: <b>Siswa</b><b>{{ session('user_name') }}</b></p>

    <a href="/logout" class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin ingin logout?')">
        Logout
    </a>
</div>

    </div>

    {{-- Tombol --}}
    <div class="action-bar">
        <a href="/siswa/pengaduan/create" class="btn btn-primary">
            + Buat Pengaduan
        </a>
    </div>

    {{-- Alert --}}
    @if (session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
          <tbody>
@forelse($data as $item)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $item->judul }}</td>

    <td>
        <span class="status-badge 
            @if($item->status == 'menunggu') status-menunggu
            @elseif($item->status == 'diproses') status-diproses
            @elseif($item->status == 'selesai') status-selesai
            @elseif($item->status == 'ditolak') status-ditolak
            @endif">
            {{ $item->status }}
        </span>
    </td>

    <td>
        @if($item->foto)
        <img src="{{ asset('uploads/'.$item->foto) }}">
        @endif
    </td>
@if(session('success'))
    <div style="color: green; margin-bottom: 10px;">
        {{ session('success') }}
    </div>
@endif
    <td>
    <a href="{{ route('siswa.pengaduan.show', $item->id) }}"
       style="color: purple; margin-right: 10px;">
        Detail
    </a>

    <form action="{{ route('siswa.pengaduan.destroy', $item->id) }}"
          method="POST"
          style="display:inline;">
        @csrf
        @method('DELETE')

        <button type="submit"
                onclick="return confirm('Yakin ingin menghapus pengaduan ini?')"
                style="border:none; background:none; color:red; cursor:pointer;">
            Hapus
        </button>
    </form>
</td>
</tr>
@empty
<tr>
    <td colspan="5" style="text-align:center;">
        Belum ada pengaduan
    </td>
</tr>
@endforelse
</tbody>
        </table>
    </div>

</div>

</body>
</html>
