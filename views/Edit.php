<?php
include_once "../controllers/BukuController.php";
$controller = new BukuController();
$id   = $_GET['id'];
$data = $controller->model->getById($id);
$row  = $data->fetch_assoc();

if(isset($_POST['update'])) {
    $controller->model->update(
        $id,
        $_POST['judul'],
        $_POST['tahun_terbit'],
        $_POST['genre'],
        $_POST['bahasa'],
        $_POST['harga'],
        $_POST['stok']
    );
    header("Location: ../index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <style>
        /* CSS sama persis dengan tambah.php */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; min-height: 100vh; display: flex; flex-direction: column; }
        .navbar { background: #1a2e4a; padding: 16px 32px; display: flex; align-items: center; justify-content: space-between; }
        .navbar h1 { color: #fff; font-size: 20px; font-weight: 600; }
        .navbar a { color: #90aac7; font-size: 13px; text-decoration: none; }
        .navbar a:hover { color: #fff; }
        .wrapper { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 16px; }
        .card { background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); padding: 36px 40px; width: 100%; max-width: 480px; }
        .card-header { margin-bottom: 28px; padding-bottom: 16px; border-bottom: 2px solid #e67e22; }
        .card-header h2 { font-size: 20px; color: #1a2e4a; font-weight: 600; }
        .card-header p  { font-size: 13px; color: #90a3b8; margin-top: 4px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 500; color: #4a5568; margin-bottom: 6px; }
        input, select { width: 100%; padding: 10px 14px; border: 1.5px solid #dde3ef; border-radius: 8px; font-size: 14px; color: #2d3748; transition: border-color 0.2s; outline: none; }
        input:focus, select:focus { border-color: #1a2e4a; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .btn-submit { width: 100%; padding: 12px; background: #e67e22; color: #fff; border: none; border-radius: 8px; font-size: 15px; font-weight: 500; cursor: pointer; margin-top: 8px; transition: background 0.2s; }
        .btn-submit:hover { background: #ca6f1e; }
        .btn-batal { display: block; text-align: center; margin-top: 12px; color: #90a3b8; font-size: 13px; text-decoration: none; }
        .btn-batal:hover { color: #1a2e4a; }
    </style>
</head>
<body>

<nav class="navbar">
    <h1>📚 Toko Buku</h1>
    <a href="../index.php">← Kembali ke Daftar</a>
</nav>

<div class="wrapper">
    <div class="card">
        <div class="card-header">
            <h2>Edit Data Buku</h2>
            <p>Ubah informasi buku di bawah ini</p>
        </div>

        <form method="POST">
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul" value="<?= htmlspecialchars($row['judul']); ?>" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" value="<?= $row['tahun_terbit']; ?>">
                </div>
                <div class="form-group">
                    <label>Genre</label>
                    <select name="genre">
                        <?php foreach(['Fiksi Ilmiah','Romance','Sejarah','Petualangan'] as $g): ?>
                        <option value="<?= $g; ?>" <?= $row['genre']==$g ? 'selected' : ''; ?>><?= $g; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Bahasa</label>
                    <input type="text" name="bahasa" value="<?= $row['bahasa']; ?>">
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" value="<?= $row['stok']; ?>" min="0">
                </div>
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" value="<?= $row['harga']; ?>" step="500" required>
            </div>

            <button type="submit" name="update" class="btn-submit">Update Buku</button>
            <a href="../index.php" class="btn-batal">Batal</a>
        </form>
    </div>
</div>

</body>
</html>