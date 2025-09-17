<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kursus</title>
    <style>
       body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to bottom, rgb(147, 191, 245), rgb(219, 244, 255));
            height: 100vh;
        }
        .container {
            width: 100%;
            margin: 0;
            background: linear-gradient(to bottom, rgb(148, 190, 241), rgb(219, 244, 255));
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            font-style: center;
            padding-top: 20px;
        }
        h1 {
            text-align: center;
            color: #fff;
            margin: 20px 0;
            font-size: 28px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 auto;
        }
        table thead {
            background-color:rgb(101, 173, 240);
            color: #fff;
        }
        table th, table td {
            padding: 12px;
            text-align: left;
        }
        table tbody tr:nth-child(odd) {
            background-color: #e3f2fd;
        }
        table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        table tbody tr:hover {
            background-color: #bbdefb;
        }
        table th {
            font-size: 14px;
            text-transform: uppercase;
            font-weight: 600;
        }
        table td {
            font-size: 14px;
            color: #333;
        }
        .footer {
            text-align: center;
            padding: 10px;
            background-color: #005cb2;
            color: #fff;
            font-size: 14px;
            position: absolute;
            bottom: 0;
            width: 100%;
        }
        .action-buttons {
            text-align: center;
        }
        .action-buttons a {
            padding: 5px 10px;
            margin: 0 5px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .edit-button {
            background-color: #ff9800;
        }
        .delete-button {
            background-color: #f44336;
        }
        .add-button {
            background-color: #4caf50;
            margin: 20px auto;
            display: block;
            width: 180px;
            text-align: center;
            padding: 10px 0;
            border-radius: 5px;
            color: white;
            font-size: 16px;
            text-decoration: none;
        }
        .add-button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Daftar Kursus</h1>
        <div style="text-align: center;">
        <a href="<?= site_url('Admin_cursus/tambah'); ?>" class="add-button">Tambah Course</a>
    <table>        
    <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Bahasa</th>
                    <th>Tingkat</th>
                    <th>ID Pengajar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $course): ?>
                <tr>
                    <td><?= $course['Course_id']; ?></td>
                    <td><?= $course['title']; ?></td>
                    <td><?= $course['description']; ?></td>
                    <td><?= $course['language']; ?></td>
                    <td><?= $course['level']; ?></td>
                    <td><?= $course['teacher_id']; ?></td>
                    <td class="action-buttons">
                    <a href="<?= site_url('Admin_cursus/edit/' . $course['Course_id']); ?>" class="edit-button">Edit</a>
                    <a href="<?= site_url('Admin_cursus/hapus/' . $course['Course_id']); ?>" onclick="return confirm('Hapus data ini?')" class="delete-button">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="footer">
        &copy; 2024 Daftar Kursus. All Rights Reserved.
    </div>
</body>
</html>