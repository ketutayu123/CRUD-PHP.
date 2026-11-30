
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

// Membatasi halaman sesuai level user
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 2) {
    echo "<script>
        alert('Perhatian anda tidak punya hak akses');
        document.location.href = 'akun.php';
    </script>";
    exit;
}

$title = 'Data Barang';

include 'layout/header.php';

// ==================================
// PAGINATION
// ==================================

$jumlahDataPerhalaman = 2;

// ==================================
// FILTER DATA BERDASARKAN TANGGAL
// ==================================

$filter_error = '';
$tanggal_awal = '';
$tanggal_akhir = '';
$where = '';

if (isset($_GET['filter'])) {

    $tanggal_awal = $_GET['tanggal_awal'] ?? '';
    $tanggal_akhir = $_GET['tanggal_akhir'] ?? '';

    // Validasi tanggal awal
    $awal_valid = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_awal)
        && checkdate(
            (int) substr($tanggal_awal, 5, 2),
            (int) substr($tanggal_awal, 8, 2),
            (int) substr($tanggal_awal, 0, 4)
        );

    // Validasi tanggal akhir
    $akhir_valid = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_akhir)
        && checkdate(
            (int) substr($tanggal_akhir, 5, 2),
            (int) substr($tanggal_akhir, 8, 2),
            (int) substr($tanggal_akhir, 0, 4)
        );

    if (!$awal_valid || !$akhir_valid) {

        $filter_error = 'Tanggal yang dimasukkan tidak valid.';

    } elseif ($tanggal_awal > $tanggal_akhir) {

        $filter_error = 'Tanggal awal tidak boleh melebihi tanggal akhir.';

    } else {

        $where = " WHERE tanggal >= '$tanggal_awal 00:00:00'
                   AND tanggal <= '$tanggal_akhir 23:59:59' ";
    }
}

// ==================================
// MENGHITUNG INFORMASI BARANG
// ==================================

if ($filter_error == '') {

    $semua_barang = select("
        SELECT * FROM barang
        $where
        ORDER BY id_barang DESC
    ");

} else {

    $semua_barang = [];

}

$total_barang = count($semua_barang);
$total_stok = 0;
$total_nilai = 0;
$total_barcode = 0;

foreach ($semua_barang as $barang) {

    $total_stok += $barang['jumlah'];

    $total_nilai += $barang['harga'] * $barang['jumlah'];

    if (!empty($barang['barcode'])) {
        $total_barcode++;
    }
}

// ==================================
// PAGINATION DATA BARANG
// ==================================

$jumlahData = $total_barang;

$jumlahHalaman = ceil(
    $jumlahData / $jumlahDataPerhalaman
);

$halamanAktif = isset($_GET['halaman'])
    ? (int) $_GET['halaman']
    : 1;

if ($halamanAktif < 1) {
    $halamanAktif = 1;
}

if ($jumlahHalaman > 0 && $halamanAktif > $jumlahHalaman) {
    $halamanAktif = $jumlahHalaman;
}

$awalData = (
    $jumlahDataPerhalaman * $halamanAktif
) - $jumlahDataPerhalaman;

// Mengambil data dengan pagination
if ($jumlahData > 0 && $filter_error == '') {

    $data_barang = select("
        SELECT * FROM barang
        $where
        ORDER BY id_barang DESC
        LIMIT $awalData, $jumlahDataPerhalaman
    ");

} else {

    $data_barang = [];

}

?>

<!-- CSS TAMBAHAN -->
<style>
    .content-header h1 {
        font-size: 28px;
        font-weight: 600;
    }

    .small-box {
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.12);
    }

    .small-box .inner h3 {
        font-size: 30px;
        font-weight: bold;
    }

    .small-box .icon {
        top: 10px;
        right: 15px;
    }

    .small-box .icon i {
        font-size: 65px;
    }

    .card {
        border-radius: 5px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.10);
    }

    .card-header {
        background: #fff;
        padding: 15px 20px;
    }

    .card-title {
        font-size: 17px;
        font-weight: 500;
    }

    .card-body {
        padding: 20px;
    }

    .table th {
        background-color: #f8f9fa;
        font-weight: bold;
        vertical-align: middle;
        white-space: nowrap;
    }

    .table td {
        vertical-align: middle;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .barcode-img {
        max-width: 100px;
        height: auto;
    }
</style>

<!-- JUDUL HALAMAN -->
<div class="content-header">
    <div class="container-fluid">
        <h1>
            <i class="fas fa-list mr-2"></i>
            Data Barang
        </h1>
    </div>
</div>

<section class="content">
<div class="container-fluid">

    <!-- KOTAK INFORMASI -->
    <div class="row">

        <!-- TOTAL BARANG -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3><?= $total_barang; ?></h3>
                    <p>Total Jenis Barang</p>
                </div>
                <div class="icon">
                    <i class="fas fa-box"></i>
                </div>
            </div>
        </div>

        <!-- TOTAL STOK -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3><?= $total_stok; ?></h3>
                    <p>Total Stok Barang</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
            </div>
        </div>

        <!-- TOTAL BARCODE -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3><?= $total_barcode; ?></h3>
                    <p>Total Barcode</p>
                </div>
                <div class="icon">
                    <i class="fas fa-barcode"></i>
                </div>
            </div>
        </div>

        <!-- TOTAL NILAI -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3 style="font-size: 22px;">
                        Rp <?= number_format($total_nilai, 0, ',', '.'); ?>
                    </h3>
                    <p>Total Nilai Stok</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- TABEL DATA BARANG -->
    <div class="card">

        <div class="card-header">
            <h3 class="card-title">
                Tabel Data Barang
            </h3>
        </div>

        <div class="card-body">

            <!-- TOMBOL TAMBAH -->
            <a href="tambah-barang.php" class="btn btn-primary mb-3">
                <i class="fas fa-plus-circle"></i>
                Tambah
            </a>

            <!-- TOMBOL FILTER -->
            <button type="button"
                    class="btn btn-success mb-3"
                    data-toggle="modal"
                    data-target="#modalFilter">
                <i class="fas fa-search"></i>
                Filter Data
            </button>

            <!-- TOMBOL RESET -->
            <?php if (isset($_GET['filter'])) : ?>
                <a href="index.php" class="btn btn-secondary mb-3">
                    <i class="fas fa-sync"></i>
                    Reset Filter
                </a>
            <?php endif; ?>

            <!-- PESAN ERROR -->
            <?php if ($filter_error != '') : ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($filter_error); ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Barcode</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $no = $awalData + 1; ?>

                        <?php if (count($data_barang) > 0) : ?>

                            <?php foreach ($data_barang as $barang) : ?>

                                <tr>

                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($barang['nama']); ?>
                                    </td>

                                    <td>
                                        <?= $barang['jumlah']; ?>
                                    </td>

                                    <td>
                                        Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?>
                                    </td>

                                    <!-- BARCODE -->
                                    <td class="text-center">
                                        <?php if (!empty($barang['barcode'])) : ?>

                                            <img
                                                class="barcode-img"
                                                alt="barcode"
                                                src="barcode.php?codetype=Code128&size=15&text=<?= urlencode($barang['barcode']); ?>&print=true"
                                            >

                                        <?php else : ?>
                                            -
                                        <?php endif; ?>
                                    </td>

                                    <!-- TANGGAL -->
                                    <td>
                                        <?= date(
                                            "d/m/Y | H:i:s",
                                            strtotime($barang['tanggal'])
                                        ); ?>
                                    </td>

                                    <!-- AKSI -->
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center">

                                            <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>"
                                               class="btn btn-success btn-sm mr-1">
                                                <i class="fas fa-edit"></i>
                                                Ubah
                                            </a>

                                            <a href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Yakin Data Barang Akan Dihapus?');">
                                                <i class="fas fa-trash"></i>
                                                Hapus
                                            </a>

                                        </div>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="7" class="text-center">
                                    Data barang tidak ditemukan.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="mt-2 justify-content-end d-flex">

                <nav aria-label="Page navigation">

                    <ul class="pagination">

                        <?php if ($halamanAktif > 1) : ?>
                            <li class="page-item">
                                <a class="page-link"
                                   href="?<?= http_build_query(array_merge($_GET, ['halaman' => $halamanAktif - 1])); ?>">
                                    &laquo;
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>

                            <?php if ($i == $halamanAktif) : ?>
                                <li class="page-item active">
                                    <a class="page-link" href="#">
                                        <?= $i; ?>
                                    </a>
                                </li>
                            <?php else : ?>
                                <li class="page-item">
                                    <a class="page-link"
                                       href="?<?= http_build_query(array_merge($_GET, ['halaman' => $i])); ?>">
                                        <?= $i; ?>
                                    </a>
                                </li>
                            <?php endif; ?>

                        <?php endfor; ?>

                        <?php if ($halamanAktif < $jumlahHalaman) : ?>
                            <li class="page-item">
                                <a class="page-link"
                                   href="?<?= http_build_query(array_merge($_GET, ['halaman' => $halamanAktif + 1])); ?>">
                                    &raquo;
                                </a>
                            </li>
                        <?php endif; ?>

                    </ul>

                </nav>

            </div>

        </div>
    </div>

</div>
</section>

<!-- MODAL FILTER DATA -->
<div class="modal fade" id="modalFilter">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header bg-success">

                <h4 class="modal-title">
                    Filter Data
                </h4>

                <button type="button"
                        class="close"
                        data-dismiss="modal">
                    <span>&times;</span>
                </button>

            </div>

            <form method="GET" action="index.php">

                <div class="modal-body">

                    <div class="form-group">
                        <label>Tanggal Awal</label>

                        <input type="date"
                               name="tanggal_awal"
                               class="form-control"
                               value="<?= htmlspecialchars($tanggal_awal); ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Akhir</label>

                        <input type="date"
                               name="tanggal_akhir"
                               class="form-control"
                               value="<?= htmlspecialchars($tanggal_akhir); ?>"
                               required>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            name="filter"
                            value="1"
                            class="btn btn-success">
                        Submit
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php include 'layout/footer.php'; ?>
