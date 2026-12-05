<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ทดสอบเว็บเซิร์ฟเวอร์</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: sans-serif;
            background: #fff8e6;
            color: #3a2c0a;
        }
        main {
            width: min(520px, calc(100% - 32px));
            background: #fff;
            border: 1px solid #f0e0aa;
            border-radius: 16px;
            padding: 28px;
        }
        h1 { margin: 0 0 8px; font-size: 28px; }
        p { margin: 0; line-height: 1.6; }
        dl { margin: 18px 0 0; }
        dt { font-size: 13px; color: #7b6840; }
        dd { margin: 0 0 10px; font-weight: 700; }
    </style>
</head>
<body>
    <main>
        <h1>เว็บเซิร์ฟเวอร์ทำงานแล้ว</h1>
        <p>หน้านี้เป็นหน้า HTML เดียวสำหรับทดสอบว่าเซิร์ฟเวอร์ตอบกลับได้</p>
        <dl>
            <dt>สถานะ</dt>
            <dd>พร้อมใช้งาน</dd>
            <dt>เวลาของเซิร์ฟเวอร์</dt>
            <dd>{{ now()->timezone('Asia/Bangkok')->format('d/m/Y H:i:s') }}</dd>
            <dt>PHP</dt>
            <dd>{{ PHP_VERSION }}</dd>
        </dl>
    </main>
</body>
</html>
