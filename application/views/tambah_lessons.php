<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Lesson</title>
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
        input[type="text"], textarea, select {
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
            background-color: rgb(77, 152, 223);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: rgb(55, 153, 252);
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
        <h2>Tambah Lesson</h2>
        <form action="<?= site_url('lessons/simpan'); ?>" method="post">

        <div class="form-group">
        <select name="course_id" required>
        <option value="">Pilih Kursus</option>
        <option value="1">France</option>
        <option value="2">Inggris</option>
        <option value="3">German</option>
        <option value="4">Spanyol</option>
        </select>
        </div>
            <div class="form-group">
                <label for="title">Judul:</label>
                <input type="text" id="title" name="title" placeholder="Judul Lesson" required>
            </div>
            <div class="form-group">
                <label for="content">Konten:</label>
                <textarea id="content" name="content" placeholder="Konten Lesson" required></textarea>
            </div>
            <div class="form-group">
                <label for="resource_url">URL Sumber Daya:</label>
                <textarea id="resource_url" name="resource_url" placeholder="URL Sumber Daya" required></textarea>
            </div>
            <button type="submit">Simpan</button>
        </form>
        <div class="footer">
            &copy; 2024 Daftar Lesson. All Rights Reserved.
        </div>
    </div>
</body>
</html>
