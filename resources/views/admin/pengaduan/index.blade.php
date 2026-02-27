<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Data Pengaduan</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #dbe3d0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 95%;
            max-width: 1200px;
            background: white;
            border-radius: 20px;
            padding: 30px 40px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .top h2 {
            margin: 0;
            font-size: 26px;
        }

        .admin-info {
            font-size: 14px;
        }

        .admin-info b {
            color: #4f6f52;
        }

        .admin-info a {
            margin-left: 10px;
            color: #b23b3b;
            text-decoration: none;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 12px;
        }

        thead {
            background-color: #4f6f52;
            color: white;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        tbody tr {
            border-bottom: 1px solid #e0e0e0;
        }

        tbody tr:hover {
            background-color: #f4f6f3;
        }

        .status {
            background-color: #f0ad4e;
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .foto img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #ccc;
        }

        .aksi a {
            background-color: #4f6f52;
            color: white;
            padding: 7px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .aksi a:hover {
            background-color: #3f5c43;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="top">
        <h2>📋 Data Pengaduan Siswa</h2>
        <div class="admin-info">
            Login sebagai: <b>Admin</b>
            <a href="/logout">Logout</a>
        </div>
    </div>
    <div style="margin-bottom:15px;">
    <a href="?sort=tanggal" class="btn btn-sm btn-primary">Urut Tanggal Terbaru</a>
    <a href="?sort=nama" class="btn btn-sm btn-success">Urut Nama A-Z</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Judul</th>
                <th>Tanggal Pengajuan</th>
                <th>Status</th>
                <th>Foto</th>
                <th>Aksi</th>                
            </tr>
        </thead>
        <tbody>
@foreach($pengaduan as $item)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $item->user->name ?? '-' }}</td>
    <td>{{ $item->judul }}</td>
    <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
    <td>
        <span class="status">{{ $item->status }}</span>
    </td>
    <td class="foto">
        @if($item->foto)
            <img src="{{ asset('uploads/'.$item->foto) }}">
        @else
            Tidak ada
        @endif
    </td>
    <td>
        <a href="/admin/pengaduan/{{ $item->id }}" class="btn-detail">Detail</a>
    </td>
</tr>
@endforeach
</tbody>

    </table>

</div>

</body>
</html>
