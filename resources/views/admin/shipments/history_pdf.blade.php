<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 10px; }
        .subtitle { font-size: 12px; color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">PT Buana Cahaya Raya - BCR Logistik</div>
        <div class="subtitle">Laporan Tracking Barang - History</div>
        <div class="subtitle">Dicetak: {{ now()->format('d M Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No AWB</th>
                <th>Penerima</th>
                <th>Kurir</th>
                <th>Delivered At</th>
                <th>Service</th>
            </tr>
        </thead>
        <tbody>
            @forelse($shipments as $s)
            <tr>
                <td>{{ $s->tracking_number }}</td>
                <td>{{ $s->receiver_name }}</td>
                <td>{{ $s->courier }}</td>
                <td>{{ optional($s->delivered_at)->format('d M Y H:i') }}</td>
                <td>{{ $s->service_code }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>


