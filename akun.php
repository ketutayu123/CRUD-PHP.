
<?php

session_start();

// Membatasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login dulu');
            document.location.href = 'login.php';
          </script>";
    exit;
}

$title = 'Data Akun';

include 'layout/header.php';

// Tampilkan data akun
$data_akun = select("SELECT * FROM akun");

// Tampilkan data berdasarkan user login
$id_akun = $_SESSION['id_akun'];
$data_bylogin = select("SELECT * FROM akun WHERE id_akun = $id_akun");

// Tentukan data yang ditampilkan
if ($_SESSION['level'] == 1) {
    $data_tampil = $data_akun;
} else {
    $data_tampil = $data_bylogin;
}

// Proses tambah akun
if (isset($_POST['tambah'])) {
    if (create_akun($_POST) > 0) {
        echo "<script>
                alert('Data Akun Berhasil Ditambahkan');
                document.location.href = 'akun.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Data Akun Gagal Ditambahkan');
                document.location.href = 'akun.php';
              </script>";
        exit;
    }
}

// Proses ubah akun
if (isset($_POST['ubah'])) {
    if (update_akun($_POST) > 0) {
        echo "<script>
                alert('Data Akun Berhasil Diubah');
                document.location.href = 'akun.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Data Akun Gagal Diubah');
                document.location.href = 'akun.php';
              </script>";
        exit;
    }
}

?>

<div class="container mt-5">

    <center>
        <h1>Data Akun</h1>
    </center>

    <hr>

    <?php if ($_SESSION['level'] == 1) : ?>
        <button type="button" class="btn btn-primary mb-1"
            data-toggle="modal" data-target="#modalTambah">
            Tambah
        </button>
    <?php endif; ?>

    <table id="example" class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>Password</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $no = 1; ?>

            <?php foreach ($data_tampil as $akun) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($akun['nama']); ?></td>
                    <td><?= htmlspecialchars($akun['username']); ?></td>
                    <td><?= htmlspecialchars($akun['email']); ?></td>
                    <td>Password Ter-enkripsi</td>

                    <td class="text-center">
                        <button type="button" class="btn btn-success mb-1"
                            data-toggle="modal"
                            data-target="#modalUbah<?= $akun['id_akun']; ?>">
                            Ubah
                        </button>

                        <?php if ($_SESSION['level'] == 1) : ?>
                            <button type="button" class="btn btn-danger mb-1"
                                data-toggle="modal"
                                data-target="#modalHapus<?= $akun['id_akun']; ?>">
                                Hapus
                            </button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

        </tbody>
    </table>

</div>


<!-- MODAL TAMBAH -->
<?php if ($_SESSION['level'] == 1) : ?>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Akun</h5>

                <button type="button" class="close text-white"
                    data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form action="" method="post" autocomplete="off">

                <div class="modal-body">

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama"
                            class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username"
                            class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email"
                            class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password"
                            class="form-control" required minlength="6">
                    </div>

                    <div class="form-group">
                        <label>Level</label>
                        <select name="level" class="form-control" required>
                            <option value="">-- Pilih Level --</option>
                            <option value="1">Admin</option>
                            <option value="2">Operator Barang</option>
                            <option value="3">Operator Mahasiswa</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-dismiss="modal">
                        Kembali
                    </button>

                    <button type="submit" name="tambah"
                        class="btn btn-primary">
                        Tambah
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?php endif; ?>


<!-- MODAL UBAH -->
<?php foreach ($data_tampil as $akun) : ?>

<div class="modal fade" id="modalUbah<?= $akun['id_akun']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Ubah Akun</h5>

                <button type="button" class="close text-white"
                    data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form action="" method="post">

                <div class="modal-body">

                    <input type="hidden" name="id_akun"
                        value="<?= $akun['id_akun']; ?>">

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama"
                            class="form-control"
                            value="<?= htmlspecialchars($akun['nama']); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username"
                            class="form-control"
                            value="<?= htmlspecialchars($akun['username']); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email"
                            class="form-control"
                            value="<?= htmlspecialchars($akun['email']); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="password"
                            class="form-control"
                            required minlength="6">
                    </div>

                    <?php if ($_SESSION['level'] == 1) : ?>

                        <div class="form-group">
                            <label>Level</label>

                            <select name="level" class="form-control" required>
                                <option value="1"
                                    <?= $akun['level'] == '1' ? 'selected' : ''; ?>>
                                    Admin
                                </option>

                                <option value="2"
                                    <?= $akun['level'] == '2' ? 'selected' : ''; ?>>
                                    Operator Barang
                                </option>

                                <option value="3"
                                    <?= $akun['level'] == '3' ? 'selected' : ''; ?>>
                                    Operator Mahasiswa
                                </option>
                            </select>
                        </div>

                    <?php else : ?>

                        <input type="hidden" name="level"
                            value="<?= $akun['level']; ?>">

                    <?php endif; ?>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary"
                        data-dismiss="modal">
                        Kembali
                    </button>

                    <button type="submit" name="ubah"
                        class="btn btn-success">
                        Ubah
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>


<!-- MODAL HAPUS -->
<?php if ($_SESSION['level'] == 1) : ?>

<div class="modal fade" id="modalHapus<?= $akun['id_akun']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Hapus Akun</h5>

                <button type="button" class="close text-white"
                    data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <p>
                    Yakin ingin menghapus akun
                    <strong><?= htmlspecialchars($akun['nama']); ?></strong>?
                </p>

            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-secondary"
                    data-dismiss="modal">
                    Batal
                </button>

                <a href="hapus-akun.php?id_akun=<?= $akun['id_akun']; ?>"
                    class="btn btn-danger">
                    Hapus
                </a>

            </div>

        </div>
    </div>
</div>

<?php endif; ?>

<?php endforeach; ?>


<?php include 'layout/footer.php'; ?>
