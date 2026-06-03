<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #dbeafe, #ecfeff);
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
            color: #1d4ed8;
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
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }

        .btn {
            width: 100%;
            margin-top: 26px;
            padding: 14px;
            background: #2563eb;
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
            color: #2563eb;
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
    <h1>Tambah Barang</h1>
    <p>Masukkan data barang minimarket dengan lengkap.</p>

    @if ($errors->any())
        <div class="error">Data belum lengkap atau tidak sesuai.</div>
    @endif

    <form action="{{ route('barang.store') }}" method="POST">
        @csrf

        <label>Nama Barang</label>
        <input type="text" name="nama_barang" placeholder="Contoh: Beras 5 Kg" required>

        <label>Harga Beli</label>
        <input type="number" name="harga_beli" placeholder="Contoh: 60000" required>

        <label>Harga Jual</label>
        <input type="number" name="harga_jual" placeholder="Contoh: 70000" required>

        <label>Stok</label>
        <input type="number" name="stok" placeholder="Contoh: 20" required>

        <button type="submit" class="btn">Simpan Barang</button>
    </form>

    <a href="{{ route('barang.index') }}" class="back">Kembali ke Dashboard</a>
</div>

</body>
</html>