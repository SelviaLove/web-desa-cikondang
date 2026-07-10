<?php
include '../database.php'; // pastikan koneksi sudah benar

// Ambil data sejarah desa
$sql = "SELECT * FROM sejarah_desa ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sejarah Desa | Admin Website Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    .content {
      margin-left: 250px;
      padding: 20px;
      transition: all 0.3s;
    }

    .sidebar-hidden {
      margin-left: -250px;
    }

    .content-expanded {
      margin-left: 0;
    }
  </style>
</head>
<body>

<?php include '../templates/nav.php'; ?>
<div class="content" id="content">
  <div class="container-fluid px-2">
    <div class="col-12">
      <!-- Card utama -->
      <div class="card shadow border-0 rounded-3 my-5">
        <div class="card-body">
          <h2 class="mb-4">Sejarah Desa</h2>
          <a href="c_sejarah.php" class="btn btn-success mb-3">+ Tambah Sejarah Desa</a>

            <?php if ($result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                  <div class="card h-100 shadow-sm border-0 rounded-3">
                    <?php if (!empty($row['gambar'])): ?>
                      <img src="../uploads/<?php echo $row['gambar']; ?>" 
                           class="card-img-top" 
                           style="height:200px; object-fit:cover;">
                    <?php endif; ?>
                    <div class="card-body">
                      <h5 class="card-title"><?php echo $row['judul']; ?></h5>
                      <p class="card-text">
                        <?php echo substr($row['deskripsi'], 0, 100) . '...'; ?>
                      </p>
                      <a href="e_sejarah.php?id=<?php echo $row['id']; ?>" 
                         class="btn btn-primary btn-sm">Edit</a>
                      <a href="d_sejarah.php?id=<?php echo $row['id']; ?>" 
                         class="btn btn-danger btn-sm"
                         onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                         Hapus
                      </a>
                    </div>
                  </div>
                </div>
              <?php endwhile; ?>
            <?php else: ?>
              <p class="text-muted">Belum ada data sejarah desa.</p>
            <?php endif; ?>
          </div>
      </div>
      <!-- End card utama -->
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const content = document.getElementById('content');
    if (typeof toggleBtn !== 'undefined') {
      toggleBtn.addEventListener('click', () => {
        content.classList.toggle('content-expanded');
      });
    }
  </script>

    
</body>
</html>
