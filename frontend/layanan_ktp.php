<?php include '../backend/database.php';?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Layanan - Pembuatan KTP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <!-- Navbar -->
  <?php $page = "layanan"; ?>
  <?php include "page/navbar.php"; ?>

  <div class="container-fluid px-3">
    <!-- Judul -->
    <h2 class="fw-bold text-center mb-3">Layanan Kartu Tanda Penduduk (KTP)</h2>

    <!-- Gambar utama -->
    <img src="images/ktp.jpeg" class="img-fluid d-block mx-auto rounded mb-4 w-80" alt="Layanan KTP">

    <!-- Deskripsi -->
    <p>
      Kartu Tanda Penduduk (KTP) adalah identitas resmi yang wajib dimiliki oleh setiap warga negara Indonesia.
      Layanan ini mencakup pembuatan KTP baru, perpanjangan, maupun perubahan data pada KTP.
    </p>

    <!-- Prosedur -->
    <h5 class="fw-bold mt-4">Prosedur Pembuatan KTP:</h5>
    <ol>
      <li>Meminta Surat Pengantar ke RT/RW <br>
        Warga terlebih dahulu mendatangi RT/RW setempat untuk meminta surat pengantar sebagai syarat administrasi.
        </li>
      <li>RT/RW Memberikan Surat Pengantar <br>
        RT/RW akan memeriksa data, lalu memberikan surat pengantar resmi kepada warga.
      </li>
      <li>Datang ke Kantor Desa <br>
        Warga kemudian mendatangi kantor desa dengan membawa dokumen berupa KTP lama (jika ada), Kartu Keluarga (KK), dan surat pengantar dari RT/RW.
      </li>
      <li>Pemeriksaan Kelengkapan Berkas <br>
        Petugas desa melakukan pemeriksaan berkas. <br>
        Jika berkas belum lengkap, warga diminta kembali untuk melengkapinya terlebih dahulu. <br>
        Jika berkas sudah lengkap, maka proses dilanjutkan ke tahap berikutnya.
      </li>
      <li>Pembuatan Surat Pengantar Desa <br>
       Petugas desa membuatkan surat pengantar resmi untuk diajukan ke Dinas Kependudukan dan Catatan Sipil (Disdukcapil).
      </li>
      <li>Warga Mengajukan ke Disdukcapil <br>
       Selanjutnya, warga membawa seluruh berkas yang telah dilengkapi beserta surat pengantar dari desa menuju kantor Disdukcapil.
      </li>
      <li>Verifikasi Berkas oleh Disdukcapil <br>
       Petugas Disdukcapil melakukan verifikasi ulang untuk memastikan semua berkas sesuai dengan ketentuan yang berlaku.
      </li>
      <li>Proses Rekam Biometrik <br>
       Warga menjalani proses rekam biometrik, yang mencakup pengambilan foto, sidik jari, tanda tangan, dan iris mata jika diperlukan.
       </li>
      <li>Pencetakan KTP <br>
       Setelah seluruh proses selesai, Disdukcapil akan mencetak KTP baru untuk warga.
       </li>
      <li>Penyerahan KTP ke Warga <br>
       KTP yang sudah dicetak kemudian diserahkan langsung kepada warga yang bersangkutan, dan proses pembuatan KTP dinyatakan selesai.
       </li>
    </ol>

    <!-- Syarat -->
    <h5 class="fw-bold mt-4">Syarat Pengajuan KTP:</h5>
    <ul>
      <li>Fotokopi Kartu Keluarga (KK)</li>
      <li>Surat Pengantar dari RT/RW</li>
      <li>Fotokopi Akta Kelahiran</li>
    </ul>

   </div>

  <!-- Footer -->
  <?php include "page/footer.php"; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
