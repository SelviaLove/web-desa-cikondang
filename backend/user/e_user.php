<?php
session_start();
// Pastikan pengguna sudah login sebagai admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../database.php'; // Ganti dengan path file koneksi database Anda

$admin_id = null;
$username = '';

// Ambil ID admin yang akan diedit dari URL
if (isset($_GET['id'])) {
    $admin_id = $_GET['id'];
    $sql = "SELECT username FROM admin WHERE id = $admin_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $username = $row['username'];
    } else {
        echo "<script>alert('ID admin tidak ditemukan.');</script>";
        header("Location: ..//user/r_user.");
        exit;
    }
}

// Proses pembaruan password jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_password'])) {
    $admin_id_to_update = $_POST['id'];
    $new_password = md5($_POST['password']); // Enkripsi password baru dengan MD5

    $sql = "UPDATE admin SET password = '$new_password' WHERE id = $admin_id_to_update";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Password admin berhasil diperbarui.');</script>";
        header("Location: ../user/r_user.php");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Password Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>

    .content {
      margin-left: 250px;
      padding: 20px;
      transition: all 0.3s;
    }
    .sidebar-hidden { margin-left: -250px; }
    .content-expanded { margin-left: 0; }
    .table td, .table th { vertical-align: middle; }
    </style>
</head>
<body>

<?php include '../templates/nav.php'; ?>

<div class="content" id="content">
    <div class="container mt-5">
        <h3 class="mb-4"><i class="fa-solid fa-edit"></i> Edit Password Admin</h3>

        <form action="e_user.php" method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($admin_id); ?>">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($username); ?>" disabled>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password Baru</label>
                <input type="password" class="form-control" name="password" required>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="../user/r_user.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                <button type="submit" name="update_password" class="btn btn-primary"><i class="fa-solid fa-save"></i> Perbarui Password</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const content = document.getElementById('content');
  toggleBtn.addEventListener('click', () => {
    content.classList.toggle('content-expanded');
  });
</script>
</body>
</html>