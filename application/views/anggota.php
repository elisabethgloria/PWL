<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Anggota</title>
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
    table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
      background-color: #fff;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    table th, table td {
      padding: 12px;
      text-align: center;
      border: 1px solid #ddd;
    }
    table th {
      background-color: #007BFF;
      color: white;
    }
    table tr:nth-child(even) {
      background-color: #f9f9f9;
    }
    a {
      text-decoration: none;
      color: #007BFF;
    }
    a:hover {
      text-decoration: underline;
    }
    .btn {
      display: inline-block;
      padding: 8px 16px;
      margin: 10px 0;
      background-color: #007BFF;
      color: white;
      border-radius: 4px;
      text-align: center;
    }
    .btn:hover {
      background-color: #0056b3;
    }
    .actions a {
      margin: 0 5px;
      padding: 6px 10px;
      border-radius: 4px;
      color: white;
    }
    .actions .edit {
      background-color: #28a745;
    }
    .actions .delete {
      background-color: #dc3545;
    }
    .actions .edit:hover {
      background-color: #218838;
    }
    .actions .delete:hover {
      background-color: #c82333;
    }
  </style>
</head>
<body>
  <h2>Data Anggota</h2>
  <div style="text-align: center;">
    <a href="<?= site_url('anggota/tambah'); ?>" class="btn"><i class="fas fa-plus"></i> Tambah Anggota</a>
  </div>
  <table>
    <tr>
      <th>ID</th>
      <th>Username</th>
      <th>Email</th>
      <th>Password</th>
      <th>Role</th>
      <th>Kelola</th>
    </tr>
    <?php foreach ($users as $user): ?>
    <tr>
      <td><?= $user['id']; ?></td>
      <td><?= $user['username']; ?></td>
      <td><?= $user['email']; ?></td>
      <td><?= $user['id_password']; ?></td>
      <td><?= $user['id_role']; ?></td>
      <td class="actions">
        <a href="<?= site_url('anggota/edit/'.$user['id']); ?>" class="edit"><i class="fas fa-edit"></i> Edit</a>
        <a href="<?= site_url('anggota/hapus/'.$user['id']); ?>" onclick="return confirm('Hapus anggota ini?')" class="delete"><i class="fas fa-trash-alt"></i> Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
  <div style="text-align: center; margin-top: 20px;">
    <a href="<?= site_url('auth/logout'); ?>" class="btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <a href="<?= site_url('Home_admin'); ?>" class="btn"><i class="fas fa-sign-out-alt"></i> Dashboard</a>
  </div>
</body>
</html>