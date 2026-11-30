<?php

session_start();

if (!isset($_SESSION['login'])) {
    echo "<script>
            document.location.href = 'login.php';
          </script>";
    exit;
}

$title = 'Tambah Siswa';

include 'layout/header.php';

if (isset($_POST['tambah'])) {
    if (create_siswa($_POST) > 0) {
        echo "<script>
                alert('Data Siswa Berhasil Ditambahkan');
                document.location.href = 'siswa.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Data Siswa Gagal Ditambahkan');
                document.location.href = 'siswa.php';
              </script>";
        exit;
    }
}

?>

<!-- Judul Halaman -->
<div class="content-header">
    <div class="container-fluid">
        <h1>Tambah Siswa</h1>
    </div>
</div>

<!-- Isi Halaman -->
<section class="content">
    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Siswa</h3>
            </div>

            <div class="card-body">

                <form action="" method="post" enctype="multipart/form-data">

                    <!-- Nama Siswa -->
                    <div class="form-group">
                        <label for="nama">Nama Siswa</label>
                        <input type="text"
                               class="form-control"
                               id="nama"
                               name="nama"
                               placeholder="Nama Siswa..."
                               required>
                    </div>

                    <!-- Program Studi dan Jenis Kelamin -->
                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jurusan">Jurusan</label>
                                <select name="jurusan"
                                        id="jurusan"
                                        class="form-control"
                                        required>
                                    <option value="">-- Pilih jurusan --</option>
                                    <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                                    <option value="Teknik Alat Berat">Teknik Alat Berat</option>
                                    <option value="Teknik Sepeda Motor">Teknik Sepeda Motor</option>
                                    <option value="Teknik Kendaraan Ringan">Teknik Kendaraan Ringan</option>
                                    <option value="Agribisnis Tanaman Pangan Hortikultura">Agribisnis Tanaman Pangan Hortikultura</option>
                                    <option value="Agribisnis Pengolahan Hasil Pertanian">Agribisnis Pengolahan Hasil Pertanian</option>
                                    <option value="Teknik Logistik">Teknik Logistik</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jk">Jenis Kelamin</label>
                                <select name="jk"
                                        id="jk"
                                        class="form-control"
                                        required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki laki">Laki laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <!-- Telepon -->
                    <div class="form-group">
                        <label for="telepon">Telepon</label>
                        <input type="number"
                               class="form-control"
                               id="telepon"
                               name="telepon"
                               placeholder="Telepon..."
                               required>
                    </div>

                    <!-- Alamat -->
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea name="alamat"
                                  id="alamat"
                                  class="form-control"
                                  rows="4"></textarea>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email"
                               class="form-control"
                               id="email"
                               name="email"
                               placeholder="Email..."
                               required>
                    </div>

                    <!-- Foto -->
                    <div class="form-group">
                        <label for="foto">Foto</label>
                        <input type="file"
                               class="form-control"
                               id="foto"
                               name="foto"
                               accept="image/*"
                               onchange="previewImg()">

                        <div class="mt-2">
                            <img src=""
                                 alt="Preview Foto"
                                 class="img-thumbnail img-preview"
                                 width="120"
                                 style="display: none;">
                        </div>
                    </div>

                    <!-- Tombol Tambah -->
                    <div class="text-right">
                        <button type="submit"
                                name="tambah"
                                class="btn btn-primary">
                            <i class="fas fa-plus-circle"></i> Tambah
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</section>

<!-- Preview Foto -->
<script>
function previewImg() {
    const foto = document.querySelector('#foto');
    const imgPreview = document.querySelector('.img-preview');

    if (foto.files && foto.files[0]) {
        const fileFoto = new FileReader();

        fileFoto.onload = function(e) {
            imgPreview.src = e.target.result;
            imgPreview.style.display = 'block';
        };

        fileFoto.readAsDataURL(foto.files[0]);
    }
}
</script>

<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/4.25.2-lts/full/standard/ckeditor.js"></script>

<script>
CKEDITOR.replace('alamat', {
    height: 250,
    toolbarCanCollapse: false
});
</script>

<?php include 'layout/footer.php'; ?>