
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

// ======================================
// PROSES TAMBAH SISWA
// ======================================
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

<!-- ======================================
     JUDUL HALAMAN
====================================== -->
<div class="content-header">
    <div class="container-fluid">
        <h1>Tambah Siswa</h1>
    </div>
</div>

<!-- ======================================
     FORM TAMBAH SISWA
====================================== -->
<section class="content">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Form Tambah Siswa</h3>
            </div>

            <div class="card-body">

                <form action="" method="post" enctype="multipart/form-data">

                    <!-- NAMA SISWA -->
                    <div class="form-group">
                        <label for="nama">Nama Siswa</label>

                        <input type="text"
                               class="form-control"
                               id="nama"
                               name="nama"
                               placeholder="Nama Siswa..."
                               required>
                    </div>

                    <!-- JURUSAN DAN JENIS KELAMIN -->
                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">

                                <label for="jurusan">Jurusan</label>

                                <select name="jurusan"
                                        id="jurusan"
                                        class="form-control"
                                        required>

                                    <option value="">-- Pilih Jurusan --</option>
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

                    <!-- TELEPON DAN EMAIL -->
                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">

                                <label for="telepon">Telepon</label>

                                <input type="number"
                                       class="form-control"
                                       id="telepon"
                                       name="telepon"
                                       placeholder="Telepon..."
                                       required>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">

                                <label for="email">Email</label>

                                <input type="email"
                                       class="form-control"
                                       id="email"
                                       name="email"
                                       placeholder="Email..."
                                       required>

                            </div>
                        </div>

                    </div>

                    <!-- ======================================
                         ALAMAT - CKEDITOR FULL
                    ====================================== -->
                    <div class="form-group">

                        <label for="alamat">Alamat</label>

                        <textarea name="alamat"
                                  id="alamat"
                                  class="form-control"></textarea>

                    </div>

                    <div class="form-group">
                        <label for="foto">Foto</label>

                    <div class="d-flex align-items-center justify-content-between">
                <input
                    type="file"
                    class="form-control"
                    id="foto"
                    name="foto"
                    accept="image/*"
                    onchange="previewImg()"
                    required
                    style="width: 350px;"
                >

            <button type="submit" name="tambah" class="btn btn-primary ml-auto">
               <i class="fas fa-plus-circle"></i> Tambah
            </button>
                </div>

                    <div class="mt-2">
                        <img src="" alt="Preview Foto"
                        class="img-thumbnail img-preview"
                        width="120" style="display: none;">
                    </div>
                        </div>

                        <!-- PREVIEW FOTO -->
                        <div class="mt-2">

                            <img src=""
                                 alt="Preview Foto"
                                 class="img-thumbnail img-preview"
                                 width="120"
                                 style="display: none;">

                        </div>

                    </div>

                </form>

            </div>
        </div>

    </div>
</section>

<!-- ======================================
     PREVIEW FOTO
====================================== -->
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

    } else {

        imgPreview.src = '';
        imgPreview.style.display = 'none';

    }
}

</script>


<!-- CKEDITOR 4 FULL -->
<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof CKEDITOR === 'undefined') {
        alert('CKEditor gagal dimuat. Periksa koneksi internet.');
        return;
    }

    CKEDITOR.replace('alamat', {
        height: 750,
        width: '100%',
        toolbarCanCollapse: false,
        resize_enabled: true
    });

});
</script>

<script>

CKEDITOR.replace('alamat', {

    height: 750,

    width: '100%',

    resize_enabled: true,

    toolbarCanCollapse: false,

    removePlugins: 'elementspath',

    toolbar: [

        {
            name: 'document',
            items: [
                'Source',
                'Save',
                'NewPage',
                'ExportPdf',
                'Preview',
                'Print',
                'Templates'
            ]
        },

        {
            name: 'clipboard',
            items: [
                'Cut',
                'Copy',
                'Paste',
                'PasteText',
                'PasteFromWord',
                '-',
                'Undo',
                'Redo'
            ]
        },

        {
            name: 'editing',
            items: [
                'Find',
                'Replace',
                '-',
                'SelectAll',
                'Scayt'
            ]
        },

        {
            name: 'forms',
            items: [
                'Form',
                'Checkbox',
                'Radio',
                'TextField',
                'Textarea',
                'Select',
                'Button',
                'ImageButton',
                'HiddenField'
            ]
        },

        '/',

        {
            name: 'basicstyles',
            items: [
                'Bold',
                'Italic',
                'Underline',
                'Strike',
                'Subscript',
                'Superscript',
                '-',
                'RemoveFormat'
            ]
        },

        {
            name: 'paragraph',
            items: [
                'NumberedList',
                'BulletedList',
                '-',
                'Outdent',
                'Indent',
                '-',
                'Blockquote',
                'CreateDiv',
                '-',
                'JustifyLeft',
                'JustifyCenter',
                'JustifyRight',
                'JustifyBlock',
                '-',
                'BidiLtr',
                'BidiRtl'
            ]
        },

        {
            name: 'links',
            items: [
                'Link',
                'Unlink',
                'Anchor'
            ]
        },

        {
            name: 'insert',
            items: [
                'Image',
                'Table',
                'HorizontalRule',
                'Smiley',
                'SpecialChar',
                'PageBreak',
                'Iframe'
            ]
        },

        '/',

        {
            name: 'styles',
            items: [
                'Styles',
                'Format',
                'Font',
                'FontSize'
            ]
        },

        {
            name: 'colors',
            items: [
                'TextColor',
                'BGColor'
            ]
        },

        {
            name: 'tools',
            items: [
                'Maximize',
                'ShowBlocks',
                'About'
            ]
        }

    ]

});

</script>

<?php include 'layout/footer.php'; ?>