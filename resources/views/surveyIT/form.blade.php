<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประเมินความพึงพอใจ ระบบ{{ $nameapps }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --champa: #ffc107;
            --champa-deep: #e0a200;
            --champa-soft: #fff4cc;
            --paper: #fff8e6;
            --ink: #3a2c0a;
            --muted: #7b6840;
            --card: #ffffff;
            --line: #f0e0aa;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Prompt", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(800px 280px at 50% -40px, rgba(255, 193, 7, 0.55), transparent 70%),
                var(--paper);
        }

        .page {
            width: min(760px, calc(100% - 28px));
            margin: 0 auto;
            padding: 28px 0 48px;
        }

        header.hero {
            display: flex;
            gap: 16px;
            align-items: center;
            background: linear-gradient(180deg, #ffe07a 0%, var(--champa) 100%);
            border-radius: 24px;
            padding: 18px 20px;
            box-shadow: 0 12px 28px rgba(160, 110, 0, 0.16);
        }

        header.hero img {
            width: 72px;
            height: 72px;
            object-fit: contain;
            background: #fff;
            border-radius: 50%;
            padding: 6px;
        }

        .eyebrow {
            margin: 0;
            font-size: 13px;
            color: #6a5010;
        }

        h1 {
            margin: 2px 0 0;
            font-size: clamp(22px, 3vw, 28px);
            line-height: 1.3;
            font-weight: 600;
        }

        h1 span { font-weight: 500; }

        .lead {
            margin: 14px 4px 0;
            color: var(--muted);
            font-size: 14px;
        }

        .notice {
            margin: 14px 0 0;
            background: #fff;
            border: 1px solid var(--line);
            border-left: 4px solid currentColor;
            border-radius: 16px;
            padding: 12px 14px;
            line-height: 1.65;
            font-size: 15px;
            font-weight: 600;
        }

        .notice.return { color: #c62828; }
        .notice.first { color: #1565c0; }

        form { margin-top: 16px; }

        section.card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 22px;
            padding: 18px 18px 16px;
            margin-top: 14px;
            box-shadow: 0 10px 24px rgba(120, 80, 0, 0.05);
        }

        section.card h2 {
            margin: 0 0 14px;
            font-size: 18px;
            font-weight: 600;
        }

        .choices {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .choice { position: relative; }

        .choice input {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
        }

        .choice span {
            display: block;
            border: 1.5px solid var(--line);
            background: #fffdf6;
            border-radius: 999px;
            padding: 9px 14px;
            font-size: 14px;
            cursor: pointer;
        }

        .choice input:checked + span {
            background: var(--champa-soft);
            border-color: var(--champa-deep);
            font-weight: 600;
        }

        .choice input:focus-visible + span {
            outline: 2px solid var(--ink);
            outline-offset: 2px;
        }

        .field { margin-top: 16px; }

        .field label, .hint-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        select, textarea {
            width: 100%;
            font: inherit;
            color: var(--ink);
            background: #fffdf6;
            border: 1.5px solid var(--line);
            border-radius: 14px;
            padding: 12px 14px;
        }

        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%237b6840' d='M1 1l5 5 5-5'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 36px;
        }

        select:focus, textarea:focus {
            outline: 2px solid var(--champa-deep);
            border-color: var(--champa-deep);
        }

        textarea { min-height: 120px; resize: vertical; }

        .scale {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin: 0 0 14px;
            padding: 0;
            list-style: none;
        }

        .scale li {
            background: var(--champa-soft);
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 12px;
            color: #6a5010;
        }

        .scale b { font-weight: 700; }

        .question + .question {
            border-top: 1px solid #f6edcc;
            margin-top: 14px;
            padding-top: 14px;
        }

        .question h3 {
            margin: 0 0 8px;
            font-size: 16px;
            font-weight: 500;
            line-height: 1.45;
        }

        .question h3 b {
            display: inline-grid;
            place-items: center;
            width: 24px;
            height: 24px;
            margin-right: 6px;
            border-radius: 50%;
            background: var(--champa);
            font-size: 13px;
        }

        .star-row { display: flex; gap: 2px; align-items: center; }

        .star { position: relative; cursor: pointer; }

        .star input {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
        }

        .star span {
            display: block;
            font-size: 36px;
            line-height: 1;
            padding: 2px 3px;
            color: #ead9a2;
        }

        .star.on span { color: #e6a100; }

        .star input:focus-visible + span {
            outline: 2px solid var(--ink);
            border-radius: 8px;
        }

        .meaning {
            margin: 4px 0 0;
            min-height: 1.4em;
            font-size: 13px;
            color: var(--muted);
            font-weight: 500;
        }

        .submit {
            width: 100%;
            margin-top: 16px;
            border: 0;
            border-radius: 16px;
            background: var(--champa);
            color: var(--ink);
            font: inherit;
            font-weight: 600;
            font-size: 18px;
            padding: 14px 18px;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(180, 130, 0, 0.22);
        }

        .submit:hover { background: #ffb300; }
        .submit:focus-visible { outline: 2px solid var(--ink); outline-offset: 3px; }

        @media (max-width: 640px) {
            header.hero { align-items: flex-start; }
            header.hero img { width: 56px; height: 56px; }
            .star span { font-size: 32px; }
        }
    </style>
</head>
<body>
    <main class="page">
        <header class="hero">
            <img src="{{ asset('images/logosc.png') }}" alt="ตราสัญลักษณ์คณะวิทยาศาสตร์ มหาวิทยาลัยขอนแก่น">
            <div>
                <p class="eyebrow">คณะวิทยาศาสตร์ มหาวิทยาลัยขอนแก่น</p>
                <h1>แบบประเมินความพึงพอใจ<br><span>ระบบ{{ $nameapps }}</span></h1>
            </div>
        </header>
        @if (($notice ?? null) === 'return')
            <p class="notice return">@if (!empty($lastUsed))ท่านเข้าใช้งานระบบครั้งล่าสุดเมื่อวันที่ {{ $lastUsed }} และยังไม่ได้ประเมินการใช้งาน @elseท่านเข้าใช้งานระบบแล้ว และยังไม่ได้ประเมินการใช้งาน @endifขอความกรุณาประเมินระบบในครั้งนี้ เพื่อนำข้อมูลไปปรับปรุงประสิทธิภาพการให้บริการต่อไป</p>
        @elseif (($notice ?? null) === 'first')
            <p class="notice first">ท่านใช้งานระบบเรียบร้อยแล้ว ขอความกรุณาประเมินการใช้งาน เพื่อนำข้อมูลไปปรับปรุงระบบต่อไป การประเมินทำปีละ 1 ครั้ง</p>
        @endif
        <p class="lead">ใช้เวลาประมาณ 1 นาที ค่าเริ่มต้นของดาวคือ “พึงพอใจอย่างมาก” กดดาวเพื่อเปลี่ยนได้</p>

        <form method="post" action="{{ route('surveyits.update', $recordId) }}">
            @method('PATCH')
            @csrf
            <input type="hidden" name="id" value="{{ $recordId }}">
            <input type="hidden" name="id_apps" value="{{ $idApps }}">

            <section class="card">
                <h2>ข้อมูลผู้ตอบ</h2>
                <div class="choices">
                    <label class="choice"><input type="radio" name="typepeple" value="7"><span>ผู้บริหาร</span></label>
                    <label class="choice"><input type="radio" name="typepeple" value="1" checked><span>บุคลากรประเภทวิชาการ</span></label>
                    <label class="choice"><input type="radio" name="typepeple" value="2"><span>บุคลากรประเภทสนับสนุน</span></label>
                    <label class="choice"><input type="radio" name="typepeple" value="3"><span>นักศึกษาระดับปริญญาตรี</span></label>
                    <label class="choice"><input type="radio" name="typepeple" value="4"><span>นักศึกษาระดับปริญญาโท</span></label>
                    <label class="choice"><input type="radio" name="typepeple" value="5"><span>นักศึกษาระดับปริญญาเอก</span></label>
                    <label class="choice"><input type="radio" name="typepeple" value="6"><span>บุคคลทั่วไป</span></label>
                </div>
                <div class="field">
                    <label for="departmentid">หน่วยงานหรือสาขาวิชา</label>
                    <select id="departmentid" name="departmentid">
                        <option value="10">กองบริหารงาน คณะวิทยาศาสตร์</option>
                        <option value="1">สาขาวิชาคณิตศาสตร์</option>
                        <option value="2">สาขาวิชาเคมี</option>
                        <option value="3">สาขาวิชาจุลชีววิทยา</option>
                        <option value="4">สาขาวิชาชีวเคมี</option>
                        <option value="5">สาขาวิชาชีววิทยา</option>
                        <option value="6">สาขาวิชาฟิสิกส์</option>
                        <option value="7">สาขาวิชาวิทยาศาสตร์สิ่งแวดล้อม</option>
                        <option value="8">สาขาวิชาสถิติ</option>
                        <option value="9">สาขาวิชาวิทยาศาสตร์บูรณาการ</option>
                        <option value="0">อื่นๆ</option>
                    </select>
                </div>
            </section>

            <section class="card">
                <h2>ระดับความคิดเห็นต่อการใช้งาน</h2>
                <ol class="scale">
                    <li><b>1</b> ไม่พอใจเลย</li>
                    <li><b>2</b> พอใช้ได้</li>
                    <li><b>3</b> พอใจทั่วไป</li>
                    <li><b>4</b> พอใจมาก</li>
                    <li><b>5</b> พึงพอใจอย่างมาก</li>
                </ol>

                @foreach ([
                    'rating1' => 'ความถูกต้องของการทำงานระบบในภาพรวม',
                    'rating2' => 'ความเหมาะสมในการออกแบบหน้าจอโดยภาพรวม',
                    'rating3' => 'ระบบรองรับข้อมูลที่ตรงกับความต้องการ นำไปใช้ประโยชน์ได้',
                    'rating4' => 'การให้คำปรึกษาและแก้ปัญหาสำหรับการใช้งาน',
                ] as $name => $label)
                    <article class="question">
                        <h3><b>{{ $loop->iteration }}</b>{{ $label }}</h3>
                        <div class="star-row" role="radiogroup" aria-label="{{ $label }}">
                            @foreach ([1 => 'ไม่พอใจเลย', 2 => 'พอใช้ได้', 3 => 'พอใจทั่วไป', 4 => 'พอใจมาก', 5 => 'พึงพอใจอย่างมาก'] as $score => $meaning)
                                <label class="star">
                                    <input type="radio" name="{{ $name }}" value="{{ $score }}" aria-label="{{ $score }} ดาว {{ $meaning }}" @checked($score === 5)>
                                    <span aria-hidden="true">★</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="meaning">พึงพอใจอย่างมาก</p>
                    </article>
                @endforeach
            </section>

            <section class="card">
                <h2>ข้อคิดเห็นเพิ่มเติม</h2>
                <label class="hint-label" for="comment">ข้อเสนอแนะ (ถ้ามี)</label>
                <textarea id="comment" name="comment" placeholder="พิมพ์ข้อเสนอแนะที่อยากให้ปรับปรุง"></textarea>
            </section>

            <button class="submit" type="submit">ส่งแบบประเมิน</button>
        </form>
    </main>
    <script>
        const meanings = {1: 'ไม่พอใจเลย', 2: 'พอใช้ได้', 3: 'พอใจทั่วไป', 4: 'พอใจมาก', 5: 'พึงพอใจอย่างมาก'};

        document.querySelectorAll('.star-row').forEach((row) => {
            const meaning = row.parentElement.querySelector('.meaning');
            const paint = (value) => {
                row.querySelectorAll('.star').forEach((star) => {
                    star.classList.toggle('on', Number(star.querySelector('input').value) <= value);
                });
                meaning.textContent = meanings[value] || '';
            };
            const selected = () => {
                const checked = row.querySelector('input:checked');
                return checked ? Number(checked.value) : 0;
            };
            row.addEventListener('change', (event) => paint(Number(event.target.value)));
            row.addEventListener('mouseover', (event) => {
                const star = event.target.closest('.star');
                if (star) paint(Number(star.querySelector('input').value));
            });
            row.addEventListener('mouseleave', () => paint(selected()));
            paint(selected());
        });
    </script>
</body>
</html>
