<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pengajuan Akta Kematian - SIDOKU Tuban</title>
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

    /* Header */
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

    /* Navbar */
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

    .nav-menu li a::before {
      content: "";
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 3px;
      background-color: #1a3a8f;
      transition: width 0.3s;
    }

    .nav-menu li a:hover::before {
      width: 100%;
    }

    /* Footer */
    footer {
      background-color: #1a3a8f;
      color: white;
      padding: 30px 0;
      text-align: center;
      margin-top: 40px;
    }

    .footer-content {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .footer-logo {
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
    }

    .footer-logo i {
      margin-right: 10px;
    }

    .footer-info {
      max-width: 600px;
      margin-bottom: 20px;
    }

    .footer-contact {
      margin: 15px 0;
    }

    .copyright {
      margin-top: 20px;
      font-size: 14px;
      opacity: 0.8;
    }

    /* Form */
    .form-wrapper {
      background: #fff;
      padding: 30px;
      margin: 40px auto;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .form-title {
      text-align: center;
      margin-bottom: 25px;
      font-size: 24px;
      color: #1a3a8f;
      border-bottom: 2px solid #e0e0e0;
      padding-bottom: 10px;
    }

    /* Grid */
    .grid-2 {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }

    form label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #444;
    }

    form input,
    form select,
    form textarea {
      width: 100%;
      padding: 12px 14px;
      border: 1px solid #ccc;
      border-radius: 8px;
      margin-bottom: 18px;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    form input:focus,
    form select:focus,
    form textarea:focus {
      outline: none;
      border-color: #1a3a8f;
      box-shadow: 0 0 6px rgba(26, 58, 143, 0.3);
    }

    .section-title {
      grid-column: 1/-1;
      background: #f0f3fa;
      padding: 10px;
      border-radius: 6px;
      color: #1a3a8f;
      font-weight: bold;
      margin-bottom: 10px;
    }

    /* Button */
    .btn-submit {
      display: inline-block;
      background: linear-gradient(135deg, #1a3a8f, #2d5bbd);
      color: #fff;
      padding: 12px 30px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      font-weight: 600;
      transition: all 0.3s;
      width: 100%;
    }

    .btn-submit:hover {
      background: linear-gradient(135deg, #14307a, #244b9b);
      transform: translateY(-2px);
      box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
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
        <li><a href="form kematian.php"><i class="fas fa-user-plus"></i> Form Pengajuan</a></li>
        <li><a href="list_pengajuan.php" class="active"><i class="fas fa-cross"></i> Akta Kematian</a></li>
        <li><a href="../cek status.html"><i class="fas fa-search"></i> Cek Status</a></li>
        <li><a href="bantuan.html"><i class="fas fa-question-circle"></i> Bantuan</a></li>
      </ul>
    </div>
  </nav>

  <!-- Form -->
  <main class="container">
    <div class="form-wrapper">
      <h2 class="form-title"><i class="fas fa-cross"></i> Form Pengajuan Akta Kematian</h2>
      <form action="proses.php" method="POST">

        <!-- Data Pelapor -->
        <div class="section-title">Data Pelapor</div>
        <div class="grid-2">
          <div>
            <label for="namaPelapor">Nama Pelapor</label>
            <input type="text" id="namaPelapor" name="namaPelapor" required />
          </div>
          <div>
            <label for="nikPelapor">NIK Pelapor</label>
            <input type="text" id="nikPelapor" name="nikPelapor" required pattern="\d{16}" maxlength="16" title="Harus 16 digit angka" />
          </div>
          <div style="grid-column: 1/-1;">
            <label for="alamatPelapor">Alamat Pelapor</label>
            <textarea id="alamatPelapor" name="alamatPelapor" rows="3"></textarea>
          </div>
        </div>

        <!-- Data Jenazah -->
        <div class="section-title">Data Jenazah</div>
        <div class="grid-2">
          <div>
            <label for="namaJenazah">Nama Lengkap</label>
            <input type="text" id="namaJenazah" name="namaJenazah" required />
          </div>
          <div>
            <label for="nikJenazah">NIK Jenazah</label>
            <input type="text" id="nikJenazah" name="nikJenazah" required pattern="\d{16}" maxlength="16" title="Harus 16 digit angka" />
          </div>
          <div>
            <label for="tglKematian">Tanggal Kematian</label>
            <input type="date" id="tglKematian" name="tglKematian" required />
          </div>
          <div>
            <label for="jamKematian">Jam Kematian</label>
            <input type="time" id="jamKematian" name="jamKematian" />
          </div>
          <div>
            <label for="tempatKematian">Tempat Kematian</label>
            <input type="text" id="tempatKematian" name="tempatKematian" />
          </div>
          <div>
            <label for="sebab">Sebab Kematian</label>
            <select id="sebab" name="sebab">
              <option value="">-- Pilih Sebab --</option>
              <option value="sakit">Sakit biasa / tua</option>
              <option value="wabah">Wabah Penyakit</option>
              <option value="kecelakaan">Kecelakaan</option>
              <option value="kriminal">Kriminalitas</option>
              <option value="bunuhdiri">Bunuh Diri</option>
              <option value="lainnya">Lainnya</option>
            </select>
          </div>
        </div>

        <!-- Data Orang Tua -->
        <div class="section-title">Data Orang Tua Jenazah</div>
        <div class="grid-2">
          <div>
            <label for="namaAyah">Nama Ayah</label>
            <input type="text" id="namaAyah" name="namaAyah" />
          </div>
          <div>
            <label for="namaIbu">Nama Ibu</label>
            <input type="text" id="namaIbu" name="namaIbu" />
          </div>
        </div>

        <!-- Data Saksi -->
        <div class="section-title">Data Saksi I</div>
        <div class="grid-2">
          <div>
            <label for="namaSaksi1">Nama Saksi I</label>
            <input type="text" id="namaSaksi1" name="namaSaksi1" />
          </div>
          <div>
            <label for="nikSaksi1">NIK Saksi I</label>
            <input type="text" id="nikSaksi1" name="nikSaksi1" pattern="\d{16}" maxlength="16" title="Harus 16 digit angka" />
          </div>
        </div>

        <div class="section-title">Data Saksi II</div>
        <div class="grid-2">
          <div>
            <label for="namaSaksi2">Nama Saksi II</label>
            <input type="text" id="namaSaksi2" name="namaSaksi2" />
          </div>
          <div>
            <label for="nikSaksi2">NIK Saksi II</label>
            <input type="text" id="nikSaksi2" name="nikSaksi2" pattern="\d{16}" maxlength="16" title="Harus 16 digit angka" />
          </div>
        </div>

        <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> Ajukan Permohonan</button>
      </form>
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