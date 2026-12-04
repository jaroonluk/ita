<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบผู้ดูแล</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --ink: #3a2c0a; --muted: #7b6840; --line: #f0e0aa; --champa: #ffc107; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: "Prompt", sans-serif;
            color: var(--ink);
            background: radial-gradient(700px 240px at 50% 0, rgba(255, 193, 7, .5), transparent 70%), #fff8e6;
        }
        .card {
            width: min(440px, calc(100% - 32px));
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 28px 24px;
            box-shadow: 0 16px 36px rgba(160, 110, 0, .12);
            text-align: center;
        }
        img { width: 72px; height: 72px; object-fit: contain; }
        h1 { margin: 12px 0 6px; font-size: 26px; font-weight: 600; }
        p { margin: 0; color: var(--muted); }
        .google {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 22px;
            width: 100%;
            text-decoration: none;
            color: var(--ink);
            background: #fff;
            border: 1.5px solid #e4d7a4;
            border-radius: 14px;
            padding: 12px 16px;
            font-weight: 600;
        }
        .google:hover { background: #fff8e0; }
        .mark {
            width: 22px; height: 22px; border-radius: 50%;
            background: conic-gradient(#ea4335, #fbbc05, #34a853, #4285f4, #ea4335);
        }
        .error {
            margin-top: 16px;
            background: #fff1f0;
            color: #8a2b22;
            border-radius: 12px;
            padding: 10px 12px;
            text-align: left;
        }
    </style>
</head>
<body>
    <main class="card">
        <img src="{{ asset('images/logosc.png') }}" alt="ตราสัญลักษณ์คณะวิทยาศาสตร์ มหาวิทยาลัยขอนแก่น">
        <h1>เข้าสู่ระบบผู้ดูแล</h1>
        <p>ใช้บัญชี Google ที่ได้รับสิทธิ์เท่านั้น หน้าประเมินและหน้ารายผลไม่ต้องเข้าสู่ระบบ</p>
        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif
        <a class="google" href="{{ route('auth.google') }}"><i class="mark"></i>เข้าสู่ระบบด้วย Google</a>
    </main>
</body>
</html>
