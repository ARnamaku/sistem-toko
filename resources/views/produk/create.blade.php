<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>
<body>
    <h1>Tambah Produk Baru</h1>

    <form action="{{ route('produk.store') }}" method="POST">
        @csrf
        Nama Produk: <br> <input type="text" name="name" required><br>
        Harga Beli: <br> <input type="number" name="purchase_price" required><br>
        Harga Jual: <br> <input type="number" name="selling_price" required><br>
        Stok Awal: <br> <input type="number" name="stock" required><br>
        <br>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>