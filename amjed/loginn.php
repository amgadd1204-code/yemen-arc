<?php
require 'ddb.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION["user"] = $user["username"];
        $_SESSION["role"] = $user["role"]; 

        if (isset($_POST["remember"])) {
            setcookie("username", $user["username"], time() + (86400 * 30), "/");
        }

        if ($user["role"] === "admin") {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: yemen arc2.html");
        }
        exit;
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - يمن أرك</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a1a;
            color: #f5a623;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            transition: background 0.5s, color 0.5s;
        }
        body.light {
            background-color: #f5f5f5;
            color: #111;
        }

        .container {
            background-color: rgba(38,38,38,0.9);
            border: 2px solid #f5a623;
            border-radius: 15px;
            padding: 20px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.8);
            text-align: center;
            transition: background 0.5s, color 0.5s;
        }
        body.light .container {
            background-color: rgba(245,245,245,0.9);
            border-color: #111;
        }

        h2 {
            margin-bottom: 15px;
            color: #00ffcc;
            transition: color 0.5s;
        }
        body.light h2 {
            color: #111;
        }

        input, button {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 2px solid #f5a623;
            border-radius: 5px;
            background-color: #333;
            color: #fff;
            transition: background 0.5s, color 0.5s;
        }
        body.light input, body.light button {
            background-color: #fff;
            color: #111;
            border-color: #111;
        }

        button:disabled {
            background-color: #666;
            cursor: not-allowed;
        }

        .back-btn {
            background: #ffd369;
            color: #111;
            margin-top: 10px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        .back-btn:hover {
            background: #ffb703;
        }

        label {
            display: block;
            margin: 10px 0;
            text-align: right;
        }

        .toggle-btn {
            position: fixed;
            top: 15px;
            left: 15px;
            background: #00ffcc;
            color: #111;
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
            z-index: 999;
        }
        .toggle-btn:hover {
            background: #00c9a7;
        }

        /* انيميشن على العناصر */
        .container input, .container button, .back-btn {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.7s ease;
        }
        .show {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }

        p.error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <button class="toggle-btn" onclick="toggleMode()">🌙/☀️</button>
    <div class="container">
        <h2>تسجيل الدخول</h2>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post">
            <input type="text" name="username" placeholder="اسم المستخدم" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <label>
                <input type="checkbox" name="remember"> تذكرني
            </label>
            <button type="submit">تسجيل الدخول</button>
        </form>
        <button type="button" class="back-btn" onclick="window.location.href='regi.php'">
            العودة لتسجيل حساب جديد
        </button>
    </div>

    <script>
        // التبديل بين الوضع الليلي والنهاري
        function toggleMode() {
            document.body.classList.toggle("light");
        }

        // انيميشن تحميل الصفحة
        window.addEventListener('load', () => {
            document.querySelectorAll('.container input, .container button, .back-btn, .container h2').forEach((el, i) => {
                setTimeout(() => el.classList.add('show'), i * 100);
            });
        });
    </script>
    <script src="yemen arc.js"></script>
</body>
</html>
