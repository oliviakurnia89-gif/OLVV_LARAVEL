<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Product</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div class="container">

    <h1>Tambah Product</h1>

    <form action="/product/store" method="POST">
        @csrf

        <label>Nama Product</label>
        <input type="text" name="nama_product">

        <label>Harga</label>
        <input type="text" name="harga">

        <label>Deskripsi</label>
        <textarea name="deskripsi"></textarea>

        <button type="submit">Simpan Product</button>
    </form>

    <div class="product-section">

        <h2>🔥 Product Trending</h2>

        <div class="product-card">
            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500"
                 alt="Smart Watch">

            <div class="product-info">
                <h3>Smart Watch Pro X</h3>
                <p>Jam tangan pintar modern dengan fitur kesehatan dan notifikasi realtime.</p>
                <span>Rp 1.250.000</span>
            </div>
        </div>

        <div class="product-card">
            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500"
                 alt="Headset">

            <div class="product-info">
                <h3>Wireless Headset</h3>
                <p>Audio jernih dengan desain minimalis dan baterai tahan lama.</p>
                <span>Rp 850.000</span>
            </div>
        </div>

        <div class="product-card">
            <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=500"
                 alt="iPhone">

            <div class="product-info">
                <h3>iPhone Premium</h3>
                <p>Smartphone flagship dengan kamera cinematic dan performa super cepat.</p>
                <span>Rp 15.999.000</span>
            </div>
        </div>

    </div>

</div>

</body>
</html>