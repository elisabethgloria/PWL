<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kursus</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to bottom, rgb(83, 153, 239), rgb(219, 244, 255));
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .form-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #005cb2;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"], input[type="number"], textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color:rgb(77, 152, 223);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color:rgb(55, 153, 252);
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Tambah Kursus</h2>
        <form action="<?= site_url('admin_cursus/simpan'); ?>" method="post">
            <div class="form-group">
                <label for="title">Judul:</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="description">Deskripsi:</label>
                <textarea id="description" name="description" required></textarea>
            </div>
            <div class="form-group">
                <label for="language">Bahasa:</label>
                <select id="language" name="language" required>
                    <option value="">Pilih Bahasa</option>
                    <option value="Germany">Jerman</option>
                    <option value="English">Inggris</option>
                    <option value="Spanish">Spanyol</option>
                    <option value="French">Prancis</option>
                </select>
            </div>
            <div class="form-group">
    <label for="teacher_id">ID Pengajar:</label>
    <select id="teacher_id" name="teacher_id" required>
    <option value="">Pilih Sesuai Bahasa</option>
        <option value="6">6 - French</option>
        <option value="7">7 - Spanish</option>
        <option value="9">9 - Inggris</option>
        <option value="8">8 - Jerman</option>
    </select>
</div>

            <div class="form-group">
                <label for="level">Tingkat:</label>
                <select id="level" name="level" required>
                    <option value="">Pilih Tingkat</option>
                    <option value="Beginner">Pemula</option>
                    <option value="Intermediate">Menengah</option>
                    <option value="Advanced">Lanjutan</option>
                </select>
            </div>
            <button type="submit">Simpan</button>
        </form>
        <div class="footer">
            &copy; 2024 Daftar Kursus. All Rights Reserved.
        </div>
    </div>
</body>
</html>
