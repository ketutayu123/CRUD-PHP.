<?php

session_start();

// membatasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('login dulu');
            document.location.href = 'login.php';
          </script>";
    exit;
}

$title = 'Detail Siswa';

include 'layout/header.php';

// menerima id siswa
$id_siswa = (int)($_GET['id'] ?? 0);

// menampilkan data siswa
$data = select("SELECT * FROM siswa WHERE id_siswa = $id_siswa");

if (empty($data)) {
    echo "<script>
            alert('Data siswa tidak ditemukan!');
            document.location.href = 'siswa.php';
          </script>";
    exit;
}

$siswa = $data[0];

?>

<div class="container mt-5">
    <center>
        <h1>Data <?= $siswa['nama']; ?></h1>
        <hr>
    </center>

    <table class="table table-bordered table-striped mt-3">
        <tr>
            <td>Nama</td>
            <td>: <?= $siswa['nama']; ?></td>
        </tr>

        <tr>
            <td>Jurusan</td>
            <td>: <?= $siswa['jurusan']; ?></td>
        </tr>

        <tr>
            <td>Jenis Kelamin</td>
            <td>: <?= $siswa['jk']; ?></td>
        </tr>

        <tr>
            <td>Telepon</td>
            <td>: <?= $siswa['telepon']; ?></td>
        </tr>

        <tr>
            <td>Alamat</td>
            <td>: <?= $siswa['alamat']; ?></td>
        </tr>

        <tr>
            <td>Email</td>
            <td>: <?= $siswa['email']; ?></td>
        </tr>

        <tr>
            <td>Foto</td>
            <td>
                <a href="assets/img/<?= $siswa['foto']; ?>">
                    <img src="assets/img/<?= $siswa['foto']; ?>"
                         alt="foto" width="20%">
                </a>
            </td>
        </tr>
    </table>

    <a href="siswa.php" class="btn btn-secondary btn-sm float-end">
        Kembali
    </a>
</div>

<?php include 'layout/footer.php'; ?>