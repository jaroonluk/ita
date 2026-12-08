<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ผู้ดูแลระบบประเมิน')</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --ink: #3a2c0a; --muted: #7b6840; --line: #f0e0aa; --champa: #ffc107; --paper: #fff8e6; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: "Prompt", sans-serif; color: var(--ink); background: var(--paper); }
        .topbar { background: linear-gradient(180deg, #ffe07a, var(--champa)); }
        .topbar-inner, .page { width: min(1100px, calc(100% - 32px)); margin: 0 auto; }
        .topbar-inner { display: flex; gap: 14px; align-items: center; padding: 14px 0; }
        .topbar img { width: 52px; height: 52px; background: #fff; border-radius: 50%; padding: 4px; object-fit: contain; }
        h1 { margin: 0; font-size: 22px; font-weight: 600; }
        .who { margin-left: auto; text-align: right; font-size: 13px; color: #6a5010; }
        .who form { margin-top: 4px; }
        button, .btn {
            font: inherit; cursor: pointer; border: 0; border-radius: 12px;
            background: var(--champa); color: var(--ink); font-weight: 600; padding: 8px 14px; text-decoration: none;
        }
        .btn.ghost, button.ghost { background: #fff; border: 1px solid var(--line); }
        .btn.danger, button.danger { background: #fff1f0; color: #8a2b22; }
        .page { padding: 18px 0 40px; }
        .card { background: #fff; border: 1px solid var(--line); border-radius: 20px; padding: 16px; margin-bottom: 14px; }
        .row { display: flex; justify-content: space-between; gap: 12px; align-items: center; }
        h2 { margin: 0 0 12px; font-size: 18px; }
        label { display: block; font-weight: 600; margin: 12px 0 6px; }
        input, select, textarea { width: 100%; font: inherit; color: var(--ink); border: 1.5px solid var(--line); border-radius: 12px; padding: 10px 12px; background: #fffdf6; }
        .flash { padding: 10px 12px; border-radius: 12px; margin-bottom: 12px; }
        .ok { background: #f3ffe8; color: #245c16; }
        .bad { background: #fff1f0; color: #8a2b22; }
        .error { color: #8a2b22; font-size: 13px; margin-top: 4px; }
        .apps { display: grid; gap: 12px; }
        .meta { color: var(--muted); font-size: 13px; margin: 4px 0 10px; }
        .codes { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .snippet { margin-top: 10px; }
        .code { width: 100%; min-height: 150px; font-family: Consolas, monospace; font-size: 12px; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .system {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto auto;
            gap: 12px;
            align-items: center;
            padding: 14px 16px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fffdf8;
            color: inherit;
            text-decoration: none;
        }
        .system:hover { background: #fff6d2; }
        .system strong { display: block; font-size: 16px; }
        .go { font-weight: 600; color: #8a5a00; white-space: nowrap; }
        .badge {
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 12px;
            background: #fff4cc;
            color: #6a5010;
        }
        .badge.off { background: #f3efe6; color: #7b6840; }
        .toolbar { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px; margin-bottom: 16px; }
        .tool {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 72px; padding: 12px; border-radius: 18px; text-decoration: none;
            background: #fff; border: 1px solid var(--line); color: var(--ink); font-weight: 600;
        }
        .tool svg { width: 22px; height: 22px; flex: none; }
        .tool.primary { background: var(--champa); border-color: transparent; }
        .tool:hover { background: #fff6d2; }
        .tool.primary:hover { background: #ffb300; }
        .search { margin-bottom: 12px; }
        .table-wrap { overflow: auto; }
        table.systems { width: 100%; border-collapse: collapse; }
        table.systems th { text-align: left; background: #fff4cc; padding: 12px; font-size: 14px; }
        table.systems td { padding: 12px; border-bottom: 1px solid #f6edcc; vertical-align: middle; }
        table.systems tr:hover td { background: #fffdf3; }
        table.systems .order { width: 90px; font-weight: 600; }
        .status-form { margin: 0; }
        .status-btn {
            width: 40px; height: 40px; border-radius: 50%; padding: 0;
            display: grid; place-items: center; background: #e7f6ec; color: #1b7a45;
        }
        .status-btn svg { width: 22px; height: 22px; }
        .status-btn.off { background: #f4f0e8; color: #9a8b74; }
        .row-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }
        .detail {
            display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;
            background: #fff; border: 1px solid var(--line); color: var(--ink);
            border-radius: 12px; padding: 8px 12px; text-decoration: none; font-weight: 600;
        }
        .detail svg { width: 18px; height: 18px; }
        .detail:hover { background: #fff6d2; }
        #no-match { display: none; }
        @media (max-width: 800px) {
            .codes, .row, .topbar-inner, .system, .toolbar { display: block; }
            .who { margin: 8px 0 0; text-align: left; }
            .tool { margin-bottom: 10px; }
            .system .badge, .system .go { display: inline-block; margin-top: 8px; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <img src="{{ asset('images/logosc.png') }}" alt="">
            <div>
                <h1>ผู้ดูแลแบบประเมิน</h1>
                <div class="meta" style="margin:0">คณะวิทยาศาสตร์ มหาวิทยาลัยขอนแก่น</div>
            </div>
            <div class="who">
                {{ session('admin_name') }}<br>{{ session('admin_email') }}
                <form method="post" action="{{ route('logout') }}">@csrf<button class="ghost" type="submit">ออกจากระบบ</button></form>
            </div>
        </div>
    </header>
    <main class="page">
        @if (session('success')) <div class="flash ok">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="flash bad">{{ session('error') }}</div> @endif
        @yield('content')
    </main>
    <script>
        document.querySelectorAll('[data-copy]').forEach((button) => {
            button.addEventListener('click', async () => {
                const box = button.parentElement.querySelector('textarea');
                await navigator.clipboard.writeText(box.value);
                const old = button.textContent;
                button.textContent = 'คัดลอกแล้ว';
                setTimeout(() => button.textContent = old, 1200);
            });
        });
    </script>
</body>
</html>
