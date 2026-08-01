<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Struk #{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 80mm;
            margin: 0;
            padding: 10px;
            color: #000;
            background-color: #fff;
            font-size: 12px;
            line-height: 1.4;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .title {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
        }

        .separator {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        .info-table, .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        .items-table th, .items-table td {
            padding: 3px 0;
            text-align: left;
            vertical-align: top;
        }

        .total-section {
            width: 100%;
            margin-top: 5px;
        }

        .total-section td {
            padding: 2px 0;
        }

        .footer-note {
            margin-top: 20px;
            font-size: 11px;
        }

        @media print {
            body {
                width: 80mm;
                margin: 0;
                padding: 0;
            }
            @page {
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <div class="text-center">
        <h4 class="title">WARKOP STENCU</h4>
        <p style="margin: 2px 0;">Jl. Sudirman No. 123, Indonesia</p>
        <p style="margin: 2px 0;">Telp: 0812-3456-7890</p>
    </div>

    <div class="separator"></div>

    <table class="info-table">
        <tr>
            <td width="35%">No. Invoice:</td>
            <td>#{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td>Tanggal:</td>
            <td>{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Kasir:</td>
            <td>{{ $transaksi->user->name }}</td>
        </tr>
        <tr>
            <td>Pelanggan:</td>
            <td>{{ $transaksi->nama_pelanggan ?? 'Anonim' }}</td>
        </tr>
        <tr>
            <td>Meja:</td>
            <td>{{ $transaksi->nomor_meja }}</td>
        </tr>
    </table>

    <div class="separator"></div>

    <table class="items-table">
        <thead>
            <tr>
                <th width="50%">Menu</th>
                <th width="15%" class="text-center">Qty</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi->details as $detail)
                <tr>
                    <td>
                        {{ $detail->nama_menu }}<br>
                        <small>@ Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</small>
                    </td>
                    <td class="text-center">{{ $detail->jumlah }}</td>
                    <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="separator"></div>

    <table class="total-section">
        <tr>
            <td>Subtotal</td>
            <td class="text-right">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Diskon</td>
            <td class="text-right">Rp 0</td>
        </tr>
        <tr>
            <td>Pajak</td>
            <td class="text-right">Rp 0</td>
        </tr>
        <tr style="font-weight: bold;">
            <td>GRAND TOTAL</td>
            <td class="text-right">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Metode Bayar</td>
            <td class="text-right" style="text-transform: uppercase;">{{ $transaksi->metode_pembayaran }}</td>
        </tr>
    </table>

    <div class="separator"></div>

    <div class="text-center footer-note">
        <strong>Terima Kasih Atas Kunjungan Anda!</strong><br>
        <span>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</span>
    </div>

    <script>
        window.onload = function() {
            window.print();
            // Automatically close the window after print dialog is closed
            setTimeout(function() {
                window.close();
            }, 1000);
        }
    </script>

</body>
</html>
