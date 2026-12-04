<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายงานประเมินประสิทธิภาพการใช้งานระบบสารสนเทศ</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #3a2c0a;
            --muted: #7b6840;
            --green: #e6a100;
            --green-deep: #8a5a00;
            --gold: #ffc107;
            --paper: #fff8e6;
            --card: #ffffff;
            --line: #f0e0aa;
            --shadow: 0 12px 28px rgba(160, 110, 0, 0.08);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Prompt", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(800px 280px at 50% -80px, rgba(255, 193, 7, 0.45), transparent 70%),
                var(--paper);
        }

        .wrap {
            width: min(1240px, calc(100% - 28px));
            margin: 0 auto;
            padding: 28px 0 48px;
        }

        .top {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) 228px;
            gap: 16px;
            align-items: stretch;
            margin-bottom: 16px;
        }

        .brand {
            width: 92px;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 22px;
            box-shadow: var(--shadow);
            display: grid;
            place-items: center;
            padding: 10px;
        }

        .brand img { width: 68px; height: 68px; object-fit: contain; }

        .title-card, .year-card, .kpi, .panel {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 22px;
            box-shadow: var(--shadow);
        }

        .title-card {
            padding: 18px 24px;
            background: linear-gradient(180deg, #ffe07a 0%, #ffc107 100%);
            color: var(--ink);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .eyebrow {
            margin: 0 0 4px;
            font-size: 13px;
            letter-spacing: 0.04em;
            color: #6a5010;
        }

        h1 {
            margin: 0;
            font-size: clamp(20px, 2.4vw, 28px);
            line-height: 1.35;
            font-weight: 600;
        }

        .year-card {
            padding: 14px 16px 16px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .year-card label {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 8px;
        }

        select {
            width: 100%;
            appearance: none;
            border: 1px solid var(--line);
            background: #fffdf6 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%237b6840' d='M1 1l5 5 5-5'/%3E%3C/svg%3E") no-repeat right 12px center;
            border-radius: 12px;
            padding: 10px 32px 10px 12px;
            font: inherit;
            color: var(--ink);
        }

        .kpis {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 16px;
        }

        .kpi { padding: 18px 20px 16px; }
        .kpi span { display: block; color: var(--muted); font-size: 14px; }
        .kpi strong {
            display: block;
            margin-top: 6px;
            font-size: 40px;
            line-height: 1;
            letter-spacing: -0.03em;
            color: var(--green-deep);
        }
        .kpi em {
            display: block;
            margin-top: 8px;
            font-style: normal;
            font-size: 12px;
            color: #8a8172;
        }

        .grid {
            display: grid;
            grid-template-columns: 0.92fr 1.08fr;
            gap: 16px;
            margin-bottom: 16px;
        }

        .panel { padding: 18px 18px 16px; }
        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 2px;
        }
        .panel h2 { margin: 0; font-size: 18px; font-weight: 600; }
        .hint { margin: 0 0 12px; color: var(--muted); font-size: 12px; }
        .all-btn, .legend-btn, .chip, .clear-btn { font: inherit; cursor: pointer; }
        .all-btn {
            border: 1px solid var(--line);
            background: #fff;
            color: var(--muted);
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .all-btn.on { background: #3a2c0a; border-color: #3a2c0a; color: #fff8e6; }

        .filterbar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            align-items: center;
            margin: 0 0 16px;
            padding: 12px 14px;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: var(--shadow);
        }
        .scope {
            flex: 1 0 100%;
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.45;
        }
        .group { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
        .group > span { font-size: 12px; font-weight: 600; color: var(--muted); }
        .slot { display: flex; flex-wrap: wrap; gap: 6px; }
        .slot em {
            font-style: normal;
            font-size: 13px;
            color: var(--green-deep);
            background: #fff4cc;
            border-radius: 999px;
            padding: 3px 10px;
        }
        .chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid #e6c25a;
            background: #fff4cc;
            color: var(--ink);
            border-radius: 999px;
            padding: 3px 10px;
            font-size: 13px;
        }
        .chip span { color: var(--muted); font-weight: 700; }
        .clear-btn {
            margin-left: auto;
            border: 0;
            background: #3a2c0a;
            color: #fff8e6;
            border-radius: 999px;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
        }
        .clear-btn:disabled { background: #f3ead0; color: #a89870; cursor: default; }

        .chart-split {
            display: grid;
            grid-template-columns: minmax(160px, 200px) minmax(0, 1fr);
            gap: 12px 16px;
            align-items: start;
        }

        .chart-box { position: relative; height: 230px; }
        .chart-box canvas, .bar-box canvas { width: 100% !important; height: 100% !important; cursor: pointer; }
        .chart-box.is-empty canvas { visibility: hidden; }
        .chart-box.is-empty::after {
            content: "ไม่มีข้อมูลตามตัวกรอง";
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            color: var(--muted);
            font-size: 13px;
        }

        .legend { display: flex; flex-direction: column; gap: 4px; }
        .legend-btn {
            display: grid;
            grid-template-columns: 12px minmax(0, 1fr);
            gap: 1px 8px;
            width: 100%;
            text-align: left;
            border: 1px solid transparent;
            background: transparent;
            border-radius: 10px;
            padding: 6px 8px;
            color: inherit;
            line-height: 1.35;
            font-size: 13px;
        }
        .legend-btn:hover { background: #fff8e1; }
        .legend-btn.on { background: #fff4cc; border-color: #e6c25a; }
        .legend-btn.dim { opacity: 0.45; }
        .swatch { width: 12px; height: 12px; border-radius: 99px; margin-top: 3px; }
        .legend-btn span { min-width: 0; }
        .legend-btn b {
            grid-column: 2;
            font-weight: 600;
            color: var(--green-deep);
            font-size: 12px;
        }

        .sys-list { display: flex; flex-direction: column; gap: 6px; }
        .sys-row {
            display: grid;
            grid-template-columns: 12px minmax(0, 1.4fr) minmax(72px, 1fr) auto;
            gap: 8px;
            align-items: center;
            width: 100%;
            text-align: left;
            border: 1px solid transparent;
            background: #fffdf8;
            border-radius: 12px;
            padding: 8px 10px;
            font: inherit;
            color: inherit;
            cursor: pointer;
        }
        .sys-row:hover { background: #fff8e1; }
        .sys-row.on { background: #fff4cc; border-color: #e6c25a; }
        .sys-row.dim { opacity: 0.45; }
        .sys-name { line-height: 1.35; font-size: 14px; }
        .sys-meter { height: 8px; background: #f6edcc; border-radius: 99px; overflow: hidden; }
        .sys-meter span { display: block; height: 100%; border-radius: inherit; }
        .sys-row b {
            min-width: 2.4em;
            text-align: right;
            font-variant-numeric: tabular-nums;
            color: var(--green-deep);
        }

        .questions { width: 100%; border-collapse: collapse; }
        .questions th {
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: var(--ink);
            background: #ffc107;
            padding: 10px 12px;
        }
        .questions th:nth-child(2),
        .questions th:nth-child(3),
        .questions td:nth-child(2),
        .questions td:nth-child(3) { text-align: right; width: 88px; }
        .questions td {
            padding: 12px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
            font-size: 14px;
        }
        .questions tr:last-child td { border-bottom: 0; }
        .q-label { display: block; margin-bottom: 6px; }
        .meter {
            height: 7px;
            background: #f6edcc;
            border-radius: 99px;
            overflow: hidden;
        }
        .meter span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #e6a100, #ffc107);
        }
        .num { font-variant-numeric: tabular-nums; font-weight: 600; }

        .bar-box { position: relative; min-height: 280px; }
        .empty {
            padding: 28px 8px;
            text-align: center;
            color: var(--muted);
        }
        .footnote {
            margin: 4px 2px 0;
            color: #8a8172;
            font-size: 12px;
        }

        @media (max-width: 900px) {
            .top, .grid, .kpis, .chart-split { grid-template-columns: 1fr; }
            .brand { width: auto; }
            .chart-box { height: 220px; }
            .kpi strong { font-size: 34px; }
            .clear-btn { margin-left: 0; }
        }
    </style>
</head>
<body>
    <main class="wrap">
        <header class="top">
            <div class="brand">
                <img src="{{ asset('images/logosc.png') }}" alt="ตราสัญลักษณ์คณะวิทยาศาสตร์ มหาวิทยาลัยขอนแก่น">
            </div>
            <div class="title-card">
                <p class="eyebrow">คณะวิทยาศาสตร์ มหาวิทยาลัยขอนแก่น</p>
                <h1>รายงานประเมินประสิทธิภาพการใช้งานระบบสารสนเทศ</h1>
            </div>
            <form class="year-card" method="get" action="{{ route('report') }}">
                <label for="year">ปี</label>
                <select id="year" name="year" onchange="this.form.submit()">
                    @forelse ($years as $item)
                        <option value="{{ $item }}" @selected((string) $item === (string) $year)>
                            {{ $item }} (พ.ศ. {{ (int) $item + 543 }})
                        </option>
                    @empty
                        <option value="">ไม่มีข้อมูล</option>
                    @endforelse
                </select>
            </form>
        </header>

        <section class="kpis" aria-label="สรุปผลประเมิน">
            <article class="kpi">
                <span>จำนวนครั้งการประเมิน</span>
                <strong id="kpi-total">{{ number_format($total) }}</strong>
                <em id="kpi-note">เฉพาะแบบที่ส่งแล้ว</em>
            </article>
            <article class="kpi">
                <span>ค่าเฉลี่ยรวม</span>
                <strong id="kpi-avg">{{ $overall['avg'] === null ? '—' : number_format($overall['avg'], 2) }}</strong>
                <em>คะแนนเต็ม 5</em>
            </article>
            <article class="kpi">
                <span>ร้อยละ</span>
                <strong id="kpi-pct">{{ $overall['percent'] === null ? '—' : number_format($overall['percent'], 2) }}</strong>
                <em>ค่าเฉลี่ยรวม ÷ 5 × 100</em>
            </article>
        </section>

        <section class="filterbar" aria-label="ตัวกรองคะแนน">
            <p class="scope" id="scopeText" aria-live="polite">คะแนนนี้คำนวณจากทุกประเภทผู้ประเมิน · ทุกหน่วยงาน · ทุกระบบ</p>
            <div class="group" data-group="people"><span>ประเภท</span><span class="slot"><em>ทั้งหมด</em></span></div>
            <div class="group" data-group="depts"><span>หน่วยงาน</span><span class="slot"><em>ทั้งหมด</em></span></div>
            <div class="group" data-group="apps"><span>ระบบ</span><span class="slot"><em>ทั้งหมด</em></span></div>
            <button type="button" id="clearAll" class="clear-btn" disabled>ล้างตัวกรอง</button>
        </section>

        <section class="grid">
            <article class="panel">
                <div class="panel-head">
                    <h2>ประเภทผู้ใช้งานระบบ</h2>
                    <button type="button" class="all-btn on" data-clear="people">ทั้งหมด</button>
                </div>
                <p class="hint">คลิกกราฟหรือรายการเพื่อกรองคะแนน เลือกได้มากกว่า 1 ประเภท</p>
                @if (count($people))
                    <div class="chart-split">
                        <div class="chart-box"><canvas id="peopleChart"></canvas></div>
                        <div id="peopleLegend" class="legend"></div>
                    </div>
                @else
                    <p class="empty">ยังไม่มีข้อมูลในปีนี้</p>
                @endif
            </article>
            <article class="panel">
                <div class="panel-head">
                    <h2>ประเด็นข้อคำถาม</h2>
                </div>
                <p class="hint">ค่าเฉลี่ยและร้อยละเปลี่ยนตามประเภท หน่วยงาน และระบบที่เลือก</p>
                @if (count($questions))
                    <table class="questions">
                        <thead>
                            <tr>
                                <th>ประเด็น</th>
                                <th>ค่าเฉลี่ย</th>
                                <th>ร้อยละ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($questions as $index => $question)
                                <tr>
                                    <td>
                                        <span class="q-label">{{ $index + 1 }}. {{ $question['label'] }}</span>
                                        <div class="meter"><span id="q-meter-{{ $index }}" style="width: {{ $question['percent'] ?? 0 }}%"></span></div>
                                    </td>
                                    <td class="num" id="q-avg-{{ $index }}">{{ $question['avg'] === null ? '—' : number_format($question['avg'], 2) }}</td>
                                    <td class="num" id="q-pct-{{ $index }}">{{ $question['percent'] === null ? '—' : number_format($question['percent'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="empty">ยังไม่มีข้อมูลในปีนี้</p>
                @endif
            </article>
        </section>

        <section class="grid">
            <article class="panel">
                <div class="panel-head">
                    <h2>หน่วยงาน</h2>
                    <button type="button" class="all-btn on" data-clear="depts">ทั้งหมด</button>
                </div>
                <p class="hint">คลิกเพื่อดูคะแนนของหน่วยงานนั้น เลือกได้มากกว่า 1 หน่วยงาน</p>
                @if (count($departments))
                    <div class="chart-split">
                        <div class="chart-box"><canvas id="deptChart"></canvas></div>
                        <div id="deptLegend" class="legend"></div>
                    </div>
                @else
                    <p class="empty">ยังไม่มีข้อมูลในปีนี้</p>
                @endif
            </article>
            <article class="panel">
                <div class="panel-head">
                    <h2>จำนวนผู้ประเมินระบบสารสนเทศ</h2>
                    <button type="button" class="all-btn on" data-clear="apps">ทั้งหมด</button>
                </div>
                <p class="hint">คลิกชื่อระบบเพื่อเลือกได้หลายระบบ คะแนนจะรวมเฉพาะระบบที่เลือก</p>
                @if (count($systems))
                    <div id="systemList" class="sys-list"></div>
                @else
                    <p class="empty">ยังไม่มีข้อมูลในปีนี้</p>
                @endif
            </article>
        </section>
        <p class="footnote" id="footnote">แสดงเฉพาะแบบประเมินที่ส่งแล้ว ของปีที่เลือก คลิกกราฟเพื่อกรองคะแนน และกดทั้งหมดเพื่อกลับไปดูทุกกลุ่ม</p>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
    <script>
        const palette = ['#e6a100', '#e07a3d', '#3d7ea6', '#c4526a', '#7c5cbf', '#2a9d8f', '#6b7c3a', '#4c6a8a', '#b08968', '#d36b8c', '#8d6e63', '#f0c14a'];
        const facts = @json($facts);
        const peopleSeed = @json($people);
        const departmentSeed = @json($departments);
        const systemSeed = @json($systems);
        const state = { people: new Set(), depts: new Set(), apps: new Set() };
        let peopleChart = null;
        let deptChart = null;
        let peopleRows = [];
        let departmentRows = [];
        let systemRows = [];

        const round = (value, digits) => {
            const p = 10 ** digits;
            return Math.round((value + Number.EPSILON) * p) / p;
        };
        const text = (value, digits) => value === null
            ? '—'
            : value.toLocaleString('th-TH', { minimumFractionDigits: digits, maximumFractionDigits: digits });
        const escapeHtml = (value) => String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;');
        const nameOf = (seed, id) => (seed.find(item => item.id === id) || {}).label || 'ไม่ระบุ';

        const passes = (row, ignore) => {
            if (ignore !== 'people' && state.people.size && !state.people.has(row.type)) return false;
            if (ignore !== 'depts' && state.depts.size && !state.depts.has(row.dept)) return false;
            if (ignore !== 'apps' && state.apps.size && !state.apps.has(row.app)) return false;
            return true;
        };

        const countsFor = (key, ignore) => {
            const counts = new Map();
            facts.forEach(row => {
                if (!passes(row, ignore)) return;
                const id = row[key];
                counts.set(id, (counts.get(id) || 0) + row.n);
            });
            return counts;
        };

        const rowsFor = (seed, counts, selected) => {
            const known = new Set(seed.map(item => item.id));
            const extras = [];
            counts.forEach((count, id) => {
                if (!known.has(id)) extras.push({ id, label: 'ไม่ระบุ' });
            });
            const list = seed.concat(extras);
            const total = [...counts.values()].reduce((sum, count) => sum + count, 0);
            return list.map((item, index) => {
                const count = counts.get(item.id) || 0;
                const active = selected.size > 0;
                return {
                    id: item.id,
                    label: item.label,
                    count,
                    percent: total > 0 ? round(count / total * 100, 1) : 0,
                    color: palette[index % palette.length],
                    picked: active && selected.has(item.id),
                    dim: active && !selected.has(item.id),
                };
            });
        };

        const scoreOf = (rows) => {
            let n = 0;
            let sumAll = 0;
            let nAll = 0;
            const sums = [0, 0, 0, 0];
            const counts = [0, 0, 0, 0];
            rows.forEach(row => {
                n += row.n;
                sumAll += row.sumAll;
                nAll += row.nAll;
                row.s.forEach((value, index) => {
                    sums[index] += value;
                    counts[index] += row.c[index];
                });
            });
            const overall = nAll ? sumAll / nAll : null;
            return {
                n,
                avg: overall === null ? null : round(overall, 2),
                percent: overall === null ? null : round(overall / 5 * 100, 2),
                questions: sums.map((sum, index) => {
                    const avg = counts[index] ? sum / counts[index] : null;
                    return {
                        avg: avg === null ? null : round(avg, 2),
                        percent: avg === null ? null : round(avg / 5 * 100, 2),
                    };
                }),
            };
        };

        const paintLegend = (targetId, rows, kind) => {
            const target = document.getElementById(targetId);
            if (!target) return;
            const shown = rows.filter(item => item.count > 0 || item.picked);
            if (!shown.length) {
                target.innerHTML = '<p class="empty">ไม่มีข้อมูลตามตัวกรอง</p>';
                return;
            }
            target.innerHTML = shown.map(item => `
                <button type="button" class="legend-btn${item.picked ? ' on' : ''}${item.dim ? ' dim' : ''}" data-filter="${kind}" data-id="${item.id}" aria-pressed="${item.picked ? 'true' : 'false'}">
                    <i class="swatch" style="background:${item.color}"></i>
                    <span>${escapeHtml(item.label)}</span>
                    <b>${item.count.toLocaleString('th-TH')} · ${text(item.percent, 1)}%</b>
                </button>
            `).join('');
        };

        const paintSlot = (kind, selected, seed) => {
            const slot = document.querySelector(`[data-group="${kind}"] .slot`);
            if (!slot) return;
            if (!selected.size) {
                slot.innerHTML = '<em>ทั้งหมด</em>';
                return;
            }
            slot.innerHTML = [...selected].map(id => `
                <button type="button" class="chip" data-filter="${kind}" data-id="${id}">
                    ${escapeHtml(nameOf(seed, id))} <span aria-hidden="true">×</span>
                </button>
            `).join('');
        };

        const phrase = (selected, seed, allText) => {
            if (!selected.size) return allText;
            return [...selected].map(id => nameOf(seed, id)).join(', ');
        };

        const doughnutData = (rows) => rows.filter(row => row.count > 0);

        const paintDoughnut = (current, canvasId, rows, kind) => {
            const canvas = document.getElementById(canvasId);
            if (!canvas) return current;
            const view = doughnutData(rows);
            canvas.parentElement.classList.toggle('is-empty', view.length === 0);
            const data = {
                labels: view.map(row => row.label),
                datasets: [{
                    data: view.map(row => row.count),
                    backgroundColor: view.map(row => row.dim ? row.color + '55' : row.color),
                    borderColor: view.map(row => row.picked ? '#3a2c0a' : '#ffffff'),
                    borderWidth: view.map(row => row.picked ? 3 : 2),
                    hoverOffset: 6,
                }],
            };
            if (!current) {
                current = new Chart(canvas, {
                    type: 'doughnut',
                    data,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '64%',
                        onClick(event, elements, chart) {
                            const row = (chart.$rows || [])[elements[0]?.index];
                            if (!row) return;
                            toggle(kind, row.id);
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => {
                                        const row = (ctx.chart.$rows || [])[ctx.dataIndex];
                                        return row ? ` ${row.count.toLocaleString('th-TH')} ครั้ง (${text(row.percent, 1)}%)` : '';
                                    },
                                },
                            },
                        },
                    },
                });
            } else {
                current.data.labels = data.labels;
                current.data.datasets[0].data = data.datasets[0].data;
                current.data.datasets[0].backgroundColor = data.datasets[0].backgroundColor;
                current.data.datasets[0].borderColor = data.datasets[0].borderColor;
                current.data.datasets[0].borderWidth = data.datasets[0].borderWidth;
                current.setActiveElements([]);
                if (current.tooltip) current.tooltip.setActiveElements([], { x: 0, y: 0 });
                current.update();
            }
            current.$rows = view;
            return current;
        };

        const paintSystems = (rows) => {
            const target = document.getElementById('systemList');
            if (!target) return;
            const visible = [...rows]
                .filter(row => row.count > 0 || row.picked)
                .sort((a, b) => b.count - a.count || a.label.localeCompare(b.label, 'th'));
            const max = Math.max(1, ...visible.map(row => row.count));
            if (!visible.length) {
                target.innerHTML = '<p class="empty">ไม่มีข้อมูลตามตัวกรอง</p>';
                return;
            }
            target.innerHTML = visible.map(row => `
                <button type="button" class="sys-row${row.picked ? ' on' : ''}${row.dim ? ' dim' : ''}" data-filter="apps" data-id="${row.id}" aria-pressed="${row.picked ? 'true' : 'false'}">
                    <i class="swatch" style="background:${row.color}"></i>
                    <span class="sys-name">${escapeHtml(row.label)}</span>
                    <span class="sys-meter" aria-hidden="true"><span style="width:${(row.count / max * 100).toFixed(1)}%;background:${row.color}"></span></span>
                    <b>${row.count.toLocaleString('th-TH')}</b>
                </button>
            `).join('');
        };

        const paintScores = (score) => {
            const total = document.getElementById('kpi-total');
            if (total) total.textContent = score.n.toLocaleString('th-TH');
            const avg = document.getElementById('kpi-avg');
            if (avg) avg.textContent = text(score.avg, 2);
            const pct = document.getElementById('kpi-pct');
            if (pct) pct.textContent = text(score.percent, 2);
            const note = document.getElementById('kpi-note');
            const filtering = state.people.size || state.depts.size || state.apps.size;
            if (note) note.textContent = filtering ? 'ตามตัวกรองที่เลือก' : 'เฉพาะแบบที่ส่งแล้ว';
            score.questions.forEach((question, index) => {
                const avgCell = document.getElementById('q-avg-' + index);
                const pctCell = document.getElementById('q-pct-' + index);
                const meter = document.getElementById('q-meter-' + index);
                if (avgCell) avgCell.textContent = text(question.avg, 2);
                if (pctCell) pctCell.textContent = text(question.percent, 2);
                if (meter) meter.style.width = (question.percent ?? 0) + '%';
            });
        };

        const render = () => {
            const matched = facts.filter(row => passes(row, null));
            peopleRows = rowsFor(peopleSeed, countsFor('type', 'people'), state.people);
            departmentRows = rowsFor(departmentSeed, countsFor('dept', 'depts'), state.depts);
            systemRows = rowsFor(systemSeed, countsFor('app', 'apps'), state.apps);
            paintScores(scoreOf(matched));
            paintLegend('peopleLegend', peopleRows, 'people');
            paintLegend('deptLegend', departmentRows, 'depts');
            peopleChart = paintDoughnut(peopleChart, 'peopleChart', peopleRows, 'people');
            deptChart = paintDoughnut(deptChart, 'deptChart', departmentRows, 'depts');
            paintSystems(systemRows);
            paintSlot('people', state.people, peopleSeed);
            paintSlot('depts', state.depts, departmentSeed);
            paintSlot('apps', state.apps, systemSeed);
            document.querySelectorAll('[data-clear]').forEach(button => {
                button.classList.toggle('on', state[button.dataset.clear].size === 0);
            });
            const clearAll = document.getElementById('clearAll');
            if (clearAll) clearAll.disabled = !(state.people.size || state.depts.size || state.apps.size);
            const scope = document.getElementById('scopeText');
            if (scope) {
                scope.textContent = 'คะแนนนี้คำนวณจาก ' + [
                    phrase(state.people, peopleSeed, 'ทุกประเภทผู้ประเมิน'),
                    phrase(state.depts, departmentSeed, 'ทุกหน่วยงาน'),
                    phrase(state.apps, systemSeed, 'ทุกระบบ'),
                ].join(' · ');
            }
        };

        const toggle = (kind, id) => {
            const selected = state[kind];
            if (!selected) return;
            if (selected.has(id)) selected.delete(id);
            else selected.add(id);
            render();
        };

        document.querySelector('main').addEventListener('click', (event) => {
            if (event.target.closest('#clearAll')) {
                state.people.clear();
                state.depts.clear();
                state.apps.clear();
                render();
                return;
            }
            const clear = event.target.closest('[data-clear]');
            if (clear) {
                state[clear.dataset.clear].clear();
                render();
                return;
            }
            const item = event.target.closest('[data-filter]');
            if (!item) return;
            toggle(item.dataset.filter, item.dataset.id);
        });

        if (facts.length) render();
    </script>
</body>
</html>
