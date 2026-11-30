
<?php

session_start();

if (!isset($_SESSION['login'])) {
    echo "<script>
            document.location.href = 'login.php';
          </script>";
    exit;
}

$title = "Tambah Data Barang";

include 'layout/header.php';

if (isset($_POST['tambah'])) {
    if (create_barang($_POST) > 0) {
        echo "<script>
                alert('Data Barang Berhasil Ditambahkan');
                document.location.href = 'index.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Data Barang Gagal Ditambahkan');
                document.location.href = 'index.php';
              </script>";
        exit;
    }
}

?>

<!-- Judul Halaman -->
<div class="content-header">
    <div class="container-fluid">
        <h1>Tambah Data Barang</h1>
    </div>
</div>

<!-- Isi Halaman -->
<section class="content">
    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Barang</h3>
            </div>

            <div class="card-body">

                <form action="" method="post">

                    <div class="form-group">
                        <label for="nama">Nama Barang</label>
                        <input
                            type="text"
                            class="form-control"
                            id="nama"
                            name="nama"
                            placeholder="Nama Barang..."
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="jumlah">Jumlah</label>
                        <input
                            type="number"
                            class="form-control"
                            id="jumlah"
                            name="jumlah"
                            placeholder="Jumlah Barang..."
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga Barang</label>
                        <input
                            type="number"
                            class="form-control"
                            id="harga"
                            name="harga"
                            placeholder="Harga Barang..."
                            required
                        >
                    </div>

                    <div class="text-right">
                        <button type="submit" name="tambah" class="btn btn-primary">
                            <i class="fas fa-plus-circle"></i> Tambah
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</section>

<?php include 'layout/footer.php'; ?>
