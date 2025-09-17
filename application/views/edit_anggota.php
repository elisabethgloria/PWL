<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Anggota</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 20px;
      background-color: #eef1f7;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    .form-container {
      max-width: 600px;
      margin: 30px auto;
      padding: 30px;
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    .form-container label {
      font-weight: 500;
      display: block;
      margin: 15px 0 5px;
      color: #555;
    }
    .form-container input[type="text"],
    .form-container input[type="email"],
    .form-container input[type="password"] {
      width: 100%;
      padding: 12px;
      margin: 8px 0;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 14px;
    }
    .form-container .role-options {
      display: flex;
      justify-content: space-between;
      margin: 10px 0 20px;
    }
    .form-container .role-options label {
      display: flex;
      align-items: center;
      flex: 1;
      justify-content: start;
      margin-right: 10px;
      cursor: pointer;
    }
    .form-container .role-options input[type="radio"] {
      margin-right: 8px;
      width: auto;
    }
    .form-container button {
      width: 100%;
      padding: 15px;
      background-color:rgb(58, 141, 230);
      color: white;
      font-size: 16px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 20px;
    }
    .form-container button:hover {
      background-color: #0056b3;
    }
    .form-container a {
      display: block;
      text-align: center;
      margin-top: 20px;
      color: #007BFF;
      text-decoration: none;
    }
    .form-container a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <h2>Edit Anggota</h2>
  <div class="form-container">
    <form method="post" action="<?= site_url('anggota/edit_aksi/'.$user['id']); ?>">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']); ?>" required>
      
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required>
      
      <label for="password">Password (kosongkan jika tidak diubah)</label>
      <input type="password" id="password" name="password" placeholder="Masukkan password baru jika diubah">
      
      <label>Role</label>
      <div class="role-options">
        <label for="teacher">
          <input type="radio" id="teacher" name="role" value="teacher" <?= $user['id_role'] == 'teacher' ? 'checked' : ''; ?> required>
          Teacher
        </label>
        <label for="student">
          <input type="radio" id="student" name="role" value="student" <?= $user['id_role'] == 'student' ? 'checked' : ''; ?> required>
          Student
        </label>
      </div>
      
      <button type="submit">Update</button>
    </form>
    <a href="<?= site_url('anggota'); ?>">&larr; Kembali ke Daftar Anggota</a>
  </div>
</body>
</html>
