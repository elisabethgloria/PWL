<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gr's Course - Belajar Bahasa Asing</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to bottom, #f0f4f8, #ffffff);
            color: #333;
            overflow-x: hidden;
        }
        header {
        background-color: rgb(83, 153, 239);
        color: white;
        padding: 20px;
        text-align: center;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

        header nav {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
        }
        nav a {
            text-decoration: none;
            color: white;
            font-size: 1em;
            padding: 10px 20px;
            border-radius: 30px;
            transition: background-color 0.3s, transform 0.3s;
        }
        nav a:hover {
            background-color: #f0a500;
            transform: scale(1.1);
        }
        
        .profile-dropdown {
            position: relative;
        }
        .profile-dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            margin-top: 10px;
            right: 0;
            z-index: 10;
            width: 200px;
        }
        .profile-dropdown-content a {
            text-decoration: none;
            color: #333;
            display: block;
            padding: 12px;
            border-bottom: 1px solid #ddd;
            transition: background-color 0.3s;
        }
        .profile-dropdown-content a:hover {
            background-color: #f0f0f0;
        }
        .profile-dropdown:hover .profile-dropdown-content {
            display: block;
        }
        .hero {
            text-align: center;
            padding: 60px 20px;
            background: linear-gradient(to bottom, rgb(83, 153, 239), rgb(219, 244, 255));
            color: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .hero h1 {
            font-size: 3em;
            margin-bottom: 20px;
        }
        .hero p {
            font-size: 1.2em;
            line-height: 1.8;
        }
        .hero .cta {
            margin-top: 30px;
        }
        .hero .cta a {
            background-color: #f0a500;
            color: black;
            text-decoration: none;
            padding: 15px 30px;
            font-size: 1.2em;
            border-radius: 30px;
            transition: background-color 0.3s, transform 0.3s;
        }
        .hero .cta a:hover {
            background-color: #d98804;
            transform: scale(1.1);
        }
        .features {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            padding: 60px 20px;
            gap: 20px;
        }
        .feature {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            width: 280px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .feature:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }
        .feature img {
            width: 80px;
            margin-bottom: 15px;
        }
        .feature h3 {
            margin-bottom: 10px;
            font-size: 1.5em;
            color: #8145c9;
        }
        
        .container {
            width: 80%;
            margin: auto;
            padding: 20px;
        }

        .course-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .course-card {
            flex: 0 0 48%; /* Two containers per row */
            margin-bottom: 20px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .course-card img {
            width: 70%;
            height: 200px;
            object-fit: cover;
        }

        .course-content {
            padding: 20px;
        }

        .course-content h3 {
            margin: 0;
            font-size: 20px;
            color: #333;
        }

        .course-content p {
            margin: 10px 0;
            font-size: 14px;
            color: #666;
        }

        .course-content .price {
            font-size: 18px;
            font-weight: bold;
            color: #27ae60;
        }

        .enroll-button {
            display: block;
            width: 100%;
            text-align: center;
            padding: 20px;
            background-color:rgb(177, 225, 255);
            color: black;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            border-radius: 0 0 8px 8px;
        }

        .enroll-button:hover {
            background-color:rgb(69, 147, 255);
        }

        .btn-daftar {
            background-color: #f4a261;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 1em;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .btn-daftar:hover {
            background-color: #e76f51;
        }
        .carousel {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 20px 0;
        }
        .carousel-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            width: 150px;
        }
        .carousel-item img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .carousel-item:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }
        footer {
            background: #6a0dad;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 20px;
            font-size: 1em;
        }
        footer p {
            margin: 0;
        }
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5em;
            }
            .features, .kelas-container {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav>
        <nav>
        <a href="Auth">Masuk</a>
        <a href="Courses">Kursus</a>
        <a href="Sesi">Session</a>
        <a href="Students_lessons">Lessons</a>
        <div class="profile-dropdown">
            <a href="">Profil</a>
            <div class="profile-dropdown-content">
                <a href="Profile">My Profile</a>
                <a href="settings">Settings</a>
                <a href="FAQ">FAQ & Review</a>
                <a href="Auth">Logout</a>
            </div>
        </div>
    </nav>
    </header>
    <section class="hero">
        <h1>Selamat Datang di Multiverse Kursus Bahasa Asing</h1>
        <p>Platform belajar bahasa asing yang mudah, fleksibel, dan terjangkau.
            Mulai perjalananmu hari ini dan capai mimpi-mimpi baru!</p>
        <div class="cta">
            <a href="Enrollments">Mulai Belajar Sekarang</a>
        </div>
    </section>
    <section class="carousel">
        <div class="carousel-item">
            <img src="https://png.pngtree.com/png-clipart/20220823/original/pngtree-germany-flag-on-simple-round-shape-isolated-background-png-image_8480589.png" alt="jerman">
            <h4>Bahasa Jerman</h4>
            <p>26M Pemelajar</p>
        </div>
        <div class="carousel-item">
            <img src="https://png.pngtree.com/png-vector/20220506/ourlarge/pngtree-round-country-flag-spain-png-image_4563529.png" alt="Spanyol">
            <h4>Bahasa Spanyol</h4>
            <p>2M Pemelajar</p>
        </div>
        <div class="carousel-item">
            <img src="https://png.pngtree.com/png-vector/20220525/ourlarge/pngtree-flag-of-france-vector-illustration-png-image_4724749.png" alt="Prancis">
            <h4>Bahasa Prancis</h4>
            <p>5M Pemelajar</p>
        </div>
        <div class="carousel-item">
            <img src="https://img2.pngdownload.id/20180326/yue/kisspng-flag-of-england-flag-of-the-united-kingdom-england-5ab8729918c457.9766884215220374011015.jpg" alt="English">
            <h4>Bahasa Inggris</h4>
            <p>4M Pemelajar</p>
        </div>
    </section>
    <section class="features">
        <div class="feature">
            <img src="https://via.placeholder.com/100/FFCCCB?text=Jam" alt="Fleksibel">
            <h3>Fleksibel</h3>
            <p>Jam belajar disesuaikan dengan kebutuhanmu. 100% online, 100% nyaman!</p>
        </div>
        <div class="feature">
            <img src="https://via.placeholder.com/100/F7DC6F?text=Harga" alt="Terjangkau">
            <h3>Terjangkau</h3>
            <p>Mulai belajar hanya dengan Rp80.000 untuk dua bulan penuh.</p>
        </div>
        <div class="feature">
            <img src="https://via.placeholder.com/100/85C1E9?text=Check" alt="Teruji">
            <h3>Teruji</h3>
            <p>Dipercaya oleh lebih dari 30.000 pelajar dengan kepuasan di atas 90%.</p>
        </div>
    </section>
    <div class="container">
        <h1>Available Courses</h1>

        <div class="course-row">
            <div class="course-card">
            <img src="http://localhost/FP_CI/images/france.jpg" alt="france Image">


                <div class="course-content">
                    <h3>Kursus Bahasa Prancis</h3>
                    <p>Kursus ini menawarkan pengajaran bahasa Prancis dari dasar hingga tingkat mahir. 
                        Anda akan mempelajari ekspresi umum, tata bahasa, dan pengucapan untuk berbicara 
                        seperti penutur asli. Melalui latihan interaktif, Anda akan memperdalam pemahaman tentang budaya Prancis</p>
                    <p class="price">$100</p>
                </div>
                <a href="Enrollments" class="enroll-button">Enroll Now</a>
            </div>

            <div class="course-card">
            <img src="http://localhost/FP_CI/images/english.jpg" alt="france Image">
                <div class="course-content">
                    <h3>Kursus Bahasa Inggris</h3>
                    <p>Kursus ini dirancang untuk meningkatkan kemampuan bahasa Inggris Anda,
                         mulai dari percakapan dasar hingga tingkat lanjutan. Anda akan mempelajari 
                         tata bahasa, kosakata, dan keterampilan berbicara yang dibutuhkan untuk sukses
                          dalam lingkungan internasional.</p>
                    <p class="price">$100</p>
                </div>
                <a href="Enrollments" class="enroll-button">Enroll Now</a>
            </div>
        </div>

        <div class="course-row">
            <div class="course-card">
            <img src="http://localhost/FP_CI/images/german.jpg" alt="france Image">
                <div class="course-content">
                    <h3>Kursus Bahasa Jerman</h3>
                    <p>Pelajari bahasa Jerman dari dasar hingga tingkat menengah, dengan fokus pada percakapan 
                        praktis, tata bahasa, dan pengucapan. Kursus ini ideal untuk mereka yang ingin belajar 
                        bahasa Jerman untuk keperluan karier atau perjalanan..</p>
                    <p class="price">$100</p>
                </div>
                <a href="Enrollments" class="enroll-button">Enroll Now</a>
            </div>

            <div class="course-card">
            <img src="http://localhost/FP_CI/images/spanish.jpg" alt="france Image">
                <div class="course-content">
                    <h3>Kursus Bahasa Spanyol</h3>
                    <p>Tingkatkan kemampuan bahasa Spanyol Anda melalui kursus ini yang mencakup 
                        percakapan sehari-hari, tata bahasa, dan budaya. Dirancang untuk membantu 
                        Anda berkomunikasi dengan percaya diri dalam situasi formal maupun informal.</p>
                    <p class="price">$100</p>
                </div>
                <a href="Enrollments" class="enroll-button">Enroll Now</a>
            </div>
        </div>

    </div>
    <footer>
        <p>&copy; 2025, Kazeem</p>
    </footer>
</body>
</html>
