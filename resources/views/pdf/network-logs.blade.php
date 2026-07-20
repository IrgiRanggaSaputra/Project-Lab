<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kualitas Jaringan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            color: #333;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #334155;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 18px;
            margin: 0;
            color: #0f172a;
        }
        .header p {
            margin: 5px 0 0;
            color: #64748b;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .meta-info {
            margin-bottom: 15px;
            font-size: 10px;
            color: #475569;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 8px 10px;
            font-size: 9px;
            text-transform: uppercase;
        }
        td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 10px;
        }
        tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-excellent {
            background-color: #d1fae5;
            color: #065f46;
        }
        .badge-good {
            background-color: #fef3c7;
            color: #92400e;
        }
        .badge-bad {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PEMANTAUAN KUALITAS JARINGAN</h1>
        <p>Project Lab Portal - Rekapitulasi Data Log Pengujian</p>
    </div>

    <div class="meta-info">
        Tanggal Ekspor: {{ date('d-m-Y H:i') }}<br>
        Dicetak Oleh: {{ Auth::user()->name }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="12%">Siklus</th>
                <th width="12%">Tanggal</th>
                <th width="10%">Hari</th>
                <th width="28%">Lantai / Lokasi</th>
                <th width="10%" class="text-center">Status</th>
                <th width="8%" class="text-right">Ping</th>
                <th width="10%" class="text-right">Download</th>
                <th width="10%" class="text-right">Upload</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->hari_group }}</td>
                    <td>{{ $log->tanggal ? $log->tanggal->format('d-m-Y') : '-' }}</td>
                    <td>{{ $log->hari }}</td>
                    <td><strong>{{ $log->location ? $log->location->nama_lokasi : '-' }}</strong></td>
                    <td class="text-center">
                        <span class="badge badge-{{ strtolower($log->status) }}">
                            {{ $log->status }}
                        </span>
                    </td>
                    <td class="text-right">{{ $log->ping !== null ? number_format($log->ping, 1) . ' ms' : '-' }}</td>
                    <td class="text-right">{{ $log->download !== null ? number_format($log->download, 1) . ' Mbps' : '-' }}</td>
                    <td class="text-right">{{ $log->upload !== null ? number_format($log->upload, 1) . ' Mbps' : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px; color: #94a3b8;">
                        Tidak ada data log jaringan terdaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Laporan Pemantauan Kualitas Jaringan Portal - Halaman 1 dari 1
    </div>
</body>
</html>
