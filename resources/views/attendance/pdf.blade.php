<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1a1a2e; padding-bottom: 15px; }
        .header h1 { font-size: 18px; margin: 0; color: #1a1a2e; }
        .header p { margin: 5px 0 0; color: #666; }
        .info { margin-bottom: 15px; font-size: 11px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #1a1a2e; color: #fff; padding: 8px 10px; text-align: left; font-size: 11px; }
        td { padding: 7px 10px; border-bottom: 1px solid #ddd; font-size: 11px; }
        tr:nth-child(even) { background: #f8f9fa; }
        .status-hadir { color: #10b981; font-weight: bold; }
        .status-terlambat { color: #f59e0b; font-weight: bold; }
        .status-alpha { color: #ef4444; font-weight: bold; }
        .footer { text-align: center; margin-top: 30px; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 SmartFace Attendance</h1>
        <p>Laporan Rekap Absensi Siswa</p>
    </div>

    <div class="info">
        <p><strong>Periode:</strong> {{ $dateFrom }} s/d {{ $dateTo }}</p>
        <p><strong>Tanggal Export:</strong> {{ now()->format('d/m/Y H:i') }}</p>
        <p><strong>Total Data:</strong> {{ $attendances->count() }} record</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Jam Masuk</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $i => $att)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $att->date->format('d/m/Y') }}</td>
                <td>{{ $att->student->nis ?? '-' }}</td>
                <td>{{ $att->student->name ?? '-' }}</td>
                <td>{{ $att->student->classroom->name ?? '-' }}</td>
                <td>{{ $att->check_in_time ?? '-' }}</td>
                <td class="status-{{ $att->status }}">{{ ucfirst($att->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh SmartFace Attendance System — {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
