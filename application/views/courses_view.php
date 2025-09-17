<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kursus</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to bottom,rgb(44, 202, 255), rgb(255, 255, 255));
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            flex-direction: column;
        }

        .course-container {
            width: 100%;
            max-width: 900px;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            animation: fadeIn 1s ease-in-out forwards;
            margin-bottom: 20px;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(10px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            font-size: 30px;
            color: #2f80ed;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .course-list {
            width: 100%;
        }

        .course-card {
    background-color: #f7f7f7;
    padding: 10px 15px; /* Mengurangi padding */
    margin: 10px 0; /* Mengurangi margin */
    border-radius: 8px; /* Membuat sudut lebih kecil */
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1); /* Bayangan lebih halus */
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    font-size: 13px; /* Mengurangi ukuran font */
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: auto; /* Mengubah tinggi card agar lebih fleksibel */
    max-width: 95%; /* Membatasi lebar card untuk tampil lebih kompak */
}

.course-card h3 {
    font-size: 18px; /* Mengurangi ukuran font judul */
    color: #333;
    margin: 0;
    font-weight: bold;
    margin-bottom: 8px;
}

.course-card p {
    font-size: 13px; /* Mengurangi ukuran font deskripsi */
    color: #666;
    margin-bottom: 10px;
}

.details p {
    font-size: 12px; /* Ukuran font yang lebih kecil untuk detail */
    color: #555;
}

        .button {
            background-color: #2f80ed;
            color: white;
            padding: 10px 20px;
            border-radius: 30px;
            font-size: 14px;
            margin-top: 20px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
            border: none;
        }

        .button:hover {
            background-color: #216a8d;
            transform: scale(1.05);
        }

        /* Special Offers Section */
        .special-offers {
        display: grid;
        grid-template-columns: repeat(4, 1fr); /* 4 columns */
        gap: 20px;
        width: 100%;
        padding: 20px;
        margin-top: 40px;
    }

    .course-card-special {
        background-color: rgba(255, 255, 255, 0.21); /* Transparan sedikit */
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        font-size: 14px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }

    .course-card-special:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .course-card-special img {
        width: 100%;
        height: 180px; /* Sesuaikan gambar untuk tampilan yang lebih baik */
        object-fit: cover;
        border-bottom: 2px solid rgba(0, 0, 0, 0.1); /* Garis pembatas antara gambar dan konten */
    }

    .course-content-special {
        padding: 15px;
    }

    .course-content-special h3 {
        font-size: 18px;
        color: #333;
        margin: 0;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .course-content-special p {
        margin: 5px 0;
        font-size: 14px;
        color: #555;
    }

    .price {
        font-size: 16px;
        font-weight: bold;
        color: #27ae60;
        margin-top: 10px;
    }

    .enroll-button {
        background-color: #2f80ed;
        color: white;
        padding: 10px 20px;
        font-size: 14px;
        border-radius: 20px;
        text-align: center;
        margin-top: auto; /* Menempatkan tombol di bawah */
        transition: background-color 0.3s ease, transform 0.3s ease;
        border: none;
    }

    .enroll-button:hover {
        background-color: #216a8d;
        transform: scale(1.05);
    }

    /* Responsif untuk layar kecil */
    @media (max-width: 1200px) {
        .special-offers {
            grid-template-columns: repeat(2, 1fr); /* 2 kolom pada layar kecil */
        }
    }

    @media (max-width: 768px) {
        .special-offers {
            grid-template-columns: 1fr; /* 1 kolom pada perangkat mobile */
        }
    }
    </style>
</head>
<body>

    <div class="course-container">
        <h1>Daftar Kursus yang Anda Daftarkan</h1>

        <div class="course-list">
            <?php if (empty($courses)): ?>
                <p>Anda belum terdaftar di kursus manapun.</p>
            <?php else: ?>
                <?php foreach ($courses as $course): ?>
                    <div class="course-card">
                        <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                        <p><?php echo htmlspecialchars($course['description']); ?></p>
                        <div class="details">
                            <p><strong>Bahasa:</strong> <?php echo htmlspecialchars($course['language']); ?></p>
                            <p><strong>Tingkat:</strong> <?php echo htmlspecialchars($course['level']); ?></p>
                            <p><strong>Pengajar:</strong> <?php echo htmlspecialchars($course['teacher_id']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <button class="button" onclick="window.location.href='<?php echo site_url('home'); ?>';">Kembali ke Beranda</button>
    </div>

    <!-- Available Courses Section -->
    <div class="special-offers">
        <div class="course-card-special">
        <img src="http://localhost/FP_CI/images/france.jpg" alt="france Image">
            <div class="course-content-special">
                <h3>Kursus Bahasa Prancis</h3>
                <p>Kursus ini menawarkan pengajaran bahasa Prancis dari dasar hingga tingkat mahir. Anda akan mempelajari ekspresi umum, tata bahasa, dan pengucapan untuk berbicara seperti penutur asli.</p>
                <p class="price">$100</p>
            </div>
            <a href="#" class="enroll-button">Enroll Now</a>
        </div>

        <div class="course-card-special">
        <img src="http://localhost/FP_CI/images/english.jpg" alt="english Image">
            <div class="course-content-special">
                <h3>Kursus Bahasa Inggris</h3>
                <p>Kursus ini dirancang untuk meningkatkan kemampuan bahasa Inggris Anda, mulai dari percakapan dasar hingga tingkat lanjutan.</p>
                <p class="price">$100</p>
            </div>
            <a href="#" class="enroll-button">Enroll Now</a>
        </div>

        <div class="course-card-special">
        <img src="http://localhost/FP_CI/images/german.jpg" alt="german Image">
            <div class="course-content-special">
                <h3>Kursus Bahasa Jerman</h3>
                <p>Pelajari bahasa Jerman dari dasar hingga tingkat menengah, dengan fokus pada percakapan praktis dan tata bahasa.</p>
                <p class="price">$100</p>
            </div>
            <a href="#" class="enroll-button">Enroll Now</a>
        </div>

        <div class="course-card-special">
        <img src="http://localhost/FP_CI/images/spanish.jpg" alt="spanyol Image">
            <div class="course-content-special">
                <h3>Kursus Bahasa Spanyol</h3>
                <p>Tingkatkan kemampuan bahasa Spanyol Anda melalui kursus ini yang mencakup percakapan sehari-hari dan tata bahasa.</p>
                <p class="price">$100</p>
            </div>
            <a href="#" class="enroll-button">Enroll Now</a>
        </div>
    </div>

</body>
</html>
