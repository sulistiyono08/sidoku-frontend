<?php
// koneksi ke database
include 'koneksi.php';

// ambil nik dari GET
$nik = isset($_GET['nik']) ? trim($_GET['nik']) : '';

// default $result = null
$result = null;

// query hanya jika nik diisi
if ($nik != '') {
  // query dasar – PAKAI GROUP_CONCAT
  $query = "SELECT 
              p.id_pengajuan,
              p.tanggal_pengajuan,
              pel.nama_pelapor,
              pel.nik_pelapor,
              jz.nama_jenazah,
              jz.nik_jenazah,
              GROUP_CONCAT(s.nama_saksi SEPARATOR ', ') AS nama_saksi,
              GROUP_CONCAT(s.nik_saksi SEPARATOR ', ') AS nik_saksi
            FROM pengajuan p
            LEFT JOIN pelapor pel ON p.id_pelapor = pel.id_pelapor
            LEFT JOIN jenazah jz ON p.id_jenazah = jz.id_jenazah
            LEFT JOIN saksi s ON p.id_pengajuan = s.id_pengajuan
            WHERE jz.nik_jenazah LIKE '%$nik%'
            GROUP BY p.id_pengajuan 
            ORDER BY p.tanggal_pengajuan DESC";
  $result = mysqli_query($conn, $query);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Daftar Pengajuan Akta Kematian</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: #f5f7fa;
      color: #333;
      line-height: 1.6;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    header {
      background: linear-gradient(135deg, #1a3a8f 0%, #2d5bbd 100%);
      color: white;
      padding: 25px 0;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .header-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo-container {
      display: flex;
      align-items: center;
    }

    .logo-img img {
      width: 70px;
      height: 70px;
      margin-right: 15px;
    }

    .title-container h1 {
      font-size: 22px;
      margin-bottom: 5px;
    }

    .title-container h2 {
      font-size: 16px;
      font-weight: normal;
    }

    nav {
      background-color: #fff;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .nav-container {
      display: flex;
      justify-content: center;
    }

    .nav-menu {
      display: flex;
      list-style: none;
    }

    .nav-menu li {
      padding: 15px 25px;
      position: relative;
    }

    .nav-menu li a {
      text-decoration: none;
      color: #444;
      font-weight: 500;
      transition: color 0.3s;
      display: flex;
      align-items: center;
    }

    .nav-menu li a:hover {
      color: #1a3a8f;
    }

    footer {
      background-color: #1a3a8f;
      color: white;
      padding: 30px 0;
      text-align: center;
      margin-top: 40px;
    }

    .table-wrapper {
      background: #fff;
      padding: 30px;
      margin: 40px auto;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th,
    td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: left;
      vertical-align: top;
    }

    th {
      background: #1a3a8f;
      color: #fff;
    }

    tr:hover {
      background: #f2f2f2;
    }

    .btn-detail {
      padding: 6px 12px;
      background: #1a3a8f;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      font-size: 14px;
    }

    .btn-detail:hover {
      background: #244b9b;
    }

    h2.table-title {
      text-align: center;
      color: #1a3a8f;
      margin-bottom: 20px;
    }

    .filter-box {
      margin-bottom: 20px;
      text-align: center;
    }

    .filter-box input,
    .filter-box button {
      padding: 8px 12px;
      margin: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .footer-contact {
      margin: 15px 0;
    }

    .copyright {
      margin-top: 20px;
      font-size: 14px;
      opacity: 0.8;
    }
  </style>
</head>

<body>
  <!-- Header -->
  <header>
    <div class="container header-content">
      <div class="logo-container">
        <div class="logo-img">
          <img src="../img/Tubankab.png" alt="Logo Kabupaten Tuban" />
        </div>
        <div class="title-container">
          <h1>SISTEM INFORMASI DOKUMEN ON-LINE KEPENDUDUKAN</h1>
          <h2>KABUPATEN TUBAN</h2>
        </div>
      </div>
    </div>
  </header>

  <!-- Navbar -->
  <nav>
    <div class="container nav-container">
      <ul class="nav-menu">
        <li><a href="../beranda1/beranda.html"><i class="fas fa-home"></i> Beranda</a></li>
        <li><a href="form kematian.php"><i class="fas fa-user-plus"></i> Form Pendaftaran</a></li>
        <li><a href="list_pengajuan.php" class="active"><i class="fas fa-cross"></i> Akta Kematian</a></li>
        <li><a href="../cek status.html"><i class="fas fa-search"></i> Cek Status</a></li>
        <li><a href="bantuan.html"><i class="fas fa-question-circle"></i> Bantuan</a></li>
      </ul>
    </div>
  </nav>

  <!-- List Pengajuan -->
  <main class="container">
    <div class="table-wrapper">
      <h2 class="table-title"><i class="fas fa-list"></i> Daftar Pengajuan Akta Kematian</h2>

      <!-- Filter NIK Jenazah -->
      <div class="filter-box">
        <form method="get">
          <input type="text" name="nik" placeholder="Cari NIK Jenazah" value="<?= htmlspecialchars($nik) ?>" />
          <button type="submit">Cari</button>
          <a href="list_pengajuan.php" class="btn-detail">Reset</a>
        </form>
      </div>

      <?php if ($nik != ''): // hanya tampilkan tabel jika nik diisi 
      ?>
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Tanggal Pengajuan</th>
              <th>Nama Pelapor</th>
              <th>NIK Pelapor</th>
              <th>Nama Jenazah</th>
              <th>NIK Jenazah</th>
              <th>Nama Saksi</th>
              <th>NIK Saksi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            if ($result && mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= date('d-m-Y', strtotime($row['tanggal_pengajuan'])); ?></td>
                  <td><?= $row['nama_pelapor']; ?></td>
                  <td><?= $row['nik_pelapor']; ?></td>
                  <td><?= $row['nama_jenazah']; ?></td>
                  <td><?= $row['nik_jenazah']; ?></td>
                  <td><?= $row['nama_saksi']; ?></td>
                  <td><?= $row['nik_saksi']; ?></td>
                  <td>
                    <a href="tampil.php?id=<?= $row['id_pengajuan']; ?>" class="btn-detail">
                      <i class="fas fa-eye"></i> Detail
                    </a>
                  </td>
                </tr>
              <?php }
            } else { ?>
              <tr>
                <td colspan="9" style="text-align:center;">Data tidak ditemukan</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </main>

  <!-- Footer -->
  <footer>
    <div class="container footer-content">
      <div class="footer-logo"><i class="fas fa-file-contract"></i> SIDOKU KABUPATEN TUBAN</div>
      <div class="footer-info">Sistem Informasi Dokumen On-line Kependudukan Kabupaten Tuban - Melayani Masyarakat dengan Cepat dan Akurat</div>
      <div class="footer-contact">
        <p><i class="fas fa-map-marker-alt"></i> Jl. Raya Tuban No. 123, Tuban</p>
        <p><i class="fas fa-phone"></i> (0356) 321654</p>
        <p><i class="fas fa-envelope"></i> info@sidoku-tuban.go.id</p>
      </div>
      <div class="copyright">&copy; 2025 Dinas Kependudukan dan Pencatatan Sipil Kabupaten Tuban</div>
    </div>
  </footer>
</body>

</html>