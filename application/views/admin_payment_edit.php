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
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            margin: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 8px;
            color: #555;
        }

        input[type="text"], input[type="number"], input[type="date"], select {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }

        select {
            background-color: #f9f9f9;
        }

        button {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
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
        <h1>Edit Payment List</h1>
        <form action="<?= site_url('admin_payment/update/'.$admin_payment['id']); ?>" method="POST">

            <label for="user_id">User ID</label>
            <input type="text" id="user_id" name="user_id" value="<?= $admin_payment['user_id']; ?>" required placeholder="User ID">

            <label for="course_id">User ID</label>
            <input type="text" id="course_id" name="course_id" value="<?= $admin_payment['course_id']; ?>" required placeholder=" Course ID">

            <label for="amount">Jumlah (Amount)</label>
            <input type="number" id="amount" name="amount" value="<?= $admin_payment['amount']; ?>" required placeholder="Masukkan jumlah">

            <label for="payment_date">Tanggal Pembayaran</label>
            <input type="date" id="payment_date" name="payment_date" value="<?= $admin_payment['payment_date']; ?>" required>

            <label for="duration_month">Durasi (Bulan)</label>
            <input type="text" id="duration_month" name="duration_month" value="<?= $admin_payment['duration_month']; ?>" required placeholder="Masukkan durasi dalam bulan">

            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="active" <?= $admin_payment['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?= $admin_payment['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
            </select>

            <button type="submit">Update</button>
        </form>
    </div>

</body>
</html>
