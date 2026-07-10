<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Layanan Surat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <!-- Navbar -->
  <?php $page = "layanan"; ?>
  <?php include "page/navbar.php"; ?>

  <div class="container-fluid py-5 px-4">
    <!-- Judul -->
    <h2 class="fw-bold text-center">Layanan Surat</h2>

    <!-- Gambar utama -->
    <img src="images/surat.jpeg" class="img-fluid rounded d-block mx-auto rounded mb-4 w-80" alt="Surat Keterangan Usaha">

    <!-- Deskripsi -->
    <p>
      Surat Keterangan Usaha (SKU) adalah surat resmi dari desa yang menyatakan bahwa warga benar memiliki usaha tertentu.
      SKU biasanya dipakai untuk keperluan administrasi seperti pinjaman bank, pengajuan modal usaha, atau persyaratan lain.
    </p>

    <!-- Prosedur -->
    <h5 class="fw-bold mt-4">Prosedur Pembuatan / Perubahan KK:</h5>
    <ol>
      <li>Warga meminta surat pengantar kepada RT/RW.</li>
      <li>RT/RW memberikan surat pengantar kepada warga.</li>
      <li>Warga datang ke kantor desa dengan membawa KTP, KK, dan surat pengantar.</li>
      <li>Petugas desa memeriksa kelengkapan berkas. <br>
          Jika tidak lengkap, berkas dikembalikan ke warga untuk dilengkapi. <br>
          Jika lengkap, proses dilanjutkan.
      </li>
      <li>Petugas desa membuat draft surat sesuai permohonan (surat pengantar, domisili, SKU, atau SKTM).</li>
      <li>Draft surat diverifikasi oleh Sekretaris Desa (Sekdes).</li>
      <li>Kepala Desa menandatangani surat.</li>
      <li>Surat diberi nomor dan cap stempel resmi.</li>
      <li>Surat diserahkan kepada warga pemohon.</li>
      <li>Proses pembuatan surat selesai.</li>
    </ol>

    <!-- Syarat -->
    <h5 class="fw-bold mt-4">Syarat Pengajuan:</h5>
    <ul>
      <li>Fotokopi KTP</li>
      <li>Fotokopi KK</li>
      <li>Surat Pengantar RT/RW</li>
    </ul>

  </div>
  
  <!-- Footer -->
  <?php include "page/footer.php"; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
