<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--<link rel="stylesheet" href="../frontend/style.css">-->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        /* Footer */
        .footer {
            background: #0d6e2e;
            /* hijau tua */
            color: #fff;
            padding: 50px 20px 0;
        }

        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: auto;
        }

        .footer-col h4 {
            font-weight: 600;
            margin-bottom: 15px;
            color: #b2dfdb;
        }

        .footer-col p,
        .footer-col a,
        .footer-col ul li {
            font-size: 14px;
            line-height: 1.8;
            color: #e0f2f1;
            text-decoration: none;
        }

        .footer-col a:hover {
            color: #80cbc4;
        }

        .footer-logo {
            width: 60px;
            margin-bottom: 10px;
        }

        .footer-bottom {
            background: #0c5a26ff;
            text-align: center;
            margin-top: auto;
            padding: 15px;
            font-size: 14px;
            color: #85d8a8ff;
        }
    </style>
</head>

<body>
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <!-- Kolom 1 -->
            <div class="footer-col">
                <img src="images/Seal_of_Tasikmalaya_Regency.svg.png" alt="Logo Desa" class="footer-logo">
                <h4>Pemerintah Desa Cikondang</h4>
                <p>
                    Jl. Raya Desa Cikondang No.12<br>
                    Desa Cikondang, Kecamatan Cineam, Kabupaten Tasikmalaya.
                </p>
            </div>

            <!-- Kolom 2 -->
            <div class="footer-col">
                <h4>Hubungi Kami</h4>
                <p>📞 0812-3456-7890</p>
                <p>✉️ desa.cikondang@gmail.com</p>
                <p>▶️ YouTube Desa Cikondang</p>
            </div>

            <!-- Kolom 3 -->
            <div class="footer-col">
                <h4>Nomor Telepon Penting</h4>
                <p>Kepala Desa: <a href="#">0812-1111-2222</a></p>
                <p>Sekretaris Desa: <a href="#">0813-3333-4444</a></p>
            </div>

        </div>

        <!-- Bawah Footer -->
        <div class="footer-bottom">
            <p>&copy; 2025 Desa Cikondang | Powered by KKN PMM Cikondang 2025</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>