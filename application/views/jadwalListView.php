<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$username = $_SESSION['username'] ?? 'Guest';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kursus Bahasa Asing</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e0f7fa; /* Biru muda */
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            margin-top: 30px;
            color: #0277bd; /* Biru tua */
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            border-radius: 8px;
        }
        th, td {
            padding: 15px;
            text-align: center;
            border: 1px solid #b3e5fc; /* Biru muda */
        }
        th {
            background-color: #4fc3f7; /* Biru terang */
            color: white;
        }
        tr:nth-child(even) {
            background-color: #e1f5fe; /* Biru muda terang */
        }
        tr:hover {
            background-color: #b3e5fc; /* Biru lembut */
        }
        a {
            text-decoration: none;
            color: #fff;
            background-color: #4fc3f7; /* Biru terang */
            padding: 6px 12px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        a:hover {
            background-color: #0297d0; /* Biru lebih gelap */
        }
        .container {
            padding: 20px;
        }
        .button-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .back-button {
            text-decoration: none;
            color: #fff;
            background-color: #4fc3f7; /* Biru terang */
            padding: 10px 20px;
            border-radius: 4px;
            transition: background-color 0.3s;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Jadwal Kursus</h1>
        <div class="button-container">
        <a href="<?= site_url('home'); ?>" class="back-button">Kembali ke Home</a>
    </div>
        <a href="<?= site_url('jadwal/tambah'); ?>">Tambah Jadwal</a>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Course ID</th>
                <th>Jam</th>
                <th>Hari</th>
                <th>Title</th>
                <th>Teacher ID</th>
                <th>Kelola</th>
            </tr>
            <?php foreach ($jadwals as $jadwal) : ?>
                <tr>
                    <td><?= $jadwal['id']; ?></td>
                    <td><?= $jadwal['username']; ?></td>
                    <td><?= $jadwal['course_id']; ?></td>
                    <td><?= $jadwal['date_time']; ?></td>
                    <td><?= $jadwal['day']; ?></td>
                    <td><?= $jadwal['title']; ?></td>
                    <td><?= $jadwal['teacher_id']; ?></td>
                    <td>
                        <a href="<?= site_url('lessons'); ?>">Detail</a>
                        <a href="<?= site_url('jadwal/edit/'.$jadwal['id']); ?>">Edit</a>
                        <a href="<?= site_url('jadwal/hapus/'.$jadwal['id']); ?>" onclick="return confirm('Are you sure?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <a href="<?= site_url('home_admin'); ?>" class="btn"><i class="fas fa-home"></i> Dashboard</a>
    </div>
</body>
</html>