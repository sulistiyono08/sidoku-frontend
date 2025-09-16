<?php
include 'koneksi.php'; // file koneksi mysqli

// Fungsi validasi NIK
function validasi_nik($nik)
{
    return preg_match('/^\d{16}$/', $nik);
}

// Ambil data POST
$namaPelapor   = $_POST['namaPelapor'];
$nikPelapor    = $_POST['nikPelapor'];
$alamatPelapor = $_POST['alamatPelapor'];

$namaJenazah   = $_POST['namaJenazah'];
$nikJenazah    = $_POST['nikJenazah'];
$tglKematian   = $_POST['tglKematian'];
$jamKematian   = $_POST['jamKematian'];
$tempatKematian = $_POST['tempatKematian'];
$sebab         = $_POST['sebab'];

$namaAyah      = $_POST['namaAyah'];
$namaIbu       = $_POST['namaIbu'];

$namaSaksi1    = $_POST['namaSaksi1'];
$nikSaksi1     = $_POST['nikSaksi1'];
$namaSaksi2    = $_POST['namaSaksi2'];
$nikSaksi2     = $_POST['nikSaksi2'];

// Validasi NIK server-side
if (
    !validasi_nik($nikPelapor) || !validasi_nik($nikJenazah) ||
    ($nikSaksi1 && !validasi_nik($nikSaksi1)) ||
    ($nikSaksi2 && !validasi_nik($nikSaksi2))
) {
    die("NIK harus 16 digit angka. <a href='form.html'>Kembali</a>");
}

// Insert ke pelapor
mysqli_query($conn, "INSERT INTO pelapor (nama_pelapor, nik_pelapor, alamat_pelapor)
VALUES ('$namaPelapor','$nikPelapor','$alamatPelapor')");
$id_pelapor = mysqli_insert_id($conn);

// Insert ke jenazah
mysqli_query($conn, "INSERT INTO jenazah (nama_jenazah, nik_jenazah, tgl_kematian, jam_kematian, tempat_kematian, sebab)
VALUES ('$namaJenazah','$nikJenazah','$tglKematian','$jamKematian','$tempatKematian','$sebab')");
$id_jenazah = mysqli_insert_id($conn);

// Insert ke orang tua
mysqli_query($conn, "INSERT INTO orang_tua (id_jenazah, nama_ayah, nama_ibu)
VALUES ('$id_jenazah','$namaAyah','$namaIbu')");

// Insert ke pengajuan
mysqli_query($conn, "INSERT INTO pengajuan (id_pelapor,id_jenazah)
VALUES ('$id_pelapor','$id_jenazah')");
$id_pengajuan = mysqli_insert_id($conn);

// Insert saksi 1
if (!empty($namaSaksi1)) {
    mysqli_query($conn, "INSERT INTO saksi (id_pengajuan, nama_saksi, nik_saksi)
    VALUES ('$id_pengajuan','$namaSaksi1','$nikSaksi1')");
}

// Insert saksi 2
if (!empty($namaSaksi2)) {
    mysqli_query($conn, "INSERT INTO saksi (id_pengajuan, nama_saksi, nik_saksi)
    VALUES ('$id_pengajuan','$namaSaksi2','$nikSaksi2')");
}

echo "<script>
alert('Data berhasil disimpan!');
window.location.href='form kematian.php';
</script>";
