<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Produk</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 20px;
        }

        h2 {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 12px;
        }

        th {
            background-color: #c8e6c9;
            color: #1b5e20;
            text-align: center;
        }

        td {
            color: #333;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .footer {
            text-align: right;
            font-size: 10px;
            color: #777;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <h2>Laporan Data Produk</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Unit</th>
                <th>Tipe</th>
                <th>Informasi</th>
                <th>Qty</th>
                <th>Produsen</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->product_name }}</td>
                    <td>{{ $p->unit }}</td>
                    <td>{{ $p->type }}</td>
                    <td>{{ $p->information }}</td>
                    <td>{{ $p->qty }}</td>
                    <td>{{ $p->producer }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </div>
</body>

</html>