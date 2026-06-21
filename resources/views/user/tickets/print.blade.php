<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Tiket - {{ $ticket->ticket_code }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f0f2f5;
        }
        .ticket-print {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .ticket-header {
            background: linear-gradient(135deg, #2e7d32, #1b5e20);
            color: white;
            padding: 20px;
            text-align: center;
        }
        .ticket-header h2 {
            margin: 0;
            font-size: 1.5rem;
        }
        .ticket-body {
            padding: 20px;
        }
        .detail-row {
            display: flex;
            margin-bottom: 12px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 8px;
        }
        .detail-label {
            width: 120px;
            font-weight: 600;
            color: #555;
        }
        .detail-value {
            flex: 1;
            color: #333;
        }
        .ticket-code {
            background: #f5f5f5;
            padding: 12px;
            text-align: center;
            font-family: monospace;
            font-size: 1.2rem;
            letter-spacing: 2px;
            border-radius: 8px;
            margin: 15px 0;
        }
        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .status-active { background: #c8e6c9; color: #2e7d32; }
        .status-used { background: #e0e0e0; color: #616161; }
        .status-cancelled { background: #ffcdd2; color: #c62828; }
        .footer {
            text-align: center;
            padding: 15px;
            background: #f9f9f9;
            font-size: 0.7rem;
            color: #777;
        }
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
        .btn-print {
            display: block;
            width: 200px;
            margin: 20px auto;
            padding: 10px;
            background: #2e7d32;
            color: white;
            text-align: center;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="ticket-print">
        <div class="ticket-header">
            <h2>E-TIKET WISATA</h2>
            <p>{{ $ticket->reservation->package->name ?? 'Paket Wisata' }}</p>
        </div>
        <div class="ticket-body">
            <div class="ticket-code">
                {{ $ticket->ticket_code }}
            </div>
            <div class="detail-row">
                <div class="detail-label">Nama Pemesan</div>
                <div class="detail-value">{{ $ticket->reservation->user->name ?? '-' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Tanggal Kunjungan</div>
                <div class="detail-value">
                    {{ $ticket->reservation->schedule ? \Carbon\Carbon::parse($ticket->reservation->schedule->visit_date)->translatedFormat('d F Y') : '-' }}
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Waktu</div>
                <div class="detail-value">
                    {{ $ticket->reservation->schedule->start_time ?? '-' }} – {{ $ticket->reservation->schedule->end_time ?? '-' }}
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Jumlah Peserta</div>
                <div class="detail-value">{{ $ticket->reservation->num_persons }} Orang</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    @php
                        $statusClass = match($ticket->status) {
                            'active' => 'status-active',
                            'used' => 'status-used',
                            'cancelled' => 'status-cancelled',
                            default => 'status-active'
                        };
                        $statusText = match($ticket->status) {
                            'active' => 'Valid / Belum Digunakan',
                            'used' => 'Sudah Digunakan',
                            'cancelled' => 'Dibatalkan',
                            default => 'Valid'
                        };
                    @endphp
                    <span class="status {{ $statusClass }}">{{ $statusText }}</span>
                </div>
            </div>
        </div>
        <div class="footer">
            <p>Scan QR code di pintu masuk untuk validasi</p>
            <p>© {{ date('Y') }} Cheppy Farm - Edu Wisata Baduy Luar</p>
        </div>
    </div>
    <button class="btn-print no-print" onclick="window.print()"><i class="fas fa-print"></i> Cetak Tiket</button>
    <script>
        // Otomatis buka print dialog jika diinginkan
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>