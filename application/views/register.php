<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar ke Multiverse</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            text-align: center;
            background: linear-gradient(to bottom, rgb(83, 153, 239), rgb(219, 244, 255));
            color: white;
            overflow: hidden;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .bumi {
            margin: 20px auto;
            width: 300px;
            animation: float 3s infinite ease-in-out;
        }
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-15px);
            }
        }
        h1 {
            font-size: 2.5em;
            margin: 0.5em 0;
        }
        p {
            font-size: 1.2em;
            margin: 0.2em 0;
        }
        form {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 250px;
            padding: 10px;
            margin: 10px 0;
            border-radius: 25px;
            border: 1px solid #ccc;
            font-size: 1em;
        }
        .submit-btn {
            width: 250px;
            padding: 12px;
            background-color: #3a8ef2;
            color: white;
            font-size: 1.2em;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .submit-btn:hover {
            background-color: #2877b3;
        }
        .footer {
            margin-top: 20px;
            font-size: 1em;
        }
        .footer a {
            text-decoration: none;
            color: #fff;
            font-weight: bold;
        }
        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="stars"></div>
    <img class="bumi" src="http://localhost/FP_CI/images/bumi.png" alt="bumi">
    <h1>Daftar ke Multiverse</h1>

    <form action="<?= htmlspecialchars(site_url('auth/register_action')); ?>" method="post">
        <p>Sudah Punya Akun? <a href="<?= htmlspecialchars(site_url('auth')); ?>">Masuk Ke Sini</a></p>
        <input type="text" name="username" placeholder="Username" required aria-label="Masukkan Username">
        <input type="email" name="email" placeholder="Email" required aria-label="Masukkan Email">
        <input type="password" name="password" placeholder="Password" required aria-label="Masukkan Password">
        <button type="submit" class="submit-btn">Daftar</button>
    </form>

    <div class="footer">
        <p>Masalah saat mendaftar? <a href="<?= htmlspecialchars(site_url('auth/help')); ?>">Bantuan</a></p>
    </div>
</body>
</html>
