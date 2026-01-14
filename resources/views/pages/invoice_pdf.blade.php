<!DOCTYPE html>
<html>

<head>
    <title>Invoice LX CAR</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .invoice-info {
            margin-top: 20px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>LX CAR - LUXURY EXPERIENCE</h1>
        <p>Dealer Mobil Premium Terpercaya</p>
    </div>

    <div class="invoice-info">
        <p><strong>Nomor Invoice:</strong> {{ $transaction->invoice_code }}</p>
        <p><strong>Tanggal:</strong> {{ $transaction->created_at->format('d M Y') }}</p>
        <p><strong>Pembeli:</strong> {{ $transaction->user->name }}</p>
    </div>

    <table class="table">
        <thead>
            <tr style="background: #f4f4f4;">
                <th>Unit Mobil</th>
                <th>Tipe</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $transaction->car->name ?? 'Unit Terhapus' }}</td>
                <td>{{ $transaction->car->type ?? '-' }}</td>
                <td>Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>© 2026 Lx Car Dealer. Simpan invoice ini sebagai bukti sah pembelian Anda.</p>
    </div>
</body>

</html>
