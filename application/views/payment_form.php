<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            background: linear-gradient(to bottom, rgb(83, 153, 239), rgb(219, 244, 255));
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            padding-top: 30px;
        }

        .container {
            display: flex;
            justify-content: center;
            width: 100%;
            max-width: 800px;
            gap: 20px;
        }

        .left {
            width: 100%;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .left h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
            font-size: 14px;
        }

        input, select, button {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }

        button {
            background-color: #007BFF;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
            padding: 10px;
        }

        button:hover {
            background-color: #0056b3;
        }

        input[readonly], select[disabled] {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Left Side (Payment Confirmation) -->
    <div class="left">
        <h2>Payment Confirmation</h2>
        <form action="<?php echo site_url('payment/confirm_payment'); ?>" method="POST">
            <div class="form-group">
                <label for="user_id">User ID:</label>
                <input type="text" name="user_id" id="user_id" value="<?php echo $this->session->userdata('user_id'); ?>" readonly>
            </div>

            <div class="form-group">
                <label for="course_id">Course ID:</label>
                <input type="text" name="course_id" id="course_id" value="<?php echo $enrollment['course_id']; ?>" readonly>
            </div>

            <div class="form-group">
                <label for="amount">Amount:</label>
                <input type="text" name="amount" id="amount" value="<?php echo $enrollment['price']; ?>" readonly>
            </div>

            <div class="form-group">
                <label for="duration_month">Duration (Months):</label>
                <input type="text" name="duration_month" id="duration_month" value="<?php echo $enrollment['duration_month']; ?>" readonly>
            </div>

            <div class="form-group">
                <label for="payment_date">Payment Date:</label>
                <input type="text" name="payment_date" id="payment_date" value="<?php echo date('Y-m-d H:i:s'); ?>" readonly>
            </div>

            <!-- Status Dropdown -->
            <div class="form-group">
                <label for="status">Status:</label>
                <select name="status" id="status">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <button type="submit">Confirm Payment</button>
        </form>
    </div>
</div>

</body>
</html>