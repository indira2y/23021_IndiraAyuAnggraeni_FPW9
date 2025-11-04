<h2 style="text-align:center;">{{ $title }}</h2>
<p style="text-align:center;">Tanggal: {{ $date }}</p>
<table border="1" cellspacing="0" cellpadding="5" width="100%">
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