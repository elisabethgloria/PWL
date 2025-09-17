<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ulasan</title>
    <style>
        body { font-family: 'Roboto', Arial, sans-serif; background-color: #f4f7fc; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); }
        h2 { color: #6a4ff8; text-align: center; margin-bottom: 20px; }
        form { display: flex; flex-direction: column; }
        label { font-weight: bold; margin-bottom: 10px; color: #555; }
        textarea { padding: 10px; border: 1px solid #ddd; border-radius: 6px; min-height: 100px; margin-bottom: 20px; }
        button { background-color: #6a4ff8; color: #fff; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 1rem; }
        button:hover { background-color: #5c3fec; }
        .cancel-link { text-align: center; margin-top: 15px; display: block; color: #999; text-decoration: none; }
        .cancel-link:hover { color: #555; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Ulasan</h2>
        <?php if ($this->session->flashdata('error')): ?>
            <p style="color: red;"><?= $this->session->flashdata('error'); ?></p>
        <?php endif; ?>
        <form action="<?= site_url('FAQ/add_review'); ?>" method="post">
            <label for="comment">Ulasan Anda:</label>
            <textarea name="comment" id="comment" required></textarea>
            <button type="submit">Tambah Ulasan</button>
            <a href="<?= site_url('FAQ'); ?>" class="cancel-link">Batal</a>
        </form>
    </div>
</body>
</html>
