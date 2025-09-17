<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$username = $_SESSION['username'] ?? 'Guest';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        /* General Styling */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(180deg, #e3f2fd, #bbdefb);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 25%;
            background-color: rgb(132, 189, 255);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .profile-circle {
            width: 100px;
            height: 100px;
            background-color: #1e88e5;
            color: white;
            font-size: 28px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-bottom: 20px;
            text-transform: uppercase;
            border: 3px solid #bbdefb;
        }

        .sidebar h2 {
            margin-bottom: 30px;
            font-size: 22px;
        }

        .sidebar a {
            text-decoration: none;
            color: white;
            margin: 10px 0;
            font-size: 16px;
            padding: 10px 15px;
            border-radius: 8px;
            text-align: center;
            transition: background-color 0.3s;
            width: 100%;
        }

        .sidebar a:hover {
            background-color: #1e88e5;
        }

        .setting-dropdown {
            width: 100%;
            position: relative;
        }

        .setting-dropdown a {
            position: relative;
        }

        .profile-dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #1e88e5;
            width: 100%;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 10;
        }

        .profile-dropdown-content a {
            color: white;
            padding: 10px 15px;
            display: block;
            font-size: 14px;
            text-align: left;
        }

        .profile-dropdown-content a:hover {
            background-color: #1565c0;
        }

        .setting-dropdown:hover .profile-dropdown-content {
            display: block;
        }

        /* Content Styling */
        .content {
            flex-grow: 1;
            padding: 20px 40px;
        }

        .courses {
            background-color: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .section-title {
            font-size: 28px;
            text-align: center;
            color: #1565c0;
            margin-bottom: 25px;
            font-weight: bold;
        }

        .course-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .course-card {
            background-color: #f5f5f5;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .course-card h4 {
            margin-bottom: 10px;
            color: #1565c0;
            font-size: 18px;
        }

        .course-card p {
            font-size: 14px;
            margin: 5px 0;
        }

        .progress-bar {
            width: 100%;
            height: 12px;
            background: #e0e0e0;
            border-radius: 6px;
            overflow: hidden;
            margin-top: 15px;
        }

        .progress-bar div {
            height: 100%;
            background: #1e88e5;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            margin-top: 15px;
        }

        .action-buttons a {
            text-decoration: none;
            font-size: 14px;
            padding: 8px 12px;
            margin: 0 5px;
            border-radius: 5px;
            color: white;
            background-color: #1e88e5;
            transition: background-color 0.3s;
        }

        .action-buttons a:hover {
            background-color: #1565c0;
        }

        .action-buttons .delete {
            background-color: #e53935;
        }

        .action-buttons .delete:hover {
            background-color: #c62828;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="profile-circle">
        <?= substr($username, 0, 1) ?>
    </div>
    <h2><?= htmlspecialchars($username) ?></h2>
    <a href="Home">Dashboard</a>
    <a href="Admin_cursus">Courses</a>
    <a href="Jadwal">Sessions</a>
    </div>
</div>

<div class="content">
    <div class="courses">
        <h2 class="section-title">Kursus Bahasa Inggris</h2>
        <a href="<?= site_url('lessons/tambah'); ?>" style="text-decoration:none; display:inline-block; background-color:#1e88e5; color:white; padding:10px 20px; border-radius:5px;">Tambah Jadwal</a>
        <div class="course-list">
            <?php if (!empty($lessons)): ?>
                <?php foreach ($lessons as $lesson): ?>
                    <div class="course-card">
                    <h4><?= htmlspecialchars($lesson['course_id']); ?></h4>
                        <h4><?= htmlspecialchars($lesson['title']); ?></h4>
                        <p><?= htmlspecialchars($lesson['content']); ?></p>
                        <p><?= htmlspecialchars($lesson['resource_url']); ?></p>
                        <div class="progress-bar">
                            <div style="width: <?= rand(20, 100); ?>%;"></div>
                        </div>
                        <div class="action-buttons">
                            <a href="<?= site_url('lessons/edit/' . $lesson['id']); ?>">Edit</a>
                            <a href="<?= site_url('lessons/hapus/' . $lesson['id']); ?>" class="delete" onclick="return confirm('Apakah Anda yakin ingin menghapus kursus ini?');">Hapus</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Tidak ada kursus tersedia.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
