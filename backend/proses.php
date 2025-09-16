<?php
// Panggil koneksi
include 'koneksi.php';

// Ambil data dari form
$namaPelapor    = $_POST['namaPelapor'];
$nikPelapor     = $_POST['nikPelapor'];
$alamatPelapor  = $_POST['alamatPelapor'];

$namaJenazah    = $_POST['namaJenazah'];
$nikJenazah     = $_POST['nikJenazah'];
$tglKematian    = $_POST['tglKematian'];
$jamKematian    = $_POST['jamKematian'];
$tempatKematian = $_POST['tempatKematian'];
$sebab          = $_POST['sebab'];

$namaAyah       = $_POST['namaAyah'];
$namaIbu        = $_POST['namaIbu'];

$namaSaksi1     = $_POST['namaSaksi1'];
$nikSaksi1      = $_POST['nikSaksi1'];
$namaSaksi2     = $_POST['namaSaksi2'];
$nikSaksi2      = $_POST['nikSaksi2'];

// Query insert
$sql = "INSERT INTO pengajuan_akta_kematian
(nama_pelapor, nik_pelapor, alamat_pelapor,
 nama_jenazah, nik_jenazah, tgl_kematian, jam_kematian, tempat_kematian, sebab_kematian,
 nama_ayah, nama_ibu,
 nama_saksi1, nik_saksi1, nama_saksi2, nik_saksi2)
VALUES
('$namaPelapor','$nikPelapor','$alamatPelapor',
 '$namaJenazah','$nikJenazah','$tglKematian','$jamKematian','$tempatKematian','$sebab',
 '$namaAyah','$namaIbu',
 '$namaSaksi1','$nikSaksi1','$namaSaksi2','$nikSaksi2')";

if ($conn->query($sql) === TRUE) {
    echo "Data berhasil disimpan!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
