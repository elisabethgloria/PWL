<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gr's Course - Belajar Bahasa Asing</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to bottom, #f0f4f8, #ffffff);
            color: #333;
        }
        header {
            background: linear-gradient(90deg, #6a0dad, #8145c9);
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        header h1 {
            margin: 0;
            font-size: 2.5em;
        }
        nav {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 10px;
        }
        nav a {
            text-decoration: none;
            color: white;
            font-size: 1em;
            padding: 10px 20px;
            border-radius: 20px;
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
            width: 180px;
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
            background: linear-gradient(to bottom, #8145c9, #f0f4f8);
            color: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .hero h1 {
            font-size: 3.5em;
            margin-bottom: 20px;
        }
        .hero p {
            font-size: 1.3em;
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
        .kelas-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 50px 20px;
            background-color: #f3f4f6;
        }
        .kelas-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            width: 280px;
        }
        .kelas-card h3 {
            margin-bottom: 10px;
            font-size: 1.4em;
        }
        .kelas-card p {
            margin-bottom: 20px;
            color: #555;
            font-size: 1em;
            line-height: 1.6;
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
        } table {
            width: 90%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 1em;
            text-align: left;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #673ab7;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }

        .carousel {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 30px 0;
            gap: 10px;
        }
        .carousel-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            background-color: #f5f5f5;
            border-radius: 15px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        .carousel-item img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
        }
        .carousel-item:hover {
            transform: scale(1.05);
        }
        .carousel-button {
            background: none;
            border: none;
            font-size: 1.5em;
            cursor: pointer;
            color: #673ab7;
            transition: color 0.3s;
        }
        .carousel-button:hover {
            color: #311b92;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="#">Masuk</a>
            <a href="#">Kursus</a>
            <a href="#">Seting</a>
            <div class="profile-dropdown">
                <a href="#">Profil</a>
                <div class="profile-dropdown-content">
                    <a href="#">My Profile</a>
                    <a href="#">Settings</a>
                    <a href="#">Help</a>
                    <a href="#">Logout</a>
                </div>
            </div>
        </nav>
    </header>
    <section class="hero">
        <h1>Selamat Datang di Multiverse</h1>
        <p>Platform belajar bahasa asing yang mudah, fleksibel, dan terjangkau.
            Mulai perjalananmu hari ini dan capai mimpi-mimpi baru!</p>
        <div class="cta">
            <a href="#">Mulai Belajar Sekarang</a>
        </div>
    </section>
    <section class="carousel">
        <button class="carousel-button">&#8249;</button>
        <div class="carousel-item">
            <img src="https://via.placeholder.com/30/007BFF?text=UK" alt="UK">
            <div>
                <h4>Bahasa Inggris</h4>
                <p>26M Pemelajar</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://via.placeholder.com/30/FF0000?text=ES" alt="Spanyol">
            <div>
                <h4>Bahasa Spanyol</h4>
                <p>2M Pemelajar</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://via.placeholder.com/30/0000FF?text=FR" alt="Prancis">
            <div>
                <h4>Bahasa Prancis</h4>
                <p>5M Pemelajar</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://via.placeholder.com/30/FF0000?text=JP" alt="Jepang">
            <div>
                <h4>Bahasa Jepang</h4>
                <p>4M Pemelajar</p>
            </div>
        </div>
        <button class="carousel-button">&#8250;</button>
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

    <section class="kelas-container">
        <div class="kelas-card">
            <h3>Kelas Reguler</h3>
            <p>Masa belajar 2 bulan, menggunakan Zoom dan GClassroom. Biaya: Rp80.000.</p>
            <button class="btn-daftar">Daftar</button>
        </div>
        <div class="kelas-card">
            <h3>Kelas Ekstensif</h3>
            <p>Masa belajar intensif selama 2 bulan dengan jadwal padat. Biaya: Rp350.000.</p>
            <button class="btn-daftar">Daftar</button>
        </div>
        <div class="kelas-card">
            <h3>Kelas Privat</h3>
            <p>Belajar bersama tutor pribadi sesuai jadwalmu. Biaya: Rp99.000/jam.</p>
            <button class="btn-daftar">Daftar</button>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 Gr's Course. All Rights Reserved.</p>
    </footer>
</body>
</html>
