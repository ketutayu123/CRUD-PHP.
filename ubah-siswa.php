
<?php

$title = 'Ubah Siswa';

include 'layout/header.php';

// Ambil ID siswa dari URL
$id_siswa = (int)($_GET['id'] ?? 0);

// Query ambil data siswa
$siswa = select("SELECT * FROM siswa WHERE id_siswa = $id_siswa");

if (empty($siswa)) {
    echo "<script>
            alert('Data Siswa tidak ditemukan!');
            document.location.href = 'siswa.php';
          </script>";
    exit;
}

$siswa = $siswa[0];

// Proses ubah data
if (isset($_POST['ubah'])) {
    $_POST['id_siswa'] = $id_siswa;

    if (update_siswa($_POST) > 0) {
        echo "<script>
                alert('Data Siswa Berhasil Diubah');
                document.location.href = 'siswa.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Data Siswa Gagal Diubah');
                document.location.href = 'siswa.php';
              </script>";
        exit;
    }
}

?>

<div class="container mt-5">
    <h1>Ubah Siswa</h1>

    <form action="" method="post" enctype="multipart/form-data">

        <input type="hidden" name="id_siswa" value="<?= $siswa['id_siswa']; ?>">
        <input type="hidden" name="fotoLama" value="<?= $siswa['foto']; ?>">

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Siswa</label>
            <input type="text" class="form-control" id="nama" name="nama"
                   placeholder="Nama Siswa..." required
                   value="<?= $siswa['nama']; ?>">
        </div>

        <div class="row">
            <div class="mb-3 col-6">
                <label for="jurusan" class="form-label">Jurusan</label>
                <select name="jurusan" id="jurusan" class="form-control" required>

                    <?php $jurusan = $siswa['jurusan']; ?>

                    <option value="Rekayasa Perangkat Lunak" <?= $jurusan == 'Rekayasa Perangkat Lunak' ? 'selected' : '' ?>>Rekayasa Perangkat Lunak</option>

                    <option value="Teknik Alat Berat" <?= $jurusan == 'Teknik Alat Berat' ? 'selected' : '' ?>>Teknik Alat Berat</option>

                    <option value="Teknik Sepeda Motor" <?= $jurusan == 'Teknik Sepeda Motor' ? 'selected' : '' ?>>Teknik Sepeda Motor</option>

                    <option value="Teknik Kendaraan Ringan" <?= $jurusan == 'Teknik Kendaraan Ringan' ? 'selected' : '' ?>>Teknik Kendaraan Ringan</option>

                    <option value="Agribisnis Tanaman Pangan Hortikultura" <?= $jurusan == 'Agribisnis Tanaman Pangan Hortikultura' ? 'selected' : '' ?>>Agribisnis Tanaman Pangan Hortikultura</option>

                    <option value="Agribisnis Pengolahan Hasil Pertanian" <?= $jurusan == 'Agribisnis Pengolahan Hasil Pertanian' ? 'selected' : '' ?>>Agribisnis Pengolahan Hasil Pertanian</option>

                    <option value="Teknik Logistik" <?= $jurusan == 'Teknik Logistik' ? 'selected' : '' ?>>Teknik Logistik</option>

                </select>
            </div>

            <div class="mb-3 col-6">
                <label for="jk" class="form-label">Jenis Kelamin</label>
                <select name="jk" id="jk" class="form-control" required>

                    <?php $jk = $siswa['jk']; ?>

                    <option value="Laki laki" <?= $jk == 'Laki laki' ? 'selected' : '' ?>>Laki-laki</option>

                    <option value="Perempuan" <?= $jk == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>

                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="telepon" class="form-label">Telepon</label>
            <input type="number" class="form-control" id="telepon" name="telepon"
                   placeholder="Telepon..." required
                   value="<?= $siswa['telepon']; ?>">
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea name="alamat" id="alamat"><?= $siswa['alamat']; ?></textarea>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email"
                   placeholder="Email..." required
                   value="<?= $siswa['email']; ?>">
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" class="form-control"
                   id="foto" name="foto" accept="image/*">

            <p>
                <small>Gambar Sebelumnya</small>
            </p>

            <img src="assets/img/<?= $siswa['foto']; ?>"
                 alt="foto" width="100px">
        </div>

        <input type="submit" name="ubah"
               class="btn btn-primary"
               value="Ubah" style="float: right;">

    </form>
</div>

<script src="assets/ckeditor/ckeditor.js"></script>

<?php include 'layout/footer.php'; ?>
