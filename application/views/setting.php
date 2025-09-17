<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Course App</title>
    <style>
        body {
            margin: 0;
            font-family: 'Open Sans', sans-serif;
            background-color: #e9ecef;
            color: #212529;
        }
        .navbar {
            background-color: #4A90E2;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .navbar .profile {
            display: flex;
            align-items: center;
        }
        .profile-circle {
            width: 50px;
            height: 50px;
            background-color: #1e88e5;
            color: white;
            font-size: 24px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-right: 10px;
            text-transform: uppercase;
            border: 3px solid #bbdefb;
        }
        .navbar ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }
        .navbar ul li {
            margin: 0 15px;
        }
        .navbar ul li a {
            text-decoration: none;
            color: #fff;
            font-size: 14px;
            padding: 5px 10px;
            border-radius: 5px;
            background-color: #007bff;
            transition: background-color 0.3s;
        }
        .navbar ul li a:hover {
            background-color: #0056b3;
        }
        .content {
            padding: 50px;
            background-color: #fff;
            border-radius: 10px;
            margin: 20px auto;
            width: 95%;
            max-width: 1200px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            color: #333;
        }
        .content h1 {
            font-size: 36px;
            color: #4A90E2;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-section {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
        }
        input, button {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #007bff;
            border-radius: 5px;
        }
        button {
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #0056b3;
        }
        .column {
            width: 100%;
            max-width: 48%;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .form-section {
                flex-direction: column;
                align-items: center;
            }
            .column {
                max-width: 100%;
            }
        }
        .flash-message {
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }
        .flash-success {
            background-color: #4caf50;
            color: #fff;
        }
        .flash-error {
            background-color: #f44336;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="profile">
            <div class="profile-circle">
                <?= substr($username, 0, 1) // Inisial nama pengguna ?>
            </div>
            <h2><?= htmlspecialchars($username) // Nama pengguna ?></h2>
        </div>
        <ul>
            <li><a href="profile">Profile</a></li>
            <li><a href="Courses">My Course</a></li>
            <li><a href="Sesi">Session</a></li>
            <li><a href="Lessons">Lessons</a></li>
            <li><a href="<?= base_url('logout') ?>">Log Out</a></li>
        </ul>
    </div>
    <div class="content">
        <h1>Settings</h1>

        <!-- Flash Message -->
        <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <?= $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
        <?= $this->session->flashdata('error'); ?>
    </div>
<?php endif; ?>

<h2>Update Profile</h2>

<form action="<?php echo site_url('settings/update'); ?>" method="POST">
    <div class="form-group">
        <label for="username">Username</label>
        <input type="text" class="form-control" id="username" name="username" value="<?= set_value('username', $user->username); ?>" required>
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= set_value('email', $user->email); ?>" required>
    </div>

    <div class="form-group">
    <label for="role">Role</label>
    <div class="form-control" style="background-color: #d1e7ff; padding: 10px; border-radius: 5px;">
        Student
    </div>

    <div class="form-group">
        <label for="new_password">New Password</label>
        <input type="password" class="form-control" id="new_password" name="new_password">
        <small class="form-text text-muted">Leave empty if you don't want to change the password.</small>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>
