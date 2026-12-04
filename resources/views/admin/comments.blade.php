@extends('layouts.admin')
@section('title', 'ข้อคิดเห็นเพิ่มเติม')
@section('content')
    <style>
        .back { display: inline-block; margin-bottom: 12px; }
        .years { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
        .year-pick {
            display: block; min-width: 148px; text-decoration: none; color: var(--ink);
            background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 10px 12px;
        }
        .year-pick strong { display: block; font-size: 16px; }
        .year-pick span { color: var(--muted); font-size: 13px; }
        .year-pick.on { background: #ffc107; border-color: transparent; }
        .year-pick.on span { color: #6a5010; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 14px; }
        .stat { background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 12px 14px; }
        .stat b { display: block; font-size: 28px; line-height: 1.1; color: #8a5a00; }
        .stat span { color: var(--muted); font-size: 13px; }
        .compare { display: grid; gap: 8px; }
        .sys {
            display: grid; grid-template-columns: minmax(160px, 1.2fr) minmax(80px, 1fr) auto auto;
            gap: 10px; align-items: center; width: 100%; text-align: left;
            border: 1px solid transparent; background: #fffdf8; border-radius: 14px; padding: 8px 10px;
            font: inherit; color: inherit; cursor: pointer;
        }
        .sys:hover, .sys.on { background: #fff6d2; border-color: #e6c25a; }
        .sys .name { font-weight: 600; }
        .meter { height: 8px; background: #f6edcc; border-radius: 99px; overflow: hidden; }
        .meter i { display: block; height: 100%; background: #e6a100; border-radius: inherit; }
        .sys b { min-width: 1.6em; text-align: right; }
        .tag { border-radius: 999px; padding: 3px 8px; font-size: 12px; font-style: normal; white-space: nowrap; }
        .tag.many { background: #ffe07a; color: #6a5010; }
        .tag.mid { background: #fff4cc; color: #7b6840; }
        .tag.few { background: #e7f1f8; color: #24556f; }
        .tag.none { background: #f4f0e8; color: #9a8b74; }
        .list-head { display: flex; justify-content: space-between; gap: 12px; align-items: center; margin-bottom: 12px; }
        .list-head h2 { margin: 0; }
        .comments { display: grid; gap: 14px; }
        .group { border: 1px solid #f6edcc; border-radius: 16px; overflow: hidden; background: #fff; }
        .group h3 {
            margin: 0; padding: 12px 14px; background: #fff4cc; font-size: 16px;
            display: flex; justify-content: space-between; gap: 8px; align-items: center;
        }
        .group h3 span { color: var(--muted); font-size: 13px; font-weight: 500; }
        .group ol { list-style: none; margin: 0; padding: 0; }
        .group li {
            display: grid; grid-template-columns: 36px minmax(0, 1fr); gap: 2px 10px;
            padding: 12px 14px; border-top: 1px solid #f6edcc;
        }
        .no {
            grid-row: span 2; width: 32px; height: 32px; border-radius: 50%;
            background: #ffc107; display: grid; place-items: center; font-weight: 600;
        }
        .when { color: var(--muted); font-size: 13px; }
        .group li p { margin: 0; line-height: 1.65; white-space: pre-wrap; }
        .legend { display: flex; flex-wrap: wrap; gap: 8px; margin: 0 0 10px; color: var(--muted); font-size: 13px; }
        @media (max-width: 800px) {
            .stats, .sys { display: block; }
            .sys .meter, .sys b, .tag { margin-top: 6px; }
            .list-head, .group li { display: block; }
            .no { display: inline-grid; margin-bottom: 6px; }
        }
    </style>

    <a class="btn ghost back" href="{{ route('admin.apps.index') }}">กลับหน้ารายการระบบ</a>
    <section class="card">
        <h2>ข้อคิดเห็นเพิ่มเติม</h2>
        <p class="meta">เลือกปีที่มีข้อมูลในระบบ ปีใหม่จะเพิ่มให้อัตโนมัติเมื่อมีการประเมินในปีนั้น</p>
        <div class="years">
            @forelse ($years as $item)
                <a class="year-pick {{ (string) $item === (string) $year ? 'on' : '' }}" href="{{ route('admin.comments', ['year' => $item]) }}">
                    <strong>พ.ศ. {{ (int) $item + 543 }}</strong>
                    <span>{{ number_format((int) ($yearTotals[$item] ?? 0)) }} ข้อเสนอแนะ</span>
                </a>
            @empty
                <p class="meta">ยังไม่มีแบบประเมินที่ส่งแล้ว</p>
            @endforelse
        </div>
    </section>

    @if ($year)
        <section class="stats" aria-label="สรุปข้อเสนอแนะ">
            <article class="stat"><b>{{ number_format($items->count()) }}</b><span>ข้อเสนอแนะในปี พ.ศ. {{ (int) $year + 543 }}</span></article>
            <article class="stat"><b>{{ number_format($withComments) }}</b><span>ระบบที่มีข้อเสนอแนะ</span></article>
            <article class="stat"><b>{{ number_format($withoutComments) }}</b><span>ระบบที่ไม่มีข้อเสนอแนะ</span></article>
        </section>

        <section class="card">
            <h2>เปรียบเทียบตามระบบ</h2>
            <p class="legend">
                <i class="tag many">มาก</i> สูงสุดของปีนี้
                <i class="tag mid">ปานกลาง</i>
                <i class="tag few">น้อย</i>
                <i class="tag none">ไม่มี</i>
            </p>
            <div class="compare" id="systems">
                <button type="button" class="sys on" data-app="">
                    <span class="name">ทุกระบบ</span>
                    <span class="meter"><i style="width:100%"></i></span>
                    <b>{{ number_format($items->count()) }}</b>
                    <em class="tag mid">ทั้งหมด</em>
                </button>
                @foreach ($systems as $system)
                    <button type="button" class="sys" data-app="{{ $system['id'] }}">
                        <span class="name">{{ $system['name'] }}</span>
                        <span class="meter"><i style="width:{{ $system['width'] }}%"></i></span>
                        <b>{{ number_format($system['comments']) }}</b>
                        <em class="tag {{ $system['level'] }}">
                            @if ($system['level'] === 'many') มาก
                            @elseif ($system['level'] === 'mid') ปานกลาง
                            @elseif ($system['level'] === 'few') น้อย
                            @else ไม่มี
                            @endif
                        </em>
                    </button>
                @endforeach
            </div>
        </section>

        <section class="card">
            <div class="list-head">
                <h2>รายการข้อเสนอแนะ</h2>
                <a class="btn" id="export" href="{{ route('admin.comments.export', ['year' => $year]) }}">ส่งออกเป็น Word</a>
            </div>
            <p class="meta">ชื่อระบบแสดงครั้งเดียว รายการข้างในเรียงวันที่ล่าสุดไว้ก่อน และมีลำดับ 1, 2, 3</p>
            <div class="search">
                <label for="find">ค้นหา</label>
                <input id="find" type="search" placeholder="พิมพ์บางคำของข้อเสนอแนะหรือชื่อระบบ" autocomplete="off">
            </div>
            <div class="comments" id="list">
                @foreach ($groups as $group)
                    <section class="group" data-app="{{ $group['id'] }}">
                        <h3>{{ $group['name'] }} <span class="count">{{ count($group['items']) }} รายการ</span></h3>
                        <ol>
                            @foreach ($group['items'] as $index => $item)
                                <li data-text="{{ mb_strtolower($group['name'].' '.$item['comment']) }}">
                                    <span class="no">{{ $index + 1 }}</span>
                                    <span class="when">ประเมินวันที่ {{ $item['date'] }}</span>
                                    <p>{{ $item['comment'] }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </section>
                @endforeach
            </div>
            <p id="none" class="meta" hidden>ไม่พบข้อเสนอแนะตามที่เลือก</p>
        </section>
    @endif

    <script>
        const buttons = [...document.querySelectorAll('#systems .sys')];
        const groups = [...document.querySelectorAll('#list .group')];
        const find = document.getElementById('find');
        const none = document.getElementById('none');
        const exportLink = document.getElementById('export');
        const exportAll = exportLink ? exportLink.href : '';
        let app = '';

        const apply = () => {
            const query = (find?.value || '').trim().toLowerCase();
            let shown = 0;
            groups.forEach((group) => {
                const matchApp = app === '' || group.dataset.app === app;
                let number = 0;
                let visible = 0;
                group.querySelectorAll('li').forEach((item) => {
                    const matchText = query === '' || item.dataset.text.includes(query);
                    const keep = matchApp && matchText;
                    item.hidden = !keep;
                    if (keep) {
                        number += 1;
                        visible += 1;
                        shown += 1;
                        const badge = item.querySelector('.no');
                        if (badge) badge.textContent = String(number);
                    }
                });
                group.hidden = visible === 0;
                const count = group.querySelector('.count');
                if (count) count.textContent = visible + ' รายการ';
            });
            if (exportLink) {
                const url = new URL(exportAll, window.location.origin);
                if (app) url.searchParams.set('app', app);
                exportLink.href = url.toString();
                exportLink.textContent = app ? 'ส่งออก Word เฉพาะระบบนี้' : 'ส่งออกเป็น Word';
            }
            if (none) {
                none.hidden = shown > 0 || groups.length === 0;
                none.textContent = app !== '' && query === ''
                    ? 'ระบบนี้ไม่มีข้อเสนอแนะในปีที่เลือก'
                    : 'ไม่พบข้อเสนอแนะตามที่เลือก';
            }
        };

        buttons.forEach((button) => {
            button.addEventListener('click', () => {
                app = button.dataset.app;
                buttons.forEach((item) => item.classList.toggle('on', item === button));
                apply();
                document.getElementById('list')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });
        });
        find?.addEventListener('input', apply);
    </script>
@endsection
