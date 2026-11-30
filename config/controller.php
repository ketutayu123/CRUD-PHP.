
<?php

function select($query)
{
    global $db;

    $result = mysqli_query($db, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

// =================================
// FUNGSI BARANG
// =================================

// Tambah barang
function create_barang($post)
{
    global $db;

    $nama    = $post['nama'];
    $jumlah  = $post['jumlah'];
    $harga   = $post['harga'];
    $barcode = rand(100000, 999999);

    $query = "INSERT INTO barang VALUES(null, '$nama', '$jumlah', '$harga', '$barcode', CURRENT_TIMESTAMP())";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// Ubah barang
function update_barang($post)
{
    global $db;

    $id_barang = $post['id_barang'];
    $nama      = $post['nama'];
    $jumlah    = $post['jumlah'];
    $harga     = $post['harga'];

    $query = "UPDATE barang SET nama = '$nama', jumlah = '$jumlah', harga = '$harga' WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// Hapus barang
function delete_barang($id_barang)
{
    global $db;

    $query = "DELETE FROM barang WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// =================================
// FUNGSI SISWA
// =================================

// Tambah siswa
function create_siswa($post)
{
    global $db;

    $nama    = strip_tags($post['nama']);
    $jurusan = strip_tags($post['jurusan']);
    $jk      = strip_tags($post['jk']);
    $telepon = strip_tags($post['telepon']);
    $alamat  = $post['alamat'];
    $email   = strip_tags($post['email']);

    $foto = upload_file();

    if (!$foto) {
        return false;
    }

    $query = "INSERT INTO siswa VALUES(null, '$nama', '$jurusan', '$jk', '$telepon', '$alamat', '$email', '$foto')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// Upload foto siswa
function upload_file()
{
    $namaFile = $_FILES['foto']['name'];
    $error    = $_FILES['foto']['error'];
    $tmpName  = $_FILES['foto']['tmp_name'];

    if ($error === 4) {
        echo "<script>
            alert('Pilih foto terlebih dahulu!');
            document.location.href = 'tambah-siswa.php';
        </script>";
        exit;
    }

    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiFile = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiFile, $ekstensiValid)) {
        echo "<script>
            alert('Format file tidak valid!');
            document.location.href = 'tambah-siswa.php';
        </script>";
        exit;
    }

    $namaFileBaru = uniqid() . '.' . $ekstensiFile;

    move_uploaded_file($tmpName, 'assets/img/' . $namaFileBaru);

    return $namaFileBaru;
}

// Hapus siswa
function delete_siswa($id_siswa)
{
    global $db;

    $data = select("SELECT * FROM siswa WHERE id_siswa = $id_siswa");

    if (empty($data)) {
        return false;
    }

    $foto = $data[0]['foto'];

    if (!empty($foto) && file_exists('assets/img/' . $foto)) {
        unlink('assets/img/' . $foto);
    }

    $query = "DELETE FROM siswa WHERE id_siswa = $id_siswa";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// Ubah siswa
function update_siswa($post)
{
    global $db;

    $id_siswa = $post['id_siswa'];
    $nama     = strip_tags($post['nama']);
    $jurusan  = strip_tags($post['jurusan']);
    $jk       = strip_tags($post['jk']);
    $telepon  = strip_tags($post['telepon']);
    $alamat   = $post['alamat'];
    $email    = strip_tags($post['email']);
    $fotoLama = $post['fotoLama'];

    if ($_FILES['foto']['error'] == 4) {
        $foto = $fotoLama;
    } else {
        $foto = upload_file();

        if (!$foto) {
            return false;
        }
    }

    $query = "UPDATE siswa SET
        nama = '$nama',
        jurusan = '$jurusan',
        jk = '$jk',
        telepon = '$telepon',
        alamat = '$alamat',
        email = '$email',
        foto = '$foto'
        WHERE id_siswa = '$id_siswa'";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// =================================
// FUNGSI AKUN
// =================================

// Tambah akun
function create_akun($post)
{
    global $db;

    $nama     = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email    = strip_tags($post['email']);
    $password = strip_tags($post['password']);
    $level    = strip_tags($post['level']);

    $password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO akun VALUES(null, '$nama', '$username', '$email', '$password', '$level')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// Hapus akun
function delete_akun($id_akun)
{
    global $db;

    $query = "DELETE FROM akun WHERE id_akun = $id_akun";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// Ubah akun
function update_akun($post)
{
    global $db;

    $id_akun  = strip_tags($post['id_akun']);
    $nama     = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email    = strip_tags($post['email']);
    $password = strip_tags($post['password']);
    $level    = strip_tags($post['level']);

    $password = password_hash($password, PASSWORD_DEFAULT);

    $query = "UPDATE akun SET
        nama = '$nama',
        username = '$username',
        email = '$email',
        password = '$password',
        level = '$level'
        WHERE id_akun = $id_akun";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}
