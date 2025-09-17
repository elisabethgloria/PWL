<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kursus</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(180deg, #e3f2fd, #bbdefb);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .edit-form {
            background-color: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 400px;
        }

        .edit-form h2 {
            font-size: 24px;
            color: #1565c0;
            margin-bottom: 20px;
            text-align: center;
        }

        .edit-form label {
            display: block;
            font-size: 14px;
            color: #333;
            margin-bottom: 5px;
        }

        .edit-form input,
        .edit-form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .edit-form textarea {
            resize: vertical;
            min-height: 100px;
        }

        .edit-form button {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            color: white;
            background-color:rgb(75, 171, 255);
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .edit-form button:hover {
            background-color:rgb(23, 128, 247);
        }

        .edit-form a {
            display: block;
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
            color: #1565c0;
            text-decoration: none;
        }

        .edit-form a:hover {
            text-decoration: underline;
        }
        .form-group {
    margin-bottom: 15px;
}

.form-group select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
    background-color: #fff;
    color: #333;
    cursor: pointer;
    transition: border-color 0.3s ease, background-color 0.3s ease;
}

.form-group select:focus {
    border-color: #005cb2;
    background-color: #f5f5f5;
}

.form-group select option {
    padding: 12px;
    font-size: 14px;
    background-color: #fff;
    color: #333;
}
    </style>
</head>
<body>
    <div class="edit-form">
        <h2>Edit Kursus</h2>
        <form action="<?= site_url('lessons/update/' . $lesson['id']); ?>" method="POST">
        <div class="form-group">
        <select name="course_id" required>
        <option value="">Pilih Kursus</option>
        <option value="1">France</option>
        <option value="2">Inggris</option>
        <option value="3">German</option>
        <option value="4">Spanyol</option>
        </select>
        </div>
            <label for="title">Judul Kursus</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($lesson['title']); ?>" required>

            <label for="content">Deskripsi Kursus</label>
            <textarea id="content" name="content" required><?= htmlspecialchars($lesson['content']); ?></textarea>

            <label for="recource_url">URL</label>
            <input type="text" id="resource_url" name="resource_url" value="<?= htmlspecialchars($lesson['resource_url']); ?>">


            <button type="submit">Simpan Perubahan</button>
        </form>
        <a href="<?= site_url('lessons'); ?>">Kembali ke Dashboard</a>
    </div>
</body>
</html>
