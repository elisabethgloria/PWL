<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesi Kursus Saya</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to bottom,rgb(205, 244, 255),rgb(144, 209, 255));
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            flex-direction: column;
        }

        /* Navbar Styling */
        nav {
            width: 98%;
            background-color:rgb(116, 181, 255);
            padding: 10px 20px; /* Reduced padding */
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 8px 16px; /* Reduced padding */
            font-size: 1em; /* Reduced font size */
            margin-right: 8px; /* Reduced margin */
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        nav a:hover {
            background-color: #0d47a1;
        }

        .profile-dropdown {
            position: relative;
        }

        .profile-dropdown-content {
            display: none;
            position: absolute;
            background-color: #1976d2;
            top: 100%;
            right: 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            border-radius: 5px;
        }

        .profile-dropdown-content a {
            color: white;
            padding: 8px 16px; /* Reduced padding */
            text-decoration: none;
            display: block;
            font-size: 0.9em; /* Slightly smaller font size */
            transition: background-color 0.3s;
        }

        .profile-dropdown-content a:hover {
            background-color: #0d47a1;
        }

        .profile-dropdown:hover .profile-dropdown-content {
            display: block;
        }

        .container {
            width: 90%;
            max-width: 800px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            padding: 20px;
            position: relative;
            animation: fadeIn 0.8s ease-in-out;
            margin-top: 80px; /* Adjusted for navbar */
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(10px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            text-align: center;
            margin: 20px 0;
            color: #1565c0;
            font-size: 2.5em;
            letter-spacing: 0.05em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            margin: 20px 0;
            background-color: #f1f8ff;
        }

        th, td {
            padding: 15px;
            text-align: left;
            font-size: 1em;
        }

        th {
            background: linear-gradient(90deg, #1976d2, #0d47a1);
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        td {
            color: #424242;
        }

        tr:nth-child(even) {
            background-color: #e3f2fd;
        }

        tr:hover {
            background-color: #bbdefb;
            transform: scale(1.01);
            transition: all 0.3s ease;
        }

        .no-data {
            text-align: center;
            font-size: 1.1em;
            color: #757575;
            padding: 20px;
        }

        .notification-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 2em;
            cursor: pointer;
            color: #1565c0;
            transition: transform 0.3s ease;
        }

        .notification-icon:hover {
            transform: scale(1.1);
        }

        .notification {
            position: fixed;
            right: 20px;
            bottom: 20px;
            background-color: #4caf50;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            display: none;
            font-size: 1.1em;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            animation: fadeInNotification 0.5s ease-in-out;
        }

        @keyframes fadeInNotification {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            table, th, td {
                font-size: 0.85em;
            }

            h1 {
                font-size: 2em;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav>
        <a href="Auth">Masuk</a>
        <a href="Courses">Kursus</a>
        <a href="Sesi">Session</a>
        <a href="Students_lessons">Lessons</a>
        <div class="profile-dropdown">
            <a href="">Profil</a>
            <div class="profile-dropdown-content">
                <a href="Profile">My Profile</a>
                <a href="settings">Settings</a>
                <a href="FAQ">FAQ & Review</a>
                <a href="Auth">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="notification-icon" onclick="showNotification()">🔔</div>
        <h1>Sesi Kursus Saya</h1>
        <table>
            <thead>
                <tr>
                    <th>Date & Time</th>
                    <th>Day</th>
                    <th>Title</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($sesi) > 0): ?>
                    <?php foreach ($sesi as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['date_time']); ?></td>
                            <td><?= htmlspecialchars($row['day']); ?></td>
                            <td><?= htmlspecialchars($row['title']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="no-data">Tidak ada sesi yang ditemukan untuk akun ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div id="notification" class="notification">
        Sesi telah dijadwalkan!
    </div>

    <script>
        // Function to show notification
        function showNotification() {
            var notification = document.getElementById('notification');
            notification.style.display = 'block';

            // Hide notification after 3 seconds
            setTimeout(function() {
                notification.style.display = 'none';
            }, 3000);
        }
    </script>
</body>
</html>
