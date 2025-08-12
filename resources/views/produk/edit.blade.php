<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>
    <h1>Edit Produk: {{ $produk->name }}</h1>

    <form action="{{ route('produk.update', $produk->id) }}" method="POST">
        @csrf
        @method('PUT')
        Nama Produk: <br> <input type="text" name="name" value="{{ $produk->name }}" required><br>
        Harga Beli: <br> <input type="number" name="purchase_price" value="{{ $produk->purchase_price }}" required><br>
        Harga Jual: <br> <input type="number" name="selling_price" value="{{ $produk->selling_price }}" required><br>
        Stok Awal: <br> <input type="number" name="stock" value="{{ $produk->stock }}" required><br>
        <br>
        <button type="submit">Perbarui</button>
    </form>
</body>
</html>