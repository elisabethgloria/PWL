<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Review</title>
    <style>
        body { font-family: 'Roboto', Arial, sans-serif; background-color: #f4f7fc; margin: 0; padding: 20px; }
        .container { max-width: 500px; margin: 100px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); text-align: center; }
        h2 { color: #e53935; margin-bottom: 20px; }
        p { margin-bottom: 20px; color: #555; }
        .actions { display: flex; justify-content: center; gap: 15px; }
        .confirm-btn { background-color: #e53935; color: #fff; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 1rem; }
        .confirm-btn:hover { background-color: #d32f2f; }
        .cancel-link { background-color: #999; color: #fff; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-size: 1rem; display: inline-block; }
        .cancel-link:hover { background-color: #777; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hapus Review</h2>
        <p>Apakah Anda yakin ingin menghapus review ini?</p>
        <div class="actions">
            <a href="<?= site_url('FAQ/delete_confirm/' . $review_id); ?>" class="confirm-btn">Hapus</a>
            <a href="<?= site_url('FAQ'); ?>" class="cancel-link">Batal</a>
        </div>
    </div>
</body>
</html>
