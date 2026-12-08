@extends('layouts.admin')
@section('title', $application->nameapps)
@section('content')
    <section class="card">
        <h2>{{ $application->nameapps }}</h2>
        <p class="meta">
            รหัส {{ $application->id_apps }}
            · {{ (int) $application->satatus === 0 ? 'เปิดใช้งาน' : 'ปิดใช้งาน' }}
            · หลังส่งแบบประเมินจะกลับไปที่ {{ $application->URL }}
        </p>
        <div class="actions" style="margin-bottom:14px">
            <a class="btn ghost" href="{{ route('admin.apps.index') }}">กลับไปรายชื่อระบบ</a>
            <a class="btn ghost" href="{{ $link['test'] }}" target="_blank" rel="noopener">ทดสอบประเมิน</a>
            <a class="btn ghost" href="{{ route('admin.apps.edit', $application) }}">แก้ไข</a>
            <form method="post" action="{{ route('admin.apps.destroy', $application) }}" onsubmit="return confirm('ลบระบบนี้หรือไม่')">
                @csrf @method('DELETE')
                <button class="danger" type="submit">ลบ</button>
            </form>
        </div>
        <p class="meta">วางโค้ดในระบบอื่นได้เมื่อไฟล์ <code>scisurvey.php</code> อยู่ที่พาธในโค้ด เปลี่ยนเฉพาะ <code>$user</code> ผู้ใช้จะถูกส่งมาที่ https://ita.sc.kku.ac.th ตามรหัสระบบนี้ ปุ่มทดสอบประเมินใช้ผู้ใช้ demo</p>
        <div class="codes">
            <div>
                <label>โค้ดหน้าแรกหลังเข้าสู่ระบบ ยังไม่เปิดแบบประเมินในการใช้งานครั้งแรกของปี</label>
                <textarea class="code" readonly>{{ $link['code_before'] }}</textarea>
                <button type="button" data-copy>คัดลอกโค้ดหลังเข้าสู่ระบบ</button>
            </div>
            <div>
                <label>โค้ดเมื่อใช้งานเสร็จ จึงเปิดแบบประเมิน</label>
                <textarea class="code" readonly>{{ $link['code_after'] }}</textarea>
                <button type="button" data-copy>คัดลอกโค้ดเมื่อใช้งานเสร็จ</button>
            </div>
        </div>
    </section>
@endsection
