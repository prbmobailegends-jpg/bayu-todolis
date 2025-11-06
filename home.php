<?php
$server = "localhost";
$user   = "root";
$pass   = "";
$dbname = "todo_sederhana";

$conn = mysqli_connect($server, $user, $pass, $dbname);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Tambah tugas
if (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama']);
    $tanggal = $_POST['tanggal'];

    if ($nama != "") {
        mysqli_query($conn, "INSERT INTO daftar_tugas (nama_tugas, tanggal) VALUES ('$nama', '$tanggal')");
    }
}

// Tandai selesai
if (isset($_GET['selesai'])) {
    $id = $_GET['selesai'];
    mysqli_query($conn, "UPDATE daftar_tugas SET status='Selesai' WHERE id=$id");
}

// Hapus tugas
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM daftar_tugas WHERE id=$id");
}

$data = mysqli_query($conn, "SELECT * FROM daftar_tugas ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>📝 To-Do List Modern</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #a8edea, #fed6e3);
            margin: 0; padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 420px;
            background: #fff;
            padding: 30px 25px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .container:hover {
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        form input, form button {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        form input[type="text"]:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 3px rgba(76,175,80,0.5);
        }

        form button {
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        form button:hover {
            background: #43a047;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        th {
            background: #f5f5f5;
            color: #333;
            padding: 10px;
            text-align: left;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .done {
            text-decoration: line-through;
            color: gray;
        }

        .aksi a {
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 14px;
            margin-right: 4px;
            transition: 0.2s;
        }

        .aksi a.selesai {
            background: #4CAF50;
            color: white;
        }

        .aksi a.selesai:hover {
            background: #43a047;
        }

        .aksi a.edit {
            background: #ffc107;
            color: #fff;
        }

        .aksi a.edit:hover {
            background: #e0a800;
        }

        .aksi a.hapus {
            background: #f44336;
            color: white;
        }

        .aksi a.hapus:hover {
            background: #d32f2f;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #888;
            margin-top: 15px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>📝 Daftar Tugas</h2>

    <form method="post">
        <input type="text" name="nama" placeholder="Masukkan tugas baru..." required>
        <input type="date" name="tanggal">
        <button type="submit" name="tambah">Tambah</button>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Tugas</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php $no=1; while($t = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td class="<?= $t['status']=='Selesai'?'done':'' ?>"><?= htmlspecialchars($t['nama_tugas']) ?></td>
            <td><?= $t['tanggal'] ?></td>
            <td><?= $t['status'] ?></td>
            <td class="aksi">
                <?php if($t['status']=='Belum'): ?>
                    <a class="selesai" href="?selesai=<?= $t['id'] ?>">✔</a>
                <?php endif; ?>
                <a class="edit" href="update.php?id=<?= $t['id'] ?>">✏️</a>
                <a class="hapus" href="?hapus=<?= $t['id'] ?>" onclick="return confirm('Yakin ingin menghapus tugas ini?')">🗑</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="footer">✨ Simple To-Do List • PHP + MySQL ✨</div>
</div>
</body>
</html>
