<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สมัครสมาชิก</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>
<div class="container">
    <div class="register-box">
        <h2>ลงทะเบียน</h2>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <input type="email" name="email" placeholder="อีเมล" required>
            <input type="text" name="name" placeholder="ชื่อผู้ใช้" required>
            <input type="password" name="password" placeholder="รหัสผ่าน(อย่างน้อย8ตัว)" required>
            <input type="password" name="password_confirmation" placeholder="ยืนยันรหัสผ่าน" required>

            <button type="submit" class="register-btn">ยืนยันการลงทะเบียน</button>
            <button type="button" class="cancel-btn" onclick="window.location='{{ route('login') }}'">ยกเลิกการลงทะเบียน</button>
        </form>
    </div>
</div>
</body>
</html>
