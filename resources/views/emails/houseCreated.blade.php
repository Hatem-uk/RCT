<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>تم إنشاء عرض عقارى جديد</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            color: #333;
            direction: rtl;
            text-align: right;
        }
        .email-container {
            max-width: 700px;
            margin: 40px auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
            border: 1px solid #dddddd;
        }
        h1 {
            font-size: 30px;
            color: #000000;
            margin-top: 0;
            margin-bottom: 20px;
            border-bottom: 4px solid #000000;
            padding-bottom: 10px;
        }
        p {
            font-size: 16px;
            line-height: 1.6;
            margin: 0 0 20px;
            color: #555555;
        }
        ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }
        ul li {
            font-size: 16px;
            background: #f9f9f9;
            border: 1px solid #e0e0e0;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 12px;
            color: #333;
            display: flex;
            justify-content: space-between;
        }
        ul li strong {
            color: #000000;
        }
        .button {
            display: inline-block;
            padding: 15px 30px;
            font-size: 16px;
            color: #ffffff;
            background-color: #000000;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
            text-align: center;
            transition: background-color 0.3s ease;
        }
        .button:hover {
            background-color: #333333;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #777;
            border-top: 1px solid #e0e0e0;
            padding-top: 20px;
        }
        .footer a {
            color: #000000;
            text-decoration: none;
            font-weight: bold;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        .footer p {
            margin: 10px 0;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #000000;
            margin-bottom: 10px;
            border-bottom: 2px solid #000000;
            padding-bottom: 5px;
        }
        .highlight {
            color: #000000;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <h1>تم إضافة قائمة عرض عقارى جديدة</h1>
        <p>{{ $username }} بواسطه العميل </p>
        <p>يسعدنا إبلاغك أنه تم إضافة عرض عقارى جديد بالتفاصيل التالية:</p>
        <div class="section">
            <div class="section-title">{{ $typeEmail }}</div>
            <ul>
                <li> <span class="highlight">{{ $email }}</span><strong>: البريد الإلكتروني</stroan></li>
                <li> <span class="highlight">{{ $house_type }}</span>   <strong>:نوع</strong>         </li>
                <li> <span class="highlight">{{ $house_name }}</span>   <strong>:اسم</strong>         </li>
                <li>$<span class="highlight">{{ $price }}</span>        <strong>:السعر</strong>        </li>
                <li><span class="highlight">{{ $city_name }}</span>     <strong>:اسم المدينة</strong> </li>
                <li> <span class="highlight">{{ $description }}</span>  <strong>:الوصف</strong>         </li>
            </ul>
        </div>
        <p>شكراً لكونك عضوًا قيمًا في مجتمعنا. نحن نقدر ثقتك في خدماتنا!</p>
        <div class="footer">
            <p>&copy; {{ date('Y') }} RCT. جميع الحقوق محفوظة.</p>
        </div>
    </div>
</body>
</html>
