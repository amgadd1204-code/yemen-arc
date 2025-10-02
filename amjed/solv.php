<?php

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>حلول مشاكل الهندسة المعمارية في اليمن</title>
  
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
      color: #997322ff;
      transition: color 0.5s;
    }
    body.light header {
      color: #111;
    }

    main h2 {
      margin-top: 20px;
      color: #8c712dff;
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
      background: #856c25ff;
      color: #111;
      text-decoration: none;
      border-radius: 6px;
      transition: 0.3s;
    }
    a.button:hover {
      background: #9a8528ff;
    }

    .toggle-btn {
      position: fixed;
      top: 15px;
      left: 15px;
      background: #836e19ff;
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
      background: #b38a22ff;
    }
  </style>
</head>
<body>
  <button class="toggle-btn" onclick="toggleMode()">🌙/☀️</button>

  <div class="container">
    <header>حلول مشاكل الهندسة المعمارية في اليمن</header>
    <main>
      <h2>أبرز الحلول المقترحة</h2>
      <ul id="solutions-list">
        <li>إعادة تأهيل وتخطيط المدن بشكل منظم.</li>
        <li>تدريب ورفع كفاءة الكوادر الهندسية.</li>
        <li>تطبيق قوانين ومعايير صارمة للجودة والسلامة.</li>
        <li>تشجيع استخدام المواد المحلية والمستدامة.</li>
        <li>توفير برامج تمويل لمشاريع الإسكان والبنية التحتية.</li>
        <li>تنظيم حملات توعية بأهمية الاستدامة والتصميم الذكي.</li>
        <li>اعتماد أساليب بناء مقاومة للكوارث الطبيعية.</li>
        <li>إطلاق مشاريع صغيرة تجريبية قابلة للتوسع.</li>
        <li>صيانة وحماية المباني التاريخية والتراثية.</li>
        <li>التعاون مع منظمات دولية لنقل الخبرات والتقنيات.</li>
      </ul>
      <a class="button" href="101.php">انتقال إلى صفحة المقالات</a>
    </main>
  </div>

  <script>
   
    const items = document.querySelectorAll("ul li");
    const reveal = () => {
      items.forEach(el => {
        const rect = el.getBoundingClientRect();
        if(rect.top < window.innerHeight - 50) el.classList.add("show");
      });
    };
    window.addEventListener("scroll", reveal);
    window.addEventListener("load", reveal);

 
    function toggleMode() {
      document.body.classList.toggle("light");
    }
  </script>
</body>
</html>
