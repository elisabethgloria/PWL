<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Kursus Bahasa Asing</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Roboto', Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f8faff;
        color: #333;
        line-height: 1.6;
    }

    header {
        background: linear-gradient(to bottom, rgb(83, 153, 239), rgb(219, 244, 255));
        color: white;
        text-align: center;
        padding: 100px 20px;
        position: relative;
    }

    header h1 {
        font-size: 3.5rem;
        font-weight: bold;
        margin-bottom: 10px;
        text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.2);
    }

    header p {
        font-size: 1.3rem;
        margin-bottom: 20px;
        color: #e0e0ff;
    }

    .cta-button {
        background-color: #ff6f61;
        color: white;
        padding: 15px 30px;
        font-size: 1.2rem;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .cta-button:hover {
        background-color: #e55e51;
        transform: translateY(-3px);
    }

    nav {
        display: flex;
        justify-content: center;
        background-color: white;
        padding: 15px 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    nav a {
        margin: 0 15px;
        color: #6a4ff8;
        text-decoration: none;
        font-size: 1rem;
        font-weight: bold;
        transition: color 0.3s ease;
    }

    nav a:hover {
        color: #9f7ffa;
    }

    .container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 30px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    h2 {
        color: #6a4ff8;
        margin-bottom: 20px;
        font-size: 2rem;
        border-bottom: 2px solid #6a4ff8;
        display: inline-block;
        padding-bottom: 5px;
    }

    .faq {
        margin-bottom: 20px;
    }

    .question {
        font-weight: bold;
        padding: 20px;
        cursor: pointer;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        background: #f0f5ff;
        color: #333;
        transition: all 0.3s ease;
        box-shadow: 0 3px 5px rgba(0, 0, 0, 0.1);
    }

    .question:hover {
        background: #e5ecff;
        transform: translateY(-3px);
        box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
    }

    .answer {
        display: none;
        padding: 15px 20px;
        background: #f9f9ff;
        border-left: 4px solid #6a4ff8;
        border-radius: 5px;
        margin-top: 10px;
        font-size: 1rem;
        color: #555;
    }

    .review {
        padding: 15px 20px;
        background-color: #f5f7ff;
        margin-bottom: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-left: 5px solid #9f7ffa;
    }

    .review p {
        margin: 0;
        font-size: 1.1rem;
    }

    .review strong {
        color: #6a4ff8;
    }

    .review-actions a {
        text-decoration: none;
        margin-right: 10px;
    }

    .edit-link, .delete-link {
        padding: 5px 12px;
        border-radius: 4px;
        color: white;
        font-size: 0.9rem;
        font-weight: bold;
        text-align: center;
        display: inline-block;
    }

    .edit-link {
        background-color: #ffd600;
    }

    .edit-link:hover {
        background-color: #ffc400;
    }

    .delete-link {
        background-color: #e53935;
    }

    .delete-link:hover {
        background-color: #d32f2f;
    }

    footer {
        background-color: #333;
        color: #fff;
        text-align: center;
        padding: 20px;
        font-size: 0.9rem;
        margin-top: 40px;
    }

    footer a {
        color: #6a4ff8;
        text-decoration: none;
    }

    footer a:hover {
        color: #9f7ffa;
    }
</style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.question').forEach(q => {
                q.addEventListener('click', () => {
                    const answer = q.nextElementSibling;
                    const isVisible = answer.style.display === 'block';
                    document.querySelectorAll('.answer').forEach(a => a.style.display = 'none');
                    answer.style.display = isVisible ? 'none' : 'block';
                });
            });
        });
    </script>
</head>
<body>
    <header>
        <h1>FAQ - Kursus Bahasa Asing</h1>
        <p>Temukan jawaban atas pertanyaan umum tentang kursus kami</p>
        <button class="cta-button" onclick="location.href='Auth/register';">Daftar Sekarang</button>
        <button class="cta-button" onclick="location.href='Home';">Home</button>
    </header>
    <nav>
        <a href="#faq-section">FAQ</a>
        <a href="#review-section">Ulasan</a>
    </nav>
    <div class="container" id="faq-section">
        <h2>Pertanyaan Umum</h2>
        <?php if (!empty($faqs['common_questions'])): ?>
            <?php foreach ($faqs['common_questions'] as $faq): ?>
                <div class="faq">
                    <div class="question"><?= $faq['question']; ?></div>
                    <div class="answer"><?= $faq['answer']; ?></div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Tidak ada pertanyaan yang tersedia.</p>
        <?php endif; ?>
    </div>

    <div class="container" id="review-section">
    <h2>Ulasan Peserta</h2>
    <button class="cta-button" onclick="location.href='<?= site_url('FAQ/add_review'); ?>';">Tambah Ulasan</button>
    <?php if (!empty($review)): ?>
        <?php foreach ($review as $r): ?>
            <div class="review">
                <p><strong>ID <?= $r['id']; ?>:</strong> <?= $r['comment']; ?></p>
                <div class="review-actions">
                    <a href="<?= site_url('FAQ/edit_review/' . $r['id']); ?>" class="edit-link">Edit</a>
                    <a href="<?= site_url('FAQ/delete_confirm/' . $r['id']); ?>" class="delete-link" onclick="return confirm('Yakin ingin menghapus ulasan ini?');">Hapus</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Belum ada ulasan dari peserta.</p>
    <?php endif; ?>
</div>

    <footer>
        &copy; 2024 Kursus Bahasa Asing. Semua Hak Dilindungi.
    </footer>
</body>
</html>
