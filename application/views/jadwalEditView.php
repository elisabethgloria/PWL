<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal</title>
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
        form {
            width: 50%;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #0277bd;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #b3e5fc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #4fc3f7; /* Biru terang */
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #0277bd; /* Biru lebih gelap */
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
    <h1>Edit Jadwal Kursus</h1>
    <div class="button-container">
        <a href="<?= site_url('Jadwal'); ?>" class="back-button">Kembali ke Session</a>
    </div>
    <form action="<?= site_url('jadwal/update/'.$jadwal['id']); ?>" method="POST">
        <label for="course_id">Course ID</label>
        <input type="text" id="course_id" name="course_id" value="<?= $jadwal['course_id']; ?>" required>

        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= $jadwal['username']; ?>" required>

        <label for="date_time">Tanggal dan Waktu</label>
        <input type="datetime-local" id="date_time" name="date_time" value="<?= $jadwal['date_time']; ?>" required>

        <label for="day">Hari</label>
        <input type="text" id="day" name="day" value="<?= $jadwal['day']; ?>" required>

        <label for="title">Judul Kursus</label>
        <input type="text" id="title" name="title" value="<?= $jadwal['title']; ?>" required>

        <label for="teacher_id">Teacher ID</label>
        <input type="text" id="teacher_id" name="teacher_id" value="<?= $jadwal['teacher_id']; ?>" required>

        <button type="submit">Update</button>
    </form>
</body>
</html>
