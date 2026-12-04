@extends('layouts.admin')
@section('title', 'ระบบที่เปิดให้ประเมิน')
@section('content')
    <nav class="toolbar" aria-label="เมนูหลัก">
        <a class="tool" href="{{ route('admin.admins.index') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1"/><circle cx="9.5" cy="7.5" r="3"/><path d="M19 8v6M16 11h6"/></svg>
            กำหนดสิทธิ์ผู้ใช้งาน
        </a>
        <a class="tool" href="{{ route('report') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19V5M4 19h16"/><path d="M8 15v-4M12 15V8M16 15v-6"/></svg>
            Dashboard
        </a>
        <a class="tool" href="{{ route('admin.comments') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 16.5V19l3.2-1.6A8 8 0 1 0 6 16.5z"/><path d="M8.5 10h7M8.5 13h4"/></svg>
            ข้อคิดเห็นเพิ่มเติม
        </a>
        <a class="tool primary" href="{{ route('admin.apps.create') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M5 12h14"/></svg>
            เพิ่มระบบที่ต้องการประเมิน
        </a>
    </nav>

    <section class="card">
        <h2>รายการระบบ</h2>
        <div class="search">
            <label for="search">ค้นหาระบบ</label>
            <input id="search" type="search" placeholder="พิมพ์ชื่อระบบบางส่วน" autocomplete="off">
        </div>
        <div class="table-wrap">
            <table class="systems">
                <thead>
                    <tr>
                        <th class="order">ลำดับ</th>
                        <th>ชื่อระบบ</th>
                        <th>สถานะ</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        @php $open = (int) $application->satatus === 0; @endphp
                        <tr data-name="{{ $application->nameapps }}">
                            <td class="order">{{ $application->id_apps }}</td>
                            <td>{{ $application->nameapps }}</td>
                            <td>
                                <form class="status-form" method="post" action="{{ route('admin.apps.toggle', $application) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="status-btn {{ $open ? '' : 'off' }}" type="submit" aria-label="{{ $open ? 'เปิดใช้งาน กดเพื่อปิด' : 'ปิดใช้งาน กดเพื่อเปิด' }}" title="{{ $open ? 'เปิดใช้งาน' : 'ปิดใช้งาน' }}">
                                        @if ($open)
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"/><path d="M8.5 12.5l2.2 2.2 4.8-5.2"/></svg>
                                        @else
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"/><path d="M8 12h8"/></svg>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a class="detail" href="{{ route('admin.apps.edit', $application) }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 20h4l10.5-10.5a2.1 2.1 0 0 0-3-3L5 17v3z"/><path d="M13.5 6.5l3 3"/></svg>
                                        แก้ไข
                                    </a>
                                    <a class="detail" href="{{ route('admin.apps.show', $application) }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"/><circle cx="12" cy="12" r="2.5"/></svg>
                                        ดูรายละเอียด
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">ยังไม่มีระบบ</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p id="no-match" class="meta">ไม่พบระบบที่ตรงกับคำค้น</p>
    </section>
    <script>
        const search = document.getElementById('search');
        const rows = [...document.querySelectorAll('table.systems tbody tr[data-name]')];
        const empty = document.getElementById('no-match');
        search.addEventListener('input', () => {
            const query = search.value.trim().toLowerCase();
            let found = 0;
            rows.forEach((row) => {
                const match = row.dataset.name.toLowerCase().includes(query);
                row.hidden = !match;
                if (match) found += 1;
            });
            empty.style.display = rows.length && found === 0 ? 'block' : 'none';
        });
    </script>
@endsection
