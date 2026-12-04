@extends('layouts.admin')
@section('title', 'กำหนดสิทธิ์ผู้ใช้งาน')
@section('content')
    <section class="card">
        <div class="row">
            <h2>กำหนดสิทธิ์ผู้ใช้งาน</h2>
            <a class="btn ghost" href="{{ route('admin.apps.index') }}">กลับหน้าระบบ</a>
        </div>
        <p class="meta">กำหนดอีเมล Google ที่เข้าหน้าผู้ดูแลได้</p>
        <form method="post" action="{{ route('admin.admins.store') }}">
            @csrf
            <div class="codes">
                <div>
                    <label for="email">อีเมล</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required>
                    @error('email') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="name">ชื่อ</label>
                    <input id="name" name="name" value="{{ old('name') }}">
                </div>
            </div>
            <div style="margin-top:12px"><button type="submit">เพิ่มผู้ดูแล</button></div>
        </form>
        <div class="apps" style="margin-top:14px">
            @foreach ($admins as $admin)
                <div class="row">
                    <div>{{ $admin->name }} <span class="meta">{{ $admin->email }}</span></div>
                    <form method="post" action="{{ route('admin.admins.destroy', $admin) }}" onsubmit="return confirm('ลบสิทธิ์นี้หรือไม่')">
                        @csrf @method('DELETE')
                        <button class="danger" type="submit">ลบ</button>
                    </form>
                </div>
            @endforeach
        </div>
    </section>
@endsection
