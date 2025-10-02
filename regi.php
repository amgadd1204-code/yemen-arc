<?php
require 'ddb.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password_plain = $_POST["password"];
    $remember = isset($_POST["remember"]);
    $error = "";

    // تحقق من reCAPTCHA (يمكن تفعيلها مستقبلاً)
    $secretKey = "6LfgbtorAAAAAD1RD7-uYtO_Ju0Wbg3BWOCQkxAs";
    $responseKey = $_POST['g-recaptcha-response'] ?? '';
    $userIP = $_SERVER['REMOTE_ADDR'];

    // if (!$responseData->success) {
    //     $error = "يرجى تأكيد أنك لست روبوت.";
    // }

    if (!preg_match("/^[A-Za-z0-9._%+-]+@(gmail|hotmail)\.com$/", $email)) {
        $error = "البريد الإلكتروني يجب أن يكون Gmail أو Hotmail صحيح.";
    }
    else if (!preg_match("/[A-Za-z]/", $password_plain) || 
             !preg_match("/[0-9]/", $password_plain) || 
             !preg_match("/[\W]/", $password_plain)) {
        $error = "كلمة المرور يجب أن تحتوي على حروف وأرقام ورموز.";
    }
    else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);

        if ($stmt->rowCount() > 0) {
            $error = "اسم المستخدم أو البريد الإلكتروني موجود مسبقاً.";
        } else {
            $password = password_hash($password_plain, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $password]);

            if ($remember) {
                setcookie("username", $username, time() + (86400 * 30), "/");
            }

            $_SESSION["username"] = $username;
            $_SESSION["role"] = "user";

            header("Location: yemen arc2.html");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل حساب - يمن أرك</title>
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

        label {
            display: block;
            margin: 10px 0;
            text-align: right;
        }

        a, .back-btn {
            margin-top: 10px;
            display: inline-block;
            background: #ffd369;
            color: #111;
            padding: 10px 15px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
        }
        a:hover, .back-btn:hover {
            background: #ffb703;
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

        /* انيميشن تحميل العناصر */
        .container input, .container button, .back-btn, .container h2, .g-recaptcha {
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
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
    <button class="toggle-btn" onclick="toggleMode()">🌙/☀️</button>
    <div class="container">
        <h2>تسجيل حساب - يمن أرك</h2>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post">
            <label for="username">اسم المستخدم:</label>
            <input type="text" name="username" required>

            <label for="email">البريد الإلكتروني:</label>
            <input type="email" name="email" required>

            <label for="password">كلمة المرور:</label>
            <input type="password" name="password" required>

            <label>
                <input type="checkbox" name="remember"> تذكرني
            </label>

            <div class="g-recaptcha" data-sitekey="6LfgbtorAAAAAD1RD7-uYtO_Ju0Wbg3BWOCQkxAs"></div>

            <div style="margin-top:10px;">
                <button type="submit">إنشاء حساب</button>
                <button type="button" class="back-btn" onclick="window.location.href='loginn.php'">تسجيل دخول</button>
            </div>
        </form>
    </div>

    <script>
        // التبديل بين الوضع الليلي والنهاري
        function toggleMode() {
            document.body.classList.toggle("light");
        }

        // انيميشن تحميل الصفحة
        window.addEventListener('load', () => {
            document.querySelectorAll('.container input, .container button, .back-btn, .container h2, .g-recaptcha').forEach((el, i) => {
                setTimeout(() => el.classList.add('show'), i * 100);
            });
        });
    </script>
    <script src="yemen arc.js"></script>
</body>
</html>
