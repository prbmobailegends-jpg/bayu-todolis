<?php
include 'db.php';
$id = $_GET['id'];

$q = mysqli_query($conn, "SELECT * FROM daftar_tugas WHERE id=$id");
$t = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE daftar_tugas SET nama_tugas='$nama', tanggal='$tanggal', status='$status' WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Tugas</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .box {
            width: 400px;
            background: #fff;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h3 {
            text-align: center;
            color: #333;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 6px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #0069d9;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="box">
    <h3>✏️ Edit Tugas</h3>
    <form method="post">
        <label>Nama Tugas:</label>
        <input type="text" name="nama" value="<?= $t['nama_tugas'] ?>">

        <label>Tanggal:</label>
        <input type="date" name="tanggal" value="<?= $t['tanggal'] ?>">

        <label>Status:</label>
        <select name="status">
            <option value="Belum" <?= $t['status']=='Belum'?'selected':'' ?>>Belum</option>
            <option value="Selesai" <?= $t['status']=='Selesai'?'selected':'' ?>>Selesai</option>
        </select>

        <button type="submit" name="update">💾 Simpan</button>
        <a href="index.php">⬅ Kembali</a>
    </form>
</div>
</body>
</html>
