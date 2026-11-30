<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
   <a class="navbar-brand" href="#">
    <img src="image/smk.png" alt="Logo" height="40">
   </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Barang</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Siswa</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Modal
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div>
  <tabel class="container nt-5">
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hello, world!</title>
  </head>
  <body>
    <h1>Data Barang</h1>
    
   <table class="table table-striped table-hover table-bordered">
  <thead>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jumlah</th>
        <th>Harga</th>
        <th>Tanggal</th>
        <th>Aksi</th>
     </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td>Keyboard</td>
      <td>10</td>
      <td>150.000</td>
      <td>8/1/2026</td>
       <td>
            <button type="button" class="btn btn-primary">EDIT</button>
            <button type="button" class="btn btn-secondary">HAPUS</button>

        </td>
    </tr>
    <tr>
      <th scope="row">2</th>
      <td>Ram</td>
      <td>5</td>
      <td>50.000</td>
      <td>10/7/2026</td>
       <td>
            <button type="button" class="btn btn-primary">EDIT</button>
            <button type="button" class="btn btn-secondary">HAPUS</button>

        </td>
    </tr>
    <tr>
      <th scope="row">3</th>
      <td>Mouse</td>
      <td>25</td>
      <td>60.000</td>
      <td>5/8/2026</td>
       <td>
            <button type="button" class="btn btn-primary">EDIT</button>
            <button type="button" class="btn btn-secondary">HAPUS</button>

        </td>
    </tr>
    <tr>
      <th scope="row">4</th>
      <td>Speaker</td>
      <td>25</td>
      <td>200.000</td>
      <td>9/6/2026</td>
       <td>
            <button type="button" class="btn btn-primary">EDIT</button>
            <button type="button" class="btn btn-secondary">HAPUS</button>

        </td>
    </tr>
    <tr>
      <th scope="row">5</th>
      <td>Monitor</td>
      <td>15</td>
      <td>899.000</td>
      <td>3/4/2026</td>
      <td>
            <button type="button" class="btn btn-primary">EDIT</button>
            <button type="button" class="btn btn-secondary">HAPUS</button>

        </td>
    </tr>
  </tbody>
</table>
    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>