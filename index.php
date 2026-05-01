<?php
include_once "controllers/BukuController.php";
$controller = new BukuController();

if(isset($_GET['hapus'])) {
    $controller->model->delete($_GET['hapus']);
    header("Location: index.php");
}

$data = $controller->model->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; min-height: 100vh; }

        .navbar {
            background: #1a2e4a;
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .navbar h1 { color: #fff; font-size: 20px; font-weight: 600; letter-spacing: 0.5px; }
        .navbar span { color: #90aac7; font-size: 13px; }

        .container { padding: 32px; max-width: 1100px; margin: 0 auto; }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .top-bar h2 { font-size: 18px; color: #1a2e4a; font-weight: 600; }

        .btn-tambah {
            background: #1a2e4a;
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.2s;
        }
        .btn-tambah:hover { background: #243d5e; }

        .card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }

        table { width: 100%; border-collapse: collapse; }
        thead { background: #1a2e4a; }
        thead th {
            color: #fff;
            padding: 14px 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }
        tbody tr { border-bottom: 1px solid #eef1f5; transition: background 0.15s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f5f8ff; }
        tbody td { padding: 13px 16px; font-size: 14px; color: #2d3748; }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .badge-fiksi    { background: #dbeafe; color: #1e40af; }
        .badge-romance  { background: #fce7f3; color: #9d174d; }
        .badge-sejarah  { background: #fef3c7; color: #92400e; }
        .badge-petualangan { background: #d1fae5; color: #065f46; }

        .harga { font-weight: 600; color: #1a2e4a; }

        .aksi { display: flex; gap: 8px; }
        .btn-edit, .btn-hapus {
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            transition: opacity 0.2s;
        }
        .btn-edit   { background: #e8f0fe; color: #1a56db; }
        .btn-hapus  { background: #fde8e8; color: #c81e1e; }
        .btn-edit:hover, .btn-hapus:hover { opacity: 0.75; }

        .no-data { text-align: center; padding: 40px; color: #90a3b8; font-size: 14px; }
    </style>
</head>
<body>

<nav class="navbar">
    <h1>📚 Toko Buku</h1>
    <span>Sistem Manajemen Buku</span>
</nav>

<div class="container">
    <div class="top-bar">
        <h2>Daftar Buku</h2>
        <a href="views/tambah.php" class="btn-tambah">+ Tambah Buku</a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Tahun</th>
                    <th>Genre</th>
                    <th>Bahasa</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            $hasData = false;
            while($row = $data->fetch_assoc()):
                $hasData = true;
                $genre = strtolower($row['genre']);
                if (str_contains($genre, 'fiksi'))       $badgeClass = 'badge-fiksi';
                elseif (str_contains($genre, 'romance'))  $badgeClass = 'badge-romance';
                elseif (str_contains($genre, 'sejarah'))  $badgeClass = 'badge-sejarah';
                else                                      $badgeClass = 'badge-petualangan';
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= htmlspecialchars($row['judul']); ?></strong></td>
                <td><?= $row['tahun_terbit']; ?></td>
                <td><span class="badge <?= $badgeClass; ?>"><?= $row['genre']; ?></span></td>
                <td><?= $row['bahasa']; ?></td>
                <td class="harga">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td><?= $row['stok']; ?></td>
                <td>
                    <div class="aksi">
                        <a href="views/edit.php?id=<?= $row['id_buku']; ?>" class="btn-edit">Edit</a>
                        <a href="index.php?hapus=<?= $row['id_buku']; ?>" class="btn-hapus"
                           onclick="return confirm('Yakin hapus buku ini?')">Hapus</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if(!$hasData): ?>
            <tr><td colspan="8" class="no-data">Belum ada data buku.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>