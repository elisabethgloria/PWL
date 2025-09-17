<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to bottom, #7db9e8, #f4f4f9);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        h1 {
            color: #005cb2;
            margin-bottom: 25px;
            font-size: 28px;
            font-weight: 700;
        }

        .notification {
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            font-weight: bold;
            text-align: center;
            max-width: 90%;
            margin-left: auto;
            margin-right: auto;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
        }

        p {
            font-size: 16px;
            color: #333;
            margin-bottom: 15px;
        }

        a.button {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 14px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            text-align: center;
            transition: background-color 0.3s ease;
        }

        a.button:hover {
            background-color: #0056b3;
        }

        .footer {
            font-size: 12px;
            color: #888;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 25px;
                width: 90%;
            }

            h1 {
                font-size: 24px;
            }

            p {
                font-size: 14px;
            }

            a.button {
                font-size: 14px;
                padding: 12px 25px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Pendaftaran Berhasil</h1>

        <!-- Notifikasi sukses -->
        <div class="notification success">
            <?php echo $this->session->flashdata('message'); ?>
        </div>

        <!-- Pesan tambahan -->
        <p>Pendaftaran Anda telah berhasil disimpan!</p>
        <p>Selanjutnya, Anda dapat melanjutkan ke pembayaran.</p>

        <!-- Tombol untuk melanjutkan ke halaman pembayaran -->
        <a href="<?php echo site_url('payment'); ?>" class="button">Lanjutkan ke Pembayaran</a>

        <div class="footer">
            &copy; 2024 Pendaftaran. Semua Hak Dilindungi.
        </div>
    </div>
</body>
</html>