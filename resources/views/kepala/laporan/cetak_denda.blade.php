<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Denda</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @page {
            size: A4;
            margin: 15mm 12mm;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px;
            color: #1a1a1a;
            line-height: 1.5;
        }

        /* Header */
        .report-header {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .report-header h1 {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .report-header h2 {
            font-size: 14px;
            font-weight: 600;
            color: #444;
        }

        /* Info row */
        .report-info {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 14px;
            font-size: 11px;
        }

        .report-info .info-item {
            display: inline-block;
            margin-right: 20px;
        }

        .report-info .info-item strong {
            color: #333;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        thead th {
            background: #f0f0f0;
            border: 1px solid #999;
            padding: 7px 8px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            text-align: center;
            color: #333;
        }

        tbody td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            font-size: 11px;
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        /* Total row */
        .total-row td {
            font-weight: 700;
            background: #f0f0f0;
            border-top: 2px solid #999;
        }

        /* Footer */
        .report-footer {
            margin-top: 20px;
            font-size: 10px;
            color: #888;
            text-align: right;
        }

        /* Print specific */
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
        }

        /* Print button (visible on screen only) */
        .print-btn {
            position: fixed;
            top: 16px;
            right: 16px;
            padding: 8px 20px;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .print-btn:hover { background: #4338ca; }
    </style>
</head>
<body>

    <button class="print-btn no-print" onclick="window.print()">Cetak</button>

    <div class="report-header">
        <h1>Perpustakaan Digital</h1>
        <h2>Laporan Denda</h2>
    </div>

    <div class="report-info">
        @if(request('nama'))
            <span class="info-item"><strong>Nama:</strong> {{ request('nama') }}</span>
        @endif
        @if(request('buku'))
            <span class="info-item"><strong>Buku:</strong> {{ request('buku') }}</span>
        @endif
        @if(request('status'))
            <span class="info-item"><strong>Status:</strong> {{ ucfirst(request('status')) }}</span>
        @endif
        <span class="info-item">
            <strong>Dicetak:</strong> {{ now()->format('d-m-Y H:i') }}
        </span>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama</th>
                <th width="30%">Buku</th>
                <th width="20%">Denda</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @php $totalDenda = 0; @endphp
            @forelse($data as $i => $d)
                @php $totalDenda += $d->denda; @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $d->user->name }}</td>
                    <td>{{ $d->buku->judul }}</td>
                    <td class="text-right">Rp {{ number_format($d->denda, 0, ',', '.') }}</td>
                    <td class="text-center">{{ ucfirst($d->status_pembayaran) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 20px; color: #999;">Tidak ada data</td>
                </tr>
            @endforelse

            @if(count($data) > 0)
            <tr class="total-row">
                <td colspan="3" class="text-right">Total Denda:</td>
                <td class="text-right">Rp {{ number_format($totalDenda, 0, ',', '.') }}</td>
                <td></td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="report-footer">
        <p>Total data: {{ count($data) }} &mdash; Dicetak pada {{ now()->format('d F Y, H:i') }}</p>
    </div>

</body>
</html>
