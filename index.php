<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معمل SQL Injection التعليمي</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        header {
            text-align: center;
            color: white;
            margin-bottom: 50px;
            padding: 30px 0;
        }
        header h1 {
            font-size: 3em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        header p {
            font-size: 1.2em;
            opacity: 0.9;
        }
        .labs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        .lab-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        .lab-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
        }
        .lab-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .lab-title {
            font-size: 1.8em;
            color: #333;
        }
        .difficulty {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: bold;
        }
        .easy { background: #4ade80; color: white; }
        .medium { background: #fb923c; color: white; }
        .hard { background: #ef4444; color: white; }
        .lab-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
            font-size: 0.95em;
        }
        .lab-features {
            list-style: none;
            margin-bottom: 20px;
        }
        .lab-features li {
            padding: 8px 0;
            color: #555;
            border-bottom: 1px solid #eee;
        }
        .lab-features li:before {
            content: "🔒 ";
            margin-left: 5px;
        }
        .lab-button {
            display: block;
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            transition: opacity 0.3s;
        }
        .lab-button:hover {
            opacity: 0.9;
        }
        .doc-button {
            display: inline-block;
            padding: 15px 40px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: transform 0.3s;
        }
        .doc-button:hover {
            transform: scale(1.05);
        }
        .footer {
            text-align: center;
            margin-top: 50px;
        }
        .warning {
            background: #fef3c7;
            border-right: 4px solid #f59e0b;
            padding: 15px;
            margin-bottom: 30px;
            border-radius: 5px;
            color: #92400e;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🔐 معمل SQL Injection</h1>
            <p>مشروع بحثي تعليمي لفهم ثغرات حقن SQL وطرق الحماية منها</p>
        </header>

        <div class="labs-grid">
            <!-- Lab 1 - مستوى سهل -->
            <div class="lab-card" onclick="window.location.href='labs/lab1.php'">
                <div class="lab-header">
                    <h2 class="lab-title">المختبر 1</h2>
                    <span class="difficulty easy">سهل</span>
                </div>
                <div class="lab-description">
                    نظام تسجيل دخول بنك MM بدون أي حماية. الاستعلامات تُنفذ مباشرة دون أي تصفية أو معالجة للمدخلات.
                </div>
                <ul class="lab-features">
                    <li>لا يوجد أي تصفية للمدخلات</li>
                    <li>استعلامات SQL مباشرة</li>
                    <li>رسائل خطأ تكشف معلومات حساسة</li>
                    <li>يمكن استخدام تعليقات SQL</li>
                </ul>
                <a href="labs/lab1.php" class="lab-button">دخول المختبر ←</a>
            </div>

            <!-- Lab 2 - مستوى متوسط -->
            <div class="lab-card" onclick="window.location.href='labs/lab2.php'">
                <div class="lab-header">
                    <h2 class="lab-title">المختبر 2</h2>
                    <span class="difficulty medium">متوسط</span>
                </div>
                <div class="lab-description">
                    نظام محمي جزئياً مع تصفية بعض الأحرف الخاصة. يتطلب تقنيات تجاوز أكثر تقدماً.
                </div>
                <ul class="lab-features">
                    <li>إزالة بعض الأحرف الخاصة</li>
                    <li>تصفية علامات التنصيص المفردة</li>
                    <li>إزالة المسافات الزائدة</li>
                    <li>يتطلب تقنيات ترميز</li>
                </ul>
                <a href="labs/lab2.php" class="lab-button">دخول المختبر ←</a>
            </div>

            <!-- Lab 3 - مستوى صعب -->
            <div class="lab-card" onclick="window.location.href='labs/lab3.php'">
                <div class="lab-header">
                    <h2 class="lab-title">المختبر 3</h2>
                    <span class="difficulty hard">صعب</span>
                </div>
                <div class="lab-description">
                    نظام محمي بقائمة سوداء للكلمات المحظورة. يتطلب معرفة متقدمة بتقنيات التجاوز والبدائل.
                </div>
                <ul class="lab-features">
                    <li>قائمة سوداء للكلمات الخطرة</li>
                    <li>حظر OR, AND, SELECT, UNION</li>
                    <li>فحص متقدم للمدخلات</li>
                    <li>يتطلب استخدام بدائل SQL</li>
                </ul>
                <a href="labs/lab3.php" class="lab-button">دخول المختبر ←</a>
            </div>
        </div>

        <div class="footer">
            <a href="docs/index.php" class="doc-button">📚 عرض التوثيق الكامل</a>
        </div>
    </div>
</body>
</html>