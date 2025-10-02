<?php
$images = [
    ["src" => "https://via.placeholder.com/300x200?text=صورة+1", "caption" => "مشروع تصميم داخلي"],
    ["src" => "https://via.placeholder.com/300x200?text=صورة+2", "caption" => "تصميم واجهة معمارية"],
    ["src" => "https://via.placeholder.com/300x200?text=صورة+3", "caption" => "إدارة مشروع هندسي"],
];
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>معرض الصور - يمن أرك</title>
    <style>
        body { font-family: Arial, sans-serif; background: #111; color: #eee; margin: 0; }
        header { background: #3e2723; padding: 20px; text-align: center; font-size: 24px; color: white; }
        .nav { text-align: center; margin: 20px; }
        .nav a {
            background: #5d4037; 
            color: white; 
            padding: 10px 20px; 
            border-radius: 8px; 
            text-decoration: none;
            transition: 0.3s;
        }
        .nav a:hover { background: #4e342e; }
        .gallery { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; padding: 30px; }
        .card { background: #1c1c1c; padding: 10px; border-radius: 12px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.6); }
        .card img { width: 100%; border-radius: 8px; }
        .card p { margin-top: 10px; color: #d7ccc8; }
    </style>
</head>
<body>
<header>📷 معرض يمن أرك</header>

<div class="nav">
    <a href="yemen arc1.html">📰 الانتقال إلى صفحه الاستشارات الهندسيه</a>
</div>

<section class="gallery">
    <?php foreach ($images as $img): ?>
        <div class="card">
            <img src="<?= $img["src"] ?>" alt="صورة">
            <p><?= $img["caption"] ?></p>
        </div>
    <?php endforeach; ?>
</section>
</body>
</html>
