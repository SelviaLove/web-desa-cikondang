<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Layanan - Kartu Keluarga</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <!-- Navbar -->
  <?php $page = "layanan"; ?>
  <?php include "page/navbar.php"; ?>

  <div class="container-fluid px-3 py-3">
    <!-- Judul -->
    <h2 class="fw-bold text-center mt-3 mb-3">Layanan Kartu Keluarga (KK)</h2>

    <!-- Gambar utama -->
    <img src="images/kk.jpeg" class="img-fluid rounded mb-4 d-block mx-auto w-80" alt="Layanan KK">

    <!-- Deskripsi -->
    <p>
        Kartu Keluarga (KK) adalah dokumen resmi yang memuat data tentang susunan, hubungan, dan jumlah anggota keluarga.
      Layanan ini mencakup pembuatan KK baru, pembaruan data, serta pencetakan ulang apabila KK hilang atau rusak.
    </p>

    <!-- Prosedur -->
    <h5 class="fw-bold mt-4">Prosedur Pembuatan / Perubahan KK:</h5>
    <ol>
      <li>Meminta Surat Pengantar ke RT/RW <br>
        Proses pembuatan KTP dimulai dengan warga yang terlebih dahulu meminta surat pengantar dari RT/RW setempat sebagai syarat awal pengajuan.</li>
      <li>RT/RW Memberikan Pengantar <br>
        Setelah dilakukan pengecekan, RT/RW akan memberikan surat pengantar resmi kepada warga yang bersangkutan.
      </li>
      <li>Warga Datang ke Kantor Desa <br>
        Dengan membawa KTP lama (jika ada), Kartu Keluarga (KK), serta surat pengantar dari RT/RW, warga kemudian datang ke kantor desa.
      </li>
      <li>Pemeriksaan Berkas oleh Petugas Desa <br>
        Petugas desa akan memeriksa kelengkapan berkas. Jika ada berkas yang kurang, warga diminta untuk melengkapinya terlebih dahulu. Jika semua berkas sudah lengkap, proses dapat dilanjutkan.
      </li>
      <li>Pembuatan Surat Pengantar Desa <br>
        Petugas desa membuatkan surat pengantar resmi untuk diajukan ke Dinas Kependudukan dan Catatan Sipil (Disdukcapil).
      </li>
      <li>Warga Mengajukan ke Disdukcapil <br>
        Selanjutnya, warga membawa seluruh berkas yang telah dilengkapi beserta surat pengantar dari desa menuju kantor Disdukcapil.
      </li>
      <li>Warga Mengajukan ke Disdukcapil <br>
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
    <h5 class="fw-bold mt-4">Syarat Pembuatan / Perubahan KK:</h5>
    <ul>
      <li>Surat Pengantar dari RT/RW</li>
      <li>Fotokopi Buku Nikah / Akta Perkawinan (bagi yang sudah menikah)</li>
      <li>Fotokopi Akta Kelahiran anggota keluarga</li>
      <li>Surat Pindah (jika pindahan dari daerah lain)</li>
      <li>KK Lama (untuk perubahan data atau penambahan anggota keluarga)</li>
    </ul>
</div>

  <!-- Footer -->
<?php include "page/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
