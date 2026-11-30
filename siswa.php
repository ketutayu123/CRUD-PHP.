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

// membatasi halaman sesuai user login
if ($_SESSION["level"] != 1 and $_SESSION["level"] != 3) {
    echo "<script>
            alert('Perhatian anda tidak punya hak akses');
            document.location.href = 'crud-modal.php';
          </script>";
    exit;
}

$title = 'Daftar Siswa';

include 'layout/header.php';

// menampilkan data siswa
$data_siswa = select("SELECT * FROM siswa ORDER BY id_siswa DESC");
?>

<div class="container mt-5">
    <center>
        <h1>Data Siswa</h1>
    </center>

    <a href="tambah-siswa.php" class="btn btn-primary mb-1">
        <i class="fas fa-plus-circle"></i> Tambah
    </a>

    <a href="download-excel-siswa.php" class="btn btn-success mb-1">
        <i class="fas fa-file-excel"></i> Download Excel
    </a>

    <a href="download-pdf-siswa.php" class="btn btn-danger mb-1">
        <i class="fas fa-file-pdf"></i> Download PDF
    </a>

    <table id="example" class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Jenis Kelamin</th>
                <th>Telepon</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($data_siswa as $siswa) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $siswa['nama']; ?></td>
                    <td><?= $siswa['jurusan']; ?></td>
                    <td><?= $siswa['jk']; ?></td>
                    <td><?= $siswa['telepon']; ?></td>
                    <td><?= $siswa['email']; ?></td>
                    <td><?= $siswa['alamat']; ?></td>

                    <td class="text-center">
                        <img src="assets/img/<?= $siswa['foto']; ?>"
                             alt="foto" width="40" class="rounded">
                    </td>

                    <td class="text-center text-nowrap">
                        <a href="detail-siswa.php?id=<?= $siswa['id_siswa']; ?>"
                           class="btn btn-secondary btn-sm">
                            <i class="fas fa-info-circle"></i> Detail
                        </a>

                        <a href="ubah-siswa.php?id=<?= $siswa['id_siswa']; ?>"
                           class="btn btn-success btn-sm">
                            <i class="fas fa-edit"></i> Ubah
                        </a>

                        <a href="hapus-siswa.php?id_siswa=<?= $siswa['id_siswa']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus data ini?');">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'layout/footer.php'; ?>