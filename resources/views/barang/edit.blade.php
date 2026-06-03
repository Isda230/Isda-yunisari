<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fef3c7, #fff7ed);
            color: #1f2937;
        }

        .container {
            width: 560px;
            margin: 50px auto;
            background: white;
            padding: 34px;
            border-radius: 26px;
            box-shadow: 0 20px 45px rgba(15,23,42,0.12);
        }

        h1 {
            margin: 0;
            text-align: center;
            color: #d97706;
            font-size: 30px;
        }

        p {
            text-align: center;
            color: #64748b;
            margin-bottom: 26px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            font-weight: bold;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245,158,11,0.18);
        }

        .btn {
            width: 100%;
            margin-top: 26px;
            padding: 14px;
            background: #f59e0b;
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 16px;
            color: #d97706;
            text-decoration: none;
            font-weight: bold;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px;
            border-radius: 14px;
            margin-bottom: 16px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Edit Barang</h1>
    <p>Perbarui data barang minimarket.</p>

    @if ($errors->any())
        <div class="error">Data belum lengkap atau tidak sesuai.</div>
    @endif

    <form action="{{ route('barang.update', $barang->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Barang</label>
        <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}" required>

        <label>Harga Beli</label>
        <input type="number" name="harga_beli" value="{{ $barang->harga_beli }}" required>

        <label>Harga Jual</label>
        <input type="number" name="harga_jual" value="{{ $barang->harga_jual }}" required>

        <label>Stok</label>
        <input type="number" name="stok" value="{{ $barang->stok }}" required>

        <button type="submit" class="btn">Update Barang</button>
    </form>

    <a href="{{ route('barang.index') }}" class="back">Kembali ke Dashboard</a>
</div>

</body>
</html>