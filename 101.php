<?php
$articles = [
    ["title" => "الهندسة المعمارية الحديثة", "content" => "الهندسة المعمارية اليوم تمزج بين الإبداع والتكنولوجيا."],
    ["title" => "التصميم الداخلي", "content" => "تصاميم مبتكرة للمنازل والمكاتب بلمسات عصرية."],
    ["title" => "إدارة المشاريع", "content" => "إدارة المشاريع بشكل احترافي من البداية حتى النهاية."],
];
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>مقالات - يمن أرك</title>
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
        .articles { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; padding: 30px; }
        .card { background: #1c1c1c; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.6); }
        .card h2 { color: #d7ccc8; margin-bottom: 10px; }
    </style>
</head>
<body>
<header>📰 مقالات يمن أرك</header>

<div class="nav">
    <a href="102.php">📷 الانتقال إلى المعرض</a>
</div>

<section class="articles">
    <?php foreach ($articles as $article): ?>
        <div class="card">
            <h2><?= $article["title"] ?></h2>
            <p><?= $article["content"] ?></p>
        </div>
    <?php endforeach; ?>
</section>
</body>
</html>
