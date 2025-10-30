<?php
session_start();
require 'config.php';

// If already logged in, go to dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: admin_dashboard.php');
    exit;
}

$err = '';
$shake = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $err = 'Please enter username and password.';
        $shake = 'shake';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password_hash, name FROM admins WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_name'] = $admin['name'] ?? $admin['username'];

            if (empty($_SESSION['csrf_token'])) {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            }

            header('Location: admin_dashboard.php');
            exit;
        } else {
            $err = 'Invalid username or password.';
            $shake = 'shake';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ffb6c1, #ff69b4, #ff1493);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }

        /* Floating Hearts */
        .heart {
            position: absolute;
            color: rgba(255, 255, 255, 0.5);
            font-size: 20px;
            animation: floatUp 6s linear infinite;
        }

        @keyframes floatUp {
            0% {
                transform: translateY(100vh) scale(1);
                opacity: 1;
            }

            100% {
                transform: translateY(-10vh) scale(1.5);
                opacity: 0;
            }
        }

        .card {
            max-width: 420px;
            background: rgba(255, 255, 255, 0.2);
            padding: 25px;
            border-radius: 16px;
            backdrop-filter: blur(12px);
            box-shadow: 0 0 20px rgba(255, 105, 180, 0.5);
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        h2 {
            color: white;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.8);
            outline: none;
            transition: box-shadow 0.2s;
        }

        input:focus {
            box-shadow: 0 0 8px #ff69b4;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #ff1493;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.2s;
        }

        button:hover {
            background: #ff69b4;
            box-shadow: 0 0 10px #fff;
        }

        .shake {
            animation: shakeAnim 0.4s;
        }

        @keyframes shakeAnim {

            0%,
            100% {
                transform: translateX(0);
            }

            20%,
            60% {
                transform: translateX(-8px);
            }

            40%,
            80% {
                transform: translateX(8px);
            }
        }

        .err {
            color: yellow;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .home-btn {
            position: absolute;
            top: 15px;
            left: 15px;
            background: white;
            padding: 8px 14px;
            border-radius: 8px;
            color: #ff1493;
            font-weight: bold;
            text-decoration: none;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
            transition: 0.2s;
        }

        .home-btn:hover {
            background: #ff1493;
            color: white;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: none;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            box-sizing: border-box;
            /* Prevents width expansion due to padding/border */
        }

        input::placeholder {
            color: #999;
            font-weight: 400;
        }
    </style>
</head>

<body>

    <!-- Floating Hearts Generator -->
    <script>
        function createHeart() {
            const heart = document.createElement("div");
            heart.classList.add("heart");
            heart.innerHTML = "❤";
            heart.style.left = Math.random() * 100 + "vw";
            heart.style.animationDuration = (3 + Math.random() * 3) + "s";
            document.body.appendChild(heart);
            setTimeout(() => heart.remove(), 6000);
        }
        setInterval(createHeart, 500);
    </script>

    <a href="home.html" class="home-btn"><i class="fa-solid fa-house-heart"></i> Home</a>

    <div class="card <?= $shake ?>">
        <h2>Admin Login</h2>
        <?php if ($err): ?>
            <div class="err"><?= htmlspecialchars($err) ?></div>
        <?php endif; ?>
        <form method="post" action="admin_login.php">
            <input type="text" name="username" placeholder="Username" required autocomplete="username">
            <input type="password" name="password" placeholder="Password" required autocomplete="current-password">
            <button type="submit">Log in</button>
        </form>
    </div>
</body>

</html>