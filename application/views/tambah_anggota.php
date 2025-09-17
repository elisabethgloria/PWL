<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Anggota</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 20px;
      background-color: #f4f4f9;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    .form-container {
      max-width: 600px;
      margin: 30px auto;
      padding: 20px;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    .form-container input[type="text"], .form-container input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ddd;
      border-radius: 4px;
    }
    .form-container button {
      width: 100%;
      padding: 10px;
      background-color: #007BFF;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .form-container button:hover {
      background-color: #0056b3;
    }
    .role-options {
      margin: 10px 0;
    }
  </style>
</head>
<body>
  <h2>Tambah Anggota</h2>
  <div class="form-container">
    <form method="post" action="<?= site_url('anggota/tambah_aksi'); ?>">
      <label for="username">Username:</label>
      <input type="text" id="username" name="username" required>
      
      <label for="email">Email:</label>
      <input type="text" id="email" name="email" required>
      
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>
      
      <div class="role-options">
        <label>Role:</label><br>
        <input type="radio" id="teacher" name="role" value="teacher" required>
        <label for="teacher">Teacher</label>
        <input type="radio" id="student" name="role" value="student">
        <label for="student">Student</label>
      </div>
      
      <button type="submit">Tambah</button>
    </form>
  </div>
</body>
</html>
