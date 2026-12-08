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
        <p><strong>ก่อนนำโค้ดไปใช้</strong> คัดลอกไฟล์ <code>public/scisurvey.php</code> ไปไว้โฟลเดอร์เดียวกับหน้าแรกของระบบ {{ $application->nameapps }} แล้ววางโค้ดด้านล่างหลังได้ชื่อผู้ใช้แล้ว และก่อนแสดงผลหน้าเว็บ เปลี่ยนเฉพาะ <code>$user</code> ให้เป็นชื่อผู้ใช้ของระบบนั้น</p>
        <p class="meta">แบบลิงก์ตรงใช้เมื่อไม่คัดลอกไฟล์ ทั้งสองแบบส่งผู้ใช้ไปที่เดียวกันบน https://ita.sc.kku.ac.th ตามรหัสระบบนี้ ปุ่มทดสอบประเมินใช้ผู้ใช้ demo</p>
        <div class="codes">
            <div>
                <label>โค้ดหน้าแรกหลังเข้าสู่ระบบ ยังไม่เปิดแบบประเมินในการใช้งานครั้งแรกของปี</label>
                <div class="snippet">
                    <p class="meta">แบบสั้น เรียกไฟล์</p>
                    <textarea class="code" readonly>{{ $link['code_before'] }}</textarea>
                    <button type="button" data-copy>คัดลอกแบบเรียกไฟล์ หลังเข้าสู่ระบบ</button>
                </div>
                <div class="snippet">
                    <p class="meta">แบบลิงก์ตรง ขึ้นต้นด้วย https://ita.sc.kku.ac.th ไปที่เดียวกัน</p>
                    <textarea class="code" readonly>{{ $link['url_before'] }}</textarea>
                    <button type="button" data-copy>คัดลอกแบบลิงก์ หลังเข้าสู่ระบบ</button>
                </div>
            </div>
            <div>
                <label>โค้ดเมื่อใช้งานเสร็จ จึงเปิดแบบประเมิน</label>
                <div class="snippet">
                    <p class="meta">แบบสั้น เรียกไฟล์</p>
                    <textarea class="code" readonly>{{ $link['code_after'] }}</textarea>
                    <button type="button" data-copy>คัดลอกแบบเรียกไฟล์ เมื่อใช้งานเสร็จ</button>
                </div>
                <div class="snippet">
                    <p class="meta">แบบลิงก์ตรง ขึ้นต้นด้วย https://ita.sc.kku.ac.th ไปที่เดียวกัน</p>
                    <textarea class="code" readonly>{{ $link['url_after'] }}</textarea>
                    <button type="button" data-copy>คัดลอกแบบลิงก์ เมื่อใช้งานเสร็จ</button>
                </div>
            </div>
        </div>
    </section>
@endsection
