<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
<div class="container">
    <div class="login-box">
        <h2>เข้าสู่ระบบ</h2>

        @if(session('error'))
            <p style="color:red;">{{ session('error') }}</p>
        @endif

        @if(session('success'))
            <p style="color:green;">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <input type="email" name="email" placeholder="อีเมล" required>
            <input type="password" name="password" placeholder="รหัสผ่าน" required>
            <button type="submit" class="login-btn">เข้าสู่ระบบ</button>
        </form>

        <p>ยังไม่มีบัญชี ? <a href="{{ route('register') }}">ลงทะเบียน</a></p>
    </div>
</div>
</body>
</html>
