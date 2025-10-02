<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>يمن أرك - المنتجات</title>
    <link rel="stylesheet" href="yemen arc.css">
    <style>
        .container {
            animation: fadeIn 1.5s ease-in-out;
        }

        .product {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(245, 166, 35, 0.7);
        }

        .services, .navigate-button {
            opacity: 0;
            transform: translateY(20px);
            animation: slideIn 1s ease-in-out forwards;
            animation-delay: 1s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>منتجات يمن أرك</h2>
        <div class="product-list">
            <!-- منتج 1 -->
            <div class="product">
                <div class="product-front">
                    <img src="RO.jpg" alt="بلاط رخامي فاخر" class="product-image">
                </div>
                <div class="product-back">
                    <p>تفاصيل المنتج: مصنوع من الرخام الطبيعي عالي الجودة.</p>
                </div>
            </div>

            <!-- منتج 2 -->
            <div class="product">
                <div class="product-front">
                    <img src="انتر لوك.jpg" alt="انترلوك" class="product-image">
                </div>
                <div class="product-back">
                    <p>تفاصيل المنتج: انترلوك قوي وعالي الجودة للأحواش والأرصفة. السعر للمتر 4000 ريال يمني.</p>
                </div>
            </div>

            <!-- منتج 3 -->
            <div class="product">
                <div class="product-front">
                    <img src="12060.jpg" alt="بلاط سيراميك" class="product-image">
                </div>
                <div class="product-back">
                    <p>تفاصيل المنتج: مناسب وقوي للأحواش والأرصفة. السعر للمتر المربع: 4000 ريال يمني.</p>
                </div>
            </div>

            <!-- منتج 4 -->
            <div class="product">
                <div class="product-front">
                    <img src="صصص.jpg" alt="رخام صناعي" class="product-image">
                </div>
                <div class="product-back">
                    <p>تفاصيل المنتج: رخام صناعي عالي الجودة.</p>
                </div>
            </div>
        </div>

        <!-- خدماتنا -->
        <div class="services">
            <h2>خدماتنا</h2>
            <ul>
                <li>تصميم داخلي حديث ومبتكر</li>
                <li>استشارات هندسية متكاملة</li>
                <li>تركيب البلاط والرخام بأحدث التقنيات</li>
                <li>توفير أجود أنواع البلاط والرخام</li>
            </ul>
        </div>

        
        <div class="navigate-button">
                <!-- <a class="button" href="prop.php">صفحه مشاكل الهندسة المعمارية في اليمن</a> -->
                    <button onclick="window.location.href='prop.php'">صفحه مشاكل الهندسة المعمارية في اليمن</button>
                
        </div>
    </div>

    <script src="yemen arc.js"></script>
</body>
</html>
