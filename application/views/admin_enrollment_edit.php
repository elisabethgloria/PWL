<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal Kursus</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, rgb(83, 153, 239), rgb(219, 244, 255));
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .form-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-size: 14px;
        }

        input[type="text"], input[type="number"], input[type="date"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }

        button {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .note {
            font-size: 12px;
            color: #777;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h1>Edit Enrollment</h1>
        <form action="<?= site_url('admin_enrollment/update/'.$admin_enrollment['id']); ?>" method="POST">

            <label for="user_id">User ID</label>
            <input type="text" id="user_id" name="user_id" value="<?= $admin_enrollment['user_id']; ?>" required placeholder="Masukkan User ID">

            <label for="course_id">Course ID</label>
            <input type="text" id="course_id" name="course_id" value="<?= $admin_enrollment['course_id']; ?>" required placeholder="Masukkan Course ID">

            <label for="price">Harga</label>
            <input type="number" id="price" name="price" value="<?= $admin_enrollment['price']; ?>" required placeholder="Masukkan harga">

            <label for="duration_month">Durasi (Bulan)</label>
            <input type="text" id="duration_month" name="duration_month" value="<?= $admin_enrollment['duration_month']; ?>" required placeholder="Masukkan durasi dalam bulan">

            <button type="submit">Update</button>
        </form>
    </div>

</body>
</html>
