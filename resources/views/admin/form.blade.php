@extends('layouts.admin')
@section('title', $application->exists ? 'แก้ไขระบบ' : 'เพิ่มระบบ')
@section('content')
    <section class="card">
        <h2>{{ $application->exists ? 'แก้ไขระบบ' : 'เพิ่มระบบ' }}</h2>
        <form method="post" action="{{ $application->exists ? route('admin.apps.update', $application) : route('admin.apps.store') }}">
            @csrf
            @if ($application->exists) @method('PUT') @endif
            <label for="nameapps">ชื่อระบบ</label>
            <input id="nameapps" name="nameapps" value="{{ old('nameapps', $application->nameapps) }}" required>
            @error('nameapps') <div class="error">{{ $message }}</div> @enderror

            <label for="URL">URL ของระบบหลังส่งแบบประเมิน</label>
            <input id="URL" name="URL" value="{{ old('URL', $application->URL) }}" placeholder="https://example.com" required>
            @error('URL') <div class="error">{{ $message }}</div> @enderror

            <label for="satatus">สถานะ</label>
            <select id="satatus" name="satatus">
                <option value="0" @selected((string) old('satatus', $application->satatus) === '0')>เปิดใช้งาน</option>
                <option value="1" @selected((string) old('satatus', $application->satatus) === '1')>ปิดใช้งาน</option>
            </select>
            @error('satatus') <div class="error">{{ $message }}</div> @enderror

            <div class="actions" style="margin-top:16px">
                <button type="submit">บันทึก</button>
                <a class="btn ghost" href="{{ route('admin.apps.index') }}">กลับ</a>
            </div>
        </form>
    </section>
@endsection
