<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رسالة جديدة من نموذج التواصل</title>
    <style>
        body {
            font-family: 'Tahoma', 'Arial', sans-serif;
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
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
            border: 1px solid #e0e0e0;
        }
        h1 {
            font-size: 26px;
            color: #000;
            margin-top: 0;
            margin-bottom: 20px;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            text-align: center;
        }
        p {
            font-size: 15px;
            line-height: 1.8;
            margin: 0 0 20px;
            color: #555;
        }
        ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }
        ul li {
            font-size: 15px;
            background: #f9f9f9;
            border: 1px solid #ddd;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 8px;
            color: #333;
            display: flex;
            justify-content: space-between;
        }
        ul li strong {
            color: #000;
            margin-right: 8px;
        }
        .message-box {
            background: #f9f9f9;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 6px;
            margin-top: 15px;
            white-space: pre-wrap;
            line-height: 1.6;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 13px;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <h1>📩 رسالة جديدة من مركز المساعدة</h1>

        <p>تم استلام رسالة جديدة من: <strong>{{ $username }}</strong></p>
        <p>تفاصيل الرسالة كالتالي:</p>

        <ul>
            <li><strong>اسم المرسل:</strong> {{ $username }}</li>
            <li><strong>البريد الإلكتروني:</strong> {{ $email }}</li>
            <li><strong>نوع الرسالة:</strong> {{ $type }}</li>
            <li><strong>موضوع الرسالة:</strong> {{ $subject }}</li>
            <li><strong>مصدر الرسالة:</strong> {{ $name }}</li>
        </ul>

        <div class="section">
            <strong style="color:#000;">📌 محتوى الرسالة:</strong>
            <div class="message-box">
                {{ $description }}
            </div>
        </div>

        <p>يرجى الرد على هذه الرسالة في أقرب وقت ممكن للحفاظ على علاقة جيدة مع العملاء.</p>

        <div class="footer">
            <p>&copy; {{ date('Y') }} RCT | جميع الحقوق محفوظة.</p>
        </div>
    </div>
</body>
</html>
