<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Profil</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #56ccf2, #2f80ed);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            flex-direction: column;
        }

        .profile-container {
            width: 100%;
            max-width: 900px;
            padding: 40px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            animation: fadeIn 1s ease-in-out forwards;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-container img {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            border: 5px solid #2f80ed;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            object-fit: cover;
            margin-bottom: 20px;
            cursor: pointer;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .profile-container img:hover {
            transform: scale(1.2);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
        }

        .profile-info h2 {
            font-size: 36px;
            color: #2f80ed;
            font-weight: bold;
            margin-bottom: 30px;
            letter-spacing: 1px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .field {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            border-radius: 10px;
            background-color: #f7f9fc;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            width: 100%;
        }

        .field-label {
            font-weight: 600;
            color: #333;
            font-size: 18px;
        }

        .field-value {
            font-weight: bold;
            color: #2f80ed;
            font-size: 18px;
            word-wrap: break-word;
            text-align: right;
        }

        .button {
            background-color: #2f80ed;
            color: white;
            padding: 14px 28px;
            border-radius: 30px;
            font-size: 18px;
            cursor: pointer;
            margin-top: 30px;
            transition: background-color 0.3s ease, transform 0.3s ease;
            border: none;
        }

        .button:hover {
            background-color: #216a8d;
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .profile-container {
                padding: 20px;
                width: 90%;
            }

            .field {
                flex-direction: column;
                text-align: left;
                padding: 10px 15px;
            }

            .field-label, .field-value {
                width: 100%;
                margin: 5px 0;
            }

            .field-value {
                text-align: left;
            }
        }
    </style>
</head>
<body>

<?php
// Koneksi ke database
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'kursus_asing'; // Ganti dengan nama database Anda
$conn = new mysqli($host, $user, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    echo "<p>Silakan login terlebih dahulu.</p>";
    exit;
}

// Ambil data pengguna berdasarkan ID dari sesi
$user_id = $_SESSION['user_id'];
$sql = $conn->prepare("SELECT username, email, id_role FROM users WHERE id = ?");
$sql->bind_param("i", $user_id);
$sql->execute();
$result = $sql->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    ?>
    <div class="profile-container">
    <!-- Tampilkan inisial nama pengguna di dalam gambar -->
    <div id="profile-picture" style="width: 160px; height: 160px; border-radius: 50%; background-color: #2f80ed; display: flex; align-items: center; justify-content: center; font-size: 40px; color: white; font-weight: bold;">
        <?php
        // Ambil inisial dari nama pengguna
        $username = $row['username'];
        $name_parts = explode(' ', $username); // Pisahkan nama berdasarkan spasi
        $initials = strtoupper($name_parts[0][0] . (isset($name_parts[1]) ? $name_parts[1][0] : '')); // Ambil huruf pertama nama depan dan belakang (jika ada)
        echo $initials;
        ?>
    </div>
    <div class="profile-info">
        <h2><?php echo htmlspecialchars($row['username']); ?></h2>
        <div class="field">
            <div class="field-label">Nama Lengkap</div>
            <div class="field-value"><?php echo htmlspecialchars($row['username']); ?></div>
        </div>
        <div class="field">
            <div class="field-label">Alamat Email</div>
            <div class="field-value"><?php echo htmlspecialchars($row['email']); ?></div>
        </div>
        <div class="field">
            <div class="field-label">ID Role</div>
            <div class="field-value">
                <?php 
                // Cek apakah id_role ada, jika tidak tampilkan 'Students'
                echo !empty($row['id_role']) ? htmlspecialchars($row['id_role']) : 'Students'; 
                ?>
            </div>
        </div>
    </div>
    <button class="button" onclick="window.location.href='<?php echo site_url('settings'); ?>';">Edit Profil</button>
    <button class="button" onclick="window.location.href='<?php echo site_url('home'); ?>';">Home</button>
</div>
    <?php
} else {
    echo "<p>Data pengguna tidak ditemukan.</p>";
}

// Tutup koneksi
$sql->close();
$conn->close();
?>

</body>
</html>
