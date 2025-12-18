<!DOCTYPE html>
<html>
<head>
    <title>Laporan Absensi Bulanan - {{ $employee->name }}</title>
    <style>
        /* CSS INLINE KHUSUS UNTUK DOMPDF */
        body {
            font-family: 'Arial', sans-serif;
            font-size: 10pt;
            margin: 0;
            padding: 0;
            color: #000; /* Default color hitam */
        }
        .container {
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 18pt;
            margin: 0;
            color: #000; /* Diubah menjadi hitam */
        }
        .header h2 {
            font-size: 12pt;
            margin: 5px 0 0 0;
            font-weight: normal;
        }
        .header p {
            margin: 2px 0;
            font-size: 10pt;
            color: #555; /* Tetap abu-abu tua */
        }
        .employee-info {
            width: 100%;
            margin-bottom: 20px;
            font-size: 10pt;
        }
        .employee-info td {
            padding: 3px 0;
        }

        /* Summary Box - Ringkasan Statistik */
        .summary-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .summary-box td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            font-size: 9pt;
        }
        .summary-box .label {
            background-color: #e9e9e9;
            font-weight: bold;
            width: 33.3%;
        }
        .summary-box .value {
            font-size: 12pt;
            font-weight: bold;
            color: #000; /* Diubah menjadi hitam */
        }

        /* Tabel Utama */
        table.attendance-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 30px; /* Tambahkan margin bawah untuk ruang di akhir tabel */
        }
        .attendance-table th, .attendance-table td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: center;
        }
        .attendance-table th {
            background-color: #4e73df; /* Warna Header Biru tetap */
            color: white;
            font-size: 9pt;
            text-transform: uppercase;
        }
        .attendance-table td {
            font-size: 8.5pt;
        }
        /* Zebra Striping */
        .attendance-table tbody tr:nth-child(even) {
            background-color: #f7f7f7;
        }

        .activity-note-col {
            text-align: left !important;
        }
        
        .note {
            font-style: italic;
            color: #666;
            margin-top: 20px;
            font-size: 9pt;
            text-align: center;
        }
        
        /* FOOTER SECTION CSS DIHAPUS */
    </style>
</head>
<body>
    <div class="container">

        <!-- HEADER -->
        <div class="header">
            <h1>PT Tunas Zeta Utama</h1>
            <h2>LAPORAN KEHADIRAN KARYAWAN</h2>
            <p>Periode: {{ $dateTitle }}</p>
        </div>

        <!-- INFORMASI KARYAWAN -->
        <table class="employee-info">
            <tr>
                <td style="width: 20%; font-weight: bold;">Nama Karyawan</td>
                <td style="width: 2%;">:</td>
                <td style="width: 40%;"> {{ strtoupper($employee->name) }}</td>
                <td style="width: 20%; font-weight: bold;">Bulan / Tahun</td>
                <td style="width: 2%;">:</td>
                <td style="width: 16%;">{{ \Carbon\Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y') }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Jabatan</td>
                <td>:</td>
                <td>{{ $employee->position ?? '-' }}</td>
                <td style="font-weight: bold;">ID Karyawan</td>
                <td>:</td>
                <td>{{ $employee->id }}</td>
            </tr>
        </table>

        <!-- RINGKASAN STATISTIK -->
        @php
            $totalHadir = $attendances->where('status', 'Hadir')->count();
            $totalSakit = $attendances->where('status', 'Sakit')->count();
            $totalAlpa = $attendances->where('status', 'Alpa')->count();
            $totalIzin = $attendances->where('status', 'Izin')->count();
        @endphp

        <table class="summary-box">
            <tr>
                <td class="label">Total Hadir</td>
                <td class="label">Total Sakit</td>
                <td class="label">Total Izin/Alpa</td>
            </tr>
            <tr>
                <td class="value">{{ $totalHadir }} hari</td>
                <td class="value">{{ $totalSakit }} hari</td>
                <td class="value">{{ $totalAlpa + $totalIzin }} hari</td>
            </tr>
        </table>
        
        <!-- DETAIL TABEL ABSENSI -->
        <table class="attendance-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 15%;">Tanggal</th>
                    <th style="width: 10%;">Masuk</th>
                    <th style="width: 10%;">Pulang</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 50%;">Kegiatan / Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($attendances as $index => $attendance)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($attendance->date)->translatedFormat('d M Y') }}</td>
                    <td>{{ $attendance->time_in ? \Carbon\Carbon::parse($attendance->time_in)->format('H:i') : '-' }}</td>
                    <td>{{ $attendance->time_out ? \Carbon\Carbon::parse($attendance->time_out)->format('H:i') : '-' }}</td>
                    <td>
                        {{-- Warna status dihapus, hanya pakai font-weight bold --}}
                        <span style="font-weight: bold;">{{ $attendance->status }}</span>
                    </td>
                    <td class="activity-note-col">
                        Kegiatan: {{ $attendance->activity ?? '-' }}
                        <br>
                        Catatan: {{ $attendance->note ?? '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data kehadiran ditemukan untuk periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table> 
        <p class="note">
            *Laporan ini dihasilkan secara otomatis oleh sistem.*
        </p>
    </div>
</body>
</html>
