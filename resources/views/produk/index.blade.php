<!DOCTYPE html>
<html lang="id">
<head>
    <title>Katalog Produk</title>
    <style>
        .grid-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 3 Kolom pada layar besar */
            gap: 20px;
        }
        .card { border: 1px solid #ccc; padding: 15px; text-align: center; }
        .card img { max-width: 100%; height: auto; }
    </style>
</head>
<body>
    <h1>Daftar Produk</h1>
    <div class="grid-container">
        @foreach($produk as $item)
            <div class="card">
                <img src="{{ $item['gambar'] }}" alt="{{ $item['nama'] }}">
                <h3>{{ $item['nama'] }}</h3>
                <p>{{ $item['deskripsi'] }}</p>
                <!--  harga rupiah -->
                <p><strong>Rp {{ number_format($item['harga'], 0, ',', '.') }}</strong></p>
                <a href="/produk/{{ $item['id'] }}">Lihat Detail</a>
            </div>
        @endforeach
    </div>
</body>
</html>