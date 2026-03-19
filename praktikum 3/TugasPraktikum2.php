<?php
session_start();

// akun dummy
$user_benar = "admin";
$pass_benar = "12345";

// inisialisasi data (simulasi database)
if (!isset($_SESSION['data'])) {
    $_SESSION['data'] = [];
}

$pesan = "";

// proses form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $aksi = $_POST['aksi'] ?? "";

    // LOGIN
    if ($aksi == "login") {
        $username = trim($_POST['username'] ?? "");
        $password = trim($_POST['password'] ?? "");

        if ($username === $user_benar && $password === $pass_benar) {
            $_SESSION['login'] = true;
            $_SESSION['user'] = $username;
        } else {
            $pesan = "Login gagal!";
        }
    }

    // CREATE (tambah data)
    elseif ($aksi == "tambah") {
        $nama = trim($_POST['nama'] ?? "");
        $keterangan = trim($_POST['keterangan'] ?? "");

        if ($nama != "" && $keterangan != "") {
            $_SESSION['data'][] = [
                "nama" => $nama,
                "keterangan" => $keterangan
            ];
            $pesan = "Data berhasil ditambahkan!";
        } else {
            $pesan = "Data tidak boleh kosong!";
        }
    }

    // LOGOUT
    elseif ($aksi == "logout") {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Sederhana</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            width: 350px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        input {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
        }

        button {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            background: blue;
            color: white;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            margin-top: 10px;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 5px;
            text-align: center;
        }

        .pesan {
            margin-top: 10px;
            color: green;
        }
    </style>
</head>
<body>

<div class="container">

<?php if (!isset($_SESSION['login'])): ?>

    <!-- LOGIN -->
    <h2>Login</h2>
    <form method="POST">
        <input type="hidden" name="aksi" value="login">

        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>
    </form>

    <div class="pesan"><?php echo $pesan; ?></div>

<?php else: ?>

    <!-- DASHBOARD -->
    <h2>Dashboard</h2>
    <p>Selamat datang, <b><?php echo $_SESSION['user']; ?></b></p>

    <!-- CREATE -->
    <h3>Tambah Data</h3>
    <form method="POST">
        <input type="hidden" name="aksi" value="tambah">

        <input type="text" name="nama" placeholder="Nama Data" required>
        <input type="text" name="keterangan" placeholder="Keterangan" required>

        <button type="submit">Simpan</button>
    </form>

    <div class="pesan"><?php echo $pesan; ?></div>

    <!-- READ -->
    <h3>Daftar Data</h3>

    <?php if (count($_SESSION['data']) > 0): ?>
        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Keterangan</th>
            </tr>

            <?php foreach ($_SESSION['data'] as $i => $d): ?>
                <tr>
                    <td><?php echo $i + 1; ?></td>
                    <td><?php echo $d['nama']; ?></td>
                    <td><?php echo $d['keterangan']; ?></td>
                </tr>
            <?php endforeach; ?>

        </table>
    <?php else: ?>
        <p>Belum ada data</p>
    <?php endif; ?>

    <!-- LOGOUT -->
    <form method="POST">
        <input type="hidden" name="aksi" value="logout">
        <button type="submit">Logout</button>
    </form>

<?php endif; ?>

</div>

</body>
</html>