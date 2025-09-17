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
            margin: 0 5px;
        }

        a:hover {
            background-color: #0297d0; /* Biru lebih gelap */
        }

        .container {
            padding: 20px;
        }

        .button-container {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Daftar Enrollments</h1>
        <table>
            <tr>
                <th>User ID</th>
                <th>Course ID</th>
                <th>Price</th>
                <th>Duration (Months)</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($admin_enrollments as $admin_enrollment) : ?>
                <tr>
                    <td><?= $admin_enrollment['user_id']; ?></td>
                    <td><?= $admin_enrollment['course_id']; ?></td>
                    <td><?= $admin_enrollment['price']; ?></td>
                    <td><?= $admin_enrollment['duration_month']; ?></td>
                    <td>
                        <a href="<?= site_url('admin_enrollment/edit/'.$admin_enrollment['id']); ?>">Edit</a>
                        <a href="<?= site_url('admin_enrollment/hapus/'.$admin_enrollment['id']); ?>" onclick="return confirm('Are you sure?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <a href="<?= site_url('home_admin'); ?>" class="btn"><i class="fas fa-home"></i> Dashboard</a>
</body>
</html>
