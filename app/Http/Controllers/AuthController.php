<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // แสดงหน้า login
    public function showLoginForm()
    {
        return view('login');
    }

    // แสดงหน้า register
    public function showRegisterForm()
    {
        return view('register');
    }

    // สมัครสมาชิก
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        

        User::create([
            'name'     => $request->name,   // ✅ ต้องใช้ name ไม่ใช่ username
            'email'    => $request->email,
            'password' => Hash::make($request->password), // ✅ ใช้ Hash::make ดีกว่า bcrypt()
        ]);

            return redirect()->route('login')->with('success', 'สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ');
    }

    // เข้าสู่ระบบ
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

            if (Auth::attempt($credentials)) {
                return redirect()->route('dashboard');
            }
            return back()->with('error', 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง');
    }
}