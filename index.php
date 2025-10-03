<?php
include 'koneksi.php';

// PROSES SIMPAN
if (isset($_POST['simpan'])) {
    $nama_film = $_POST['nama_film'];
    $sutradara = $_POST['sutradara'];
    $genre = $_POST['genre'];
    $durasi = $_POST['durasi'];
    $sinopsis = $_POST['sinopsis'];
    $status = $_POST['status'];
    $poster = $_FILES['poster']['name'];
    $poster_size = $_FILES['poster']['size'];
    $poster_temp_name = $_FILES['poster']['tmp_name'];
    $poster_folder = 'img/' . $poster;

    if ($poster_size > 5000000) {
        echo "Ukuran gambar terlalu besar";
        exit();
    } else {
        $tambah_data = mysqli_query($koneksi, "INSERT INTO FILM (nama, sutradara, genre, durasi, sinopsis, poster, status) VALUES ('$nama_film', '$sutradara', '$genre', '$durasi', '$sinopsis', '$poster', '$status')");
        if ($tambah_data) {
            move_uploaded_file($poster_temp_name, $poster_folder);
            header("location:index.php?tambah=sukses");
            exit();
        } else {
            echo "Gagal insert data: " . mysqli_error($koneksi);
            exit();
        }
    }
}

// PROSES UPDATE
if (isset($_POST['update'])) {
    $id_film = $_POST['id_film'];
    $update_data = mysqli_query($koneksi, "UPDATE FILM SET status = 'now playing' WHERE id_film = '$id_film'");
    if ($update_data) {
        header("location:index.php?update=sukses");
        exit();
    }
}

// PROSES DELETE
if (isset($_POST['delete'])) {
    $id_film = $_POST['id_film'];
    $delete_data = mysqli_query($koneksi, "DELETE FROM film WHERE id_film = '$id_film'");
    if ($delete_data) {
        header("location:index.php?delete=sukses");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Film Management App</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <style>
    body {
      background: linear-gradient(135deg, #667eea, #764ba2);
      min-height: 100vh;
    }
    .container {
      margin-top: 30px;
      margin-bottom: 30px;
      background: #fff;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }
    .card img {
      height: 300px;
      object-fit: cover;
    }
    .modal-body img {
      max-height: 400px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 20px;
    }
    /* Navbar custom */
    .navbar-custom {
      background-color: #000; /* hitam */
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
    }
    .navbar-brand {
      font-size: 20px;
      font-weight: bold;
      color: white;
      text-decoration: none;
    }
    .navbar-center {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
    }
    .navbar-center a {
      color: white;
      text-decoration: none;
      font-weight: bold;
    }
    .navbar-center a:hover {
      color: #f39c12;
    }
    .navbar-right a {
      color: white;
      text-decoration: none;
      margin-left: 20px;
    }
    .navbar-right a:hover {
      color: #f39c12;
    }
  </style>
</head>
<body>

<!-- 🔹 Navbar -->
<div class="navbar-custom">
  <div class="navbar-brand">🎬 FilmApp</div>
  
  <div class="navbar-center">
    <a href="index.php">Home</a>
  </div>
  
  <div class="navbar-right">
    <a href="login.php" title="Login">
      <i class="bi bi-person-circle" style="font-size: 22px;"></i>
    </a>
  </div>
</div>

<div class="container">
  <h1 class="text-center text-primary mb-4">🎬 Film Management App</h1>

  <!-- FORM TAMBAH FILM -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-primary text-white">Tambah Film</div>
    <div class="card-body">
      <form action="" method="post" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Nama Film</label>
          <input type="text" name="nama_film" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Sutradara</label>
          <input type="text" name="sutradara" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Genre</label>
          <select name="genre" class="form-select" required>
            <option value="">Pilih Genre</option>
            <option value="aksi">Aksi</option>
            <option value="komedi">Komedi</option>
            <option value="drama">Drama</option>
            <option value="horor">Horor</option>
            <option value="romansa">Romansa</option>
            <option value="thriller">Thriller</option>
            <option value="fantasi">Fantasi</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Durasi</label>
          <input type="text" name="durasi" class="form-control" required pattern="[0-9]{2}:[0-9]{2}:[0-9]{2}" value="00:00:00">
        </div>
        <div class="col-md-4">
          <label class="form-label">Poster</label>
          <input type="file" name="poster" class="form-control" accept="image/*" required>
        </div>
        <div class="col-12">
          <label class="form-label">Sinopsis</label>
          <textarea name="sinopsis" class="form-control" rows="3" required></textarea>
        </div>
        <div class="col-12">
          <label class="form-label me-3">Status</label>
          <div class="form-check form-check-inline">
            <input type="radio" name="status" value="upcoming" class="form-check-input" checked>
            <label class="form-check-label">Upcoming</label>
          </div>
          <div class="form-check form-check-inline">
            <input type="radio" name="status" value="now playing" class="form-check-input">
            <label class="form-check-label">Now Playing</label>
          </div>
        </div>
        <div class="col-12">
          <button type="submit" name="simpan" class="btn btn-success w-100">Simpan Film</button>
        </div>
      </form>
    </div>
  </div>

  <!-- SEARCH BAR -->
  <form method="get" class="mb-4">
    <input type="search" name="search" class="form-control form-control-lg" placeholder="🔍 Cari film...">
  </form>

  <!-- LIST FILM UPCOMING -->
  <div class="row">
    <h3 class="text-center text-warning">🔥 Upcoming!</h3>
    <?php
    $result = mysqli_query($koneksi, "SELECT * FROM FILM WHERE status='upcoming'");
    while ($film = mysqli_fetch_assoc($result)) { ?>
      <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
          <img src="img/<?= $film['poster']; ?>" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title"><?= $film['nama']; ?></h5>
            <p class="card-text"><small><?= ucfirst($film['genre']); ?> | <?= $film['durasi']; ?></small></p>
            <form method="post" class="d-grid gap-2">
              <input type="hidden" name="id_film" value="<?= $film['id_film']; ?>">
              <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal<?= $film['id_film']; ?>">Detail</button>
              <button type="submit" name="update" class="btn btn-success">Now Playing</button>
              <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
          </div>
        </div>
      </div>

      <!-- Modal Detail -->
      <div class="modal fade" id="modal<?= $film['id_film']; ?>" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header bg-primary text-white">
              <h5 class="modal-title"><?= $film['nama']; ?></h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <img src="img/<?= $film['poster']; ?>" class="img-fluid mb-3">
              <p><b>Genre:</b> <?= ucfirst($film['genre']); ?></p>
              <p><b>Durasi:</b> <?= $film['durasi']; ?></p>
              <p><b>Sutradara:</b> <?= $film['sutradara']; ?></p>
              <p><b>Sinopsis:</b> <?= $film['sinopsis']; ?></p>
            </div>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>

  <!-- NOW PLAYING -->
  <div class="row mt-5">
    <h3 class="text-center text-success">🎥 Now Playing!</h3>
    <?php
    $result = mysqli_query($koneksi, "SELECT * FROM FILM WHERE status='now playing'");
    while ($film = mysqli_fetch_assoc($result)) { ?>
      <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
          <img src="img/<?= $film['poster']; ?>" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title"><?= $film['nama']; ?></h5>
            <p class="card-text"><small><?= ucfirst($film['genre']); ?> | <?= $film['durasi']; ?></small></p>
            <form method="post" class="d-grid gap-2">
              <input type="hidden" name="id_film" value="<?= $film['id_film']; ?>">
              <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal<?= $film['id_film']; ?>">Detail</button>
              <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
