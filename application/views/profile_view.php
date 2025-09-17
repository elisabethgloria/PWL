<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna</title>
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
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .profile-container img {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            border: 5px solid #2f80ed;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            object-fit: cover;
            margin-bottom: 20px;
        }

        .profile-info h2 {
            font-size: 38px;
            color: #2f80ed;
            font-weight: 700;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        .field {
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            padding: 12px 20px;
            border-radius: 10px;
            background-color: #f9f9f9;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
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
        }

        .button {
            background-color: #2f80ed;
            color: white;
            padding: 16px 32px;
            border-radius: 30px;
            font-size: 18px;
            cursor: pointer;
            margin-top: 30px;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .button:hover {
            background-color: #216a8d;
            transform: scale(1.05);
        }

        /* Style untuk form upload */
        .upload-form {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .upload-form input[type="file"] {
            margin-top: 10px;
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .upload-form button {
            margin-top: 15px;
            background-color: #2f80ed;
            color: white;
            padding: 12px 24px;
            border-radius: 30px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .upload-form button:hover {
            background-color: #216a8d;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="profile-container">
    <img src="images/profile.jpg">
    <div class="profile-info">
        <h2>Profil Pengguna</h2>

        <div class="field">
            <div class="field-label">Nama</div>
            <div class="field-value"><?php echo htmlspecialchars($user['username']); ?></div>
        </div>

        <div class="field">
            <div class="field-label">Email</div>
            <div class="field-value"><?php echo htmlspecialchars($user['email']); ?></div>
        </div>

        <div class="field">
            <div class="field-label">Password</div>
            <div class="field-value">
                <?php 
                    echo str_repeat('*', strlen($user['id_password'])); 
                ?>
            </div>
        </div>

        <div class="field">
            <div class="field-label">Role</div>
            <div class="field-value"><?php echo htmlspecialchars($user['id_role']); ?></div>
        </div>
    </div>

    <!-- Form untuk mengunggah foto profil -->
    <div class="upload-form">
        <form action="upload_profile_picture.php" method="POST" enctype="multipart/form-data">
            <label for="profile_picture" style="font-weight: 600; color: #333;">Pilih Foto Profil Baru:</label>
            <input type="file" name="profile_picture" id="profile_picture" accept="image/*">
            <button type="submit">Unggah Foto</button>
        </form>
    </div>

    <a href="<?php echo site_url('logout'); ?>" class="button">Logout</a>
</div>

</body>
</html>
