<?php
// مستقبلاً ممكن تربطه بقاعدة بيانات
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>مشاكل الهندسة المعمارية في اليمن</title>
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

    /* الوضع النهاري */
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
      max-width: 500px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.8);
      text-align: center;
      transition: background 0.5s, color 0.5s;
    }
    body.light .container {
      background-color: rgba(245,245,245,0.9);
      border-color: #111;
    }

    header {
      font-size: 22px;
      font-weight: bold;
      margin-bottom: 15px;
      color: #ffd369;
      transition: color 0.5s;
    }
    body.light header {
      color: #111;
    }

    main h2 {
      margin-top: 20px;
      color: #ffd369;
      transition: color 0.5s;
    }
    body.light main h2 {
      color: #111;
    }

    ul {
      list-style: none;
      padding: 0;
    }
    ul li {
      background: rgba(255,255,255,0.08);
      margin: 10px 0;
      padding: 12px;
      border-radius: 8px;
      opacity: 0;
      transform: translateX(-30px);
      transition: all 0.7s ease;
    }
    ul li.show {
      opacity: 1;
      transform: translateX(0);
    }
    body.light ul li {
      background: rgba(0,0,0,0.05);
    }

    a.button {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 20px;
      background: #ffd369;
      color: #111;
      text-decoration: none;
      border-radius: 6px;
      transition: 0.3s;
    }
    a.button:hover {
      background: #ffb703;
    }

    /* زر الوضع الليلي/النهاري */
    .toggle-btn {
      position: fixed;
      top: 15px;
      left: 15px;
      background: #ffd369;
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
      background: #ffb703;
    }
  </style>
</head>
<body>
  <button class="toggle-btn" onclick="toggleMode()">🌙/☀️</button>

  <div class="container">
    <header>مشاكل الهندسة المعمارية في اليمن</header>
    <main>
      <h2>أبرز التحديات</h2>
      <ul id="problems-list">
        <li>تأثر المباني والبنية التحتية بالحروب والنزاعات.</li>
        <li>ضعف التخطيط العمراني وانتشار البناء العشوائي.</li>
        <li>نقص الكوادر المؤهلة من المهندسين والمعماريين.</li>
        <li>ارتفاع أسعار مواد البناء وندرتها في بعض المناطق.</li>
        <li>غياب القوانين الصارمة لمعايير السلامة والجودة.</li>
        <li>محدودية التمويل للمشاريع السكنية والخدماتية.</li>
        <li>التدهور البيئي والتأثيرات المناخية على المباني.</li>
        <li>ضعف البنية التحتية للخدمات (كهرباء، مياه، صرف صحي).</li>
        <li>قضايا الملكية والنزاعات حول الأراضي.</li>
        <li>قلة وعي المجتمع بأهمية الاستدامة في البناء.</li>
      </ul>
      <a class="button" href="solv.php">صفحه حلول تلك المشاكل</a>
    </main>
  </div>

  <script>
    // Animation on scroll
    const items = document.querySelectorAll("ul li");
    const reveal = () => {
      items.forEach(el => {
        const rect = el.getBoundingClientRect();
        if(rect.top < window.innerHeight - 50) el.classList.add("show");
      });
    };
    window.addEventListener("scroll", reveal);
    window.addEventListener("load", reveal);

    // التبديل بين الوضع الليلي والنهاري
    function toggleMode() {
      document.body.classList.toggle("light");
    }
  </script>
</body>
</html>
