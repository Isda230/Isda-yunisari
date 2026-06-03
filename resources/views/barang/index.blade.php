<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Minimarket</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #1f2937;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #0f172a, #1e40af);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 28px 22px;
        }

        .logo {
            font-size: 26px;
            font-weight: 900;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #bfdbfe;
            font-size: 13px;
            margin-bottom: 35px;
        }

        .menu-item {
            padding: 13px 16px;
            border-radius: 14px;
            margin-bottom: 10px;
            background: rgba(255,255,255,0.10);
            font-weight: bold;
        }

        .menu-item.active {
            background: #3b82f6;
        }

        .content {
            margin-left: 250px;
            padding: 32px;
        }

        .hero {
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            color: white;
            padding: 30px;
            border-radius: 26px;
            box-shadow: 0 18px 40px rgba(37,99,235,0.25);
            margin-bottom: 26px;
        }

        .hero h1 {
            margin: 0;
            font-size: 34px;
        }

        .hero p {
            margin: 10px 0 0;
            color: #e0f2fe;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 12px 28px rgba(15,23,42,0.08);
        }

        .card span {
            color: #64748b;
            font-size: 13px;
            font-weight: bold;
        }

        .card h2 {
            margin: 10px 0 0;
            font-size: 23px;
        }

        .blue { color: #2563eb; }
        .green { color: #059669; }
        .orange { color: #ea580c; }
        .purple { color: #7c3aed; }
        .red { color: #dc2626; }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .topbar h2 {
            margin: 0;
            font-size: 24px;
        }

        .btn-add {
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 13px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 10px 22px rgba(37,99,235,0.25);
        }

        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 14px 18px;
            border-radius: 14px;
            margin-bottom: 18px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(15,23,42,0.08);
        }

        th {
            background: #0f172a;
            color: white;
            padding: 16px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        tr:hover {
            background: #f8fafc;
        }

        .profit {
            color: #059669;
            font-weight: 900;
        }

        .loss {
            color: #dc2626;
            font-weight: 900;
        }

        .stock {
            background: #eff6ff;
            color: #1d4ed8;
            padding: 7px 12px;
            border-radius: 999px;
            font-weight: bold;
            font-size: 12px;
        }

        .btn-edit {
            background: #f59e0b;
            color: white;
            padding: 8px 12px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
            padding: 9px 12px;
            border-radius: 9px;
            border: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 35px;
        }

        @media (max-width: 1000px) {
            .summary {
                grid-template-columns: repeat(2, 1fr);
            }

            .sidebar {
                display: none;
            }

            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo">MiniMarket Pro</div>
    <div class="subtitle">Sistem Manajemen Barang</div>

    <div class="menu-item active">Dashboard</div>
    <div class="menu-item">Data Barang</div>
    <div class="menu-item">Stok Produk</div>
    <div class="menu-item">Laporan Laba</div>
</div>

<div class="content">
    <div class="hero">
        <h1>Dashboard Minimarket</h1>
        <p>Kelola barang, stok, harga beli, harga jual, dan potensi laba secara praktis.</p>
    </div>

    @if (session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="summary">
        <div class="card">
            <span>Total Barang</span>
            <h2 class="blue">{{ $totalBarang }}</h2>
        </div>

        <div class="card">
            <span>Total Stok</span>
            <h2 class="green">{{ $totalStok }}</h2>
        </div>

        <div class="card">
            <span>Total Modal</span>
            <h2 class="orange">Rp{{ number_format($totalModal, 0, ',', '.') }}</h2>
        </div>

        <div class="card">
            <span>Potensi Jual</span>
            <h2 class="purple">Rp{{ number_format($totalPotensiJual, 0, ',', '.') }}</h2>
        </div>

        <div class="card">
            <span>Potensi Laba</span>
            <h2 class="green">Rp{{ number_format($totalPotensiLaba, 0, ',', '.') }}</h2>
        </div>
    </div>

    <div class="topbar">
        <h2>Data Barang Minimarket</h2>
        <a href="{{ route('barang.create') }}" class="btn-add">+ Tambah Barang</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Laba / Item</th>
                <th>Potensi Laba</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($barangs as $barang)
                @php
                    $labaItem = $barang->harga_jual - $barang->harga_beli;
                    $potensiLaba = $labaItem * $barang->stok;
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $barang->nama_barang }}</strong></td>
                    <td>Rp{{ number_format($barang->harga_beli, 0, ',', '.') }}</td>
                    <td>Rp{{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                    <td><span class="stock">{{ $barang->stok }}</span></td>
                    <td class="{{ $labaItem >= 0 ? 'profit' : 'loss' }}">
                        Rp{{ number_format($labaItem, 0, ',', '.') }}
                    </td>
                    <td class="{{ $potensiLaba >= 0 ? 'profit' : 'loss' }}">
                        Rp{{ number_format($potensiLaba, 0, ',', '.') }}
                    </td>
                    <td>
                        <a href="{{ route('barang.edit', $barang->id) }}" class="btn-edit">Edit</a>

                        <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete" onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">Belum ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>