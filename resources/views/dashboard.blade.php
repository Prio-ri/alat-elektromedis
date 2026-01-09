<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Alat Elektromedis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d6efd;
            --success-color: #198754;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }

        .dashboard-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        .dashboard-header {
            margin-bottom: 30px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 20px;
        }

        .dashboard-header h1 {
            color: #333;
            font-weight: 700;
            margin: 0;
        }

        .dashboard-header p {
            color: #666;
            margin: 10px 0 0 0;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card.baik {
            background: linear-gradient(135deg, #198754 0%, #0d5f35 100%);
        }

        .stat-card.rusak {
            background: linear-gradient(135deg, #dc3545 0%, #9f1c2b 100%);
        }

        .stat-card h3 {
            font-size: 2.5em;
            font-weight: 700;
            margin: 10px 0;
        }

        .stat-card p {
            margin: 0;
            font-size: 0.95em;
            opacity: 0.9;
        }

        .table-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-top: 30px;
        }

        .table-header {
            background: #f8f9fa;
            border-bottom: 2px solid #667eea;
            padding: 20px;
        }

        .table-header h2 {
            color: #333;
            font-weight: 700;
            margin: 0;
        }

        table {
            margin-bottom: 0;
        }

        thead {
            background: #f8f9fa;
            border-bottom: 2px solid #667eea;
        }

        thead th {
            color: #333;
            font-weight: 700;
            padding: 15px;
            border: none;
        }

        tbody td {
            padding: 15px;
            border-color: #e9ecef;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        .kondisi-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9em;
        }

        .kondisi-baik {
            background: #d4edda;
            color: #155724;
        }

        .kondisi-rusak-ringan {
            background: #fff3cd;
            color: #856404;
        }

        .kondisi-rusak-berat {
            background: #f8d7da;
            color: #721c24;
        }

        .no-data {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .no-data i {
            font-size: 3em;
            margin-bottom: 20px;
            color: #ddd;
        }

        .refresh-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .refresh-btn:hover {
            background: #764ba2;
            transform: scale(1.05);
        }

        .api-info {
            background: #e7f3ff;
            border-left: 4px solid #0d6efd;
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
            font-size: 0.9em;
        }

        .api-info strong {
            color: #0d6efd;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 15px;
            }

            .stat-card h3 {
                font-size: 2em;
            }

            table {
                font-size: 0.9em;
            }

            thead th, tbody td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container-lg">
        <div class="dashboard-container">
            <!-- Header -->
            <div class="dashboard-header">
                <h1><i class="bi bi-hospital"></i> Dashboard Alat Elektromedis</h1>
                <p>Kelola dan pantau semua peralatan medis di fasilitas kesehatan</p>
            </div>

            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="stat-card">
                        <i class="bi bi-graph-up" style="font-size: 2em;"></i>
                        <h3>{{ $totalAlat }}</h3>
                        <p>Total Alat</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="stat-card baik">
                        <i class="bi bi-check-circle" style="font-size: 2em;"></i>
                        <h3>{{ $alatBaik }}</h3>
                        <p>Kondisi Baik</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="stat-card rusak">
                        <i class="bi bi-exclamation-triangle" style="font-size: 2em;"></i>
                        <h3>{{ $alatRusak }}</h3>
                        <p>Kondisi Rusak</p>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="table-container">
                <div class="table-header d-flex justify-content-between align-items-center">
                    <h2>Daftar Alat Elektromedis</h2>
                    <button class="refresh-btn" onclick="location.reload()">
                        <i class="bi bi-arrow-clockwise"></i> Segarkan
                    </button>
                </div>

                @if($alatElektromedis->isEmpty())
                    <div class="no-data">
                        <i class="bi bi-inbox"></i>
                        <h3>Tidak ada data</h3>
                        <p>Belum ada alat elektromedis yang terdaftar. Gunakan API untuk menambah data.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th style="width: 20%;">Nama Alat</th>
                                    <th style="width: 20%;">Tipe Alat</th>
                                    <th style="width: 15%;">Kondisi</th>
                                    <th style="width: 20%;">Lokasi</th>
                                    <th style="width: 20%;">Tgl. Ditambahkan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($alatElektromedis as $key => $alat)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td><strong>{{ $alat->nama_alat }}</strong></td>
                                        <td>{{ $alat->tipe_alat }}</td>
                                        <td>
                                            <span class="kondisi-badge kondisi-{{ strtolower(str_replace(' ', '-', $alat->kondisi)) }}">
                                                {{ $alat->kondisi }}
                                            </span>
                                        </td>
                                        <td>{{ $alat->lokasi_alat }}</td>
                                        <td>{{ $alat->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- API Information -->
            <div class="api-info">
                <h5><i class="bi bi-info-circle"></i> Informasi API</h5>
                <p style="margin-top: 10px;"><strong>Base URL:</strong> http://localhost/alat-elektromedis/api/</p>
                <p><strong>Endpoint:</strong> /alat-elektromedis</p>
                <p><strong>Methods:</strong> GET (Read), POST (Create), PUT (Update), DELETE (Delete)</p>
                <p style="margin-bottom: 0;"><strong>Catatan:</strong> Gunakan Postman untuk mengirim request ke API ini. Data akan otomatis tampil di dashboard setelah ditambahkan atau diubah.</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
