<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data pengajuan sesuai id
$q_pengajuan = mysqli_query($conn, "
SELECT 
  p.id_pengajuan,
  pel.nama_pelapor, pel.nik_pelapor, pel.alamat_pelapor,
  jz.id_jenazah, jz.nama_jenazah, jz.nik_jenazah, jz.tgl_kematian, jz.jam_kematian, jz.tempat_kematian, jz.sebab,
  ot.nama_ayah, ot.nama_ibu
FROM pengajuan p
LEFT JOIN pelapor pel ON p.id_pelapor = pel.id_pelapor
LEFT JOIN jenazah jz ON p.id_jenazah = jz.id_jenazah
LEFT JOIN orang_tua ot ON ot.id_jenazah = jz.id_jenazah
WHERE p.id_pengajuan = '$id'
LIMIT 1
");
$data = mysqli_fetch_assoc($q_pengajuan);

// Ambil saksi sesuai id_pengajuan
$q_saksi = mysqli_query($conn, "SELECT * FROM saksi WHERE id_pengajuan='$id' LIMIT 2");
$saksi = [];
while ($row = mysqli_fetch_assoc($q_saksi)) {
    $saksi[] = $row;
}
$saksi1 = isset($saksi[0]) ? $saksi[0] : ['nama_saksi' => '', 'nik_saksi' => ''];
$saksi2 = isset($saksi[1]) ? $saksi[1] : ['nama_saksi' => '', 'nik_saksi' => ''];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Formulir F-2.01</title>
    <style>
        @page {
            size: 21.5cm 33cm;
            margin: 1cm;
        }

        /* Kertas F4 */
        body {
            font-family: 'Times New Roman', serif;
            background: #fff;
            margin: 0;
            padding: 0;
            font-size: 11pt;
        }

        .form-container {
            background: #fff;
            padding: 10px;
            width: 19cm;
            margin: 0 auto;
            border: 1px solid #000;
            box-sizing: border-box;
        }

        .header {
            text-align: center;
            margin-bottom: 5px;
        }

        .header h1 {
            margin: 0;
            font-size: 13pt;
            text-transform: uppercase;
        }

        .header h2 {
            margin: 2px 0;
            font-size: 12pt;
        }

        .header h3 {
            margin: 2px 0;
            font-size: 11pt;
            text-decoration: underline;
        }

        .section-title {
            font-weight: bold;
            background: #e0e0e0;
            padding: 2px 5px;
            text-transform: uppercase;
            margin-top: 5px;
            border-left: 3px solid #000;
        }

        .grid-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px 10px;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 10pt;
            margin-top: 3px;
        }

        input,
        textarea {
            width: 100%;
            padding: 3px;
            font-size: 10pt;
            box-sizing: border-box;
            border: 1px solid #000;
            background: #f9f9f9;
        }

        textarea {
            resize: none;
            height: 40px;
        }

        .signature-block {
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
            font-size: 10pt;
        }

        .signature {
            width: 45%;
            text-align: center;
        }

        .signature-space {
            height: 50px;
        }

        .footer {
            text-align: center;
            font-size: 9pt;
            margin-top: 10px;
            border-top: 1px solid #000;
            padding-top: 3px;
            color: #555;
        }

        .buttons {
            text-align: center;
            margin-top: 8px;
        }

        button {
            background: #007bff;
            color: #fff;
            padding: 4px 10px;
            border: none;
            cursor: pointer;
            font-size: 9pt;
            margin: 0 5px;
        }

        button:hover {
            background: #0056b3;
        }

        @media print {
            button {
                display: none;
            }

            .form-container {
                box-shadow: none;
                border: none;
                margin: 0;
                width: 100%;
            }

            body {
                background: #fff;
            }
        }
    </style>
</head>

<body>
    <div class="form-container">
        <div class="header">
            <h1>PEMERINTAH REPUBLIK INDONESIA</h1>
            <h2>FORMULIR PELAPORAN PENCATATAN SIPIL</h2>
            <h3>FORMULIR F-2.01</h3>
        </div>

        <!-- Data Pelapor -->
        <div class="section-title">DATA PELAPOR</div>
        <div class="grid-2col">
            <div>
                <label>Nama Pelapor</label>
                <input type="text" value="<?= $data['nama_pelapor'] ?>" readonly>
            </div>
            <div>
                <label>NIK Pelapor</label>
                <input type="text" value="<?= $data['nik_pelapor'] ?>" readonly>
            </div>
        </div>
        <label>Alamat Pelapor</label>
        <textarea readonly><?= $data['alamat_pelapor'] ?></textarea>

        <!-- Data Jenazah -->
        <div class="section-title">DATA JENAZAH</div>
        <div class="grid-2col">
            <div>
                <label>Nama Lengkap</label>
                <input type="text" value="<?= $data['nama_jenazah'] ?>" readonly>
            </div>
            <div>
                <label>NIK Jenazah</label>
                <input type="text" value="<?= $data['nik_jenazah'] ?>" readonly>
            </div>
            <div>
                <label>Tanggal Kematian</label>
                <input type="text" value="<?= $data['tgl_kematian'] ?>" readonly>
            </div>
            <div>
                <label>Jam Kematian</label>
                <input type="text" value="<?= $data['jam_kematian'] ?>" readonly>
            </div>
            <div>
                <label>Tempat Kematian</label>
                <input type="text" value="<?= $data['tempat_kematian'] ?>" readonly>
            </div>
            <div>
                <label>Sebab Kematian</label>
                <input type="text" value="<?= $data['sebab'] ?>" readonly>
            </div>
        </div>

        <!-- Data Orang Tua -->
        <div class="section-title">DATA ORANG TUA JENAZAH</div>
        <div class="grid-2col">
            <div>
                <label>Nama Ayah</label>
                <input type="text" value="<?= $data['nama_ayah'] ?>" readonly>
            </div>
            <div>
                <label>Nama Ibu</label>
                <input type="text" value="<?= $data['nama_ibu'] ?>" readonly>
            </div>
        </div>

        <!-- Data Saksi -->
        <div class="section-title">DATA SAKSI</div>
        <div class="grid-2col">
            <div>
                <label>Nama Saksi I</label>
                <input type="text" value="<?= $saksi1['nama_saksi'] ?>" readonly>
            </div>
            <div>
                <label>NIK Saksi I</label>
                <input type="text" value="<?= $saksi1['nik_saksi'] ?>" readonly>
            </div>
            <div>
                <label>Nama Saksi II</label>
                <input type="text" value="<?= $saksi2['nama_saksi'] ?>" readonly>
            </div>
            <div>
                <label>NIK Saksi II</label>
                <input type="text" value="<?= $saksi2['nik_saksi'] ?>" readonly>
            </div>
        </div>

        <!-- Tanda Tangan -->
        <div class="signature-block">
            <div class="signature">
                <p>Pelapor</p>
                <div class="signature-space"></div>
                <p><u><?= $data['nama_pelapor'] ?></u></p>
            </div>
            <div class="signature">
                <p>Petugas Pencatat</p>
                <div class="signature-space"></div>
                <p><u>(..................................)</u></p>
            </div>
        </div>

        <div class="footer">
            <p>Formulir F2.01 - Pencatatan Sipil Dalam Wilayah NKRI</p>
            <p>* Hanya diisi untuk WNA atau WNI bukan penduduk</p>
            <p>** Hanya diisi untuk pencatatan kelahiran, lahir mati, dan kematian</p>
        </div>

        <div class="buttons">
            <button onclick="window.print()">🖨 Cetak</button>
            <button onclick="window.history.back()">⬅ Kembali</button>
        </div>
    </div>
</body>

</html>