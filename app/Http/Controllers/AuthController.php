<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // تسجيل مستخدم جديد
   public function register(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:6|confirmed',
        'phone' => 'nullable|string|max:20',
        'location' => 'nullable|string|max:255',
        'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // رفع صورة Avatar إذا تم تحميلها
    $avatarPath = null;
    if ($request->hasFile('avatar')) {
        $avatarPath = $request->file('avatar')->store('avatars', 'public');
    }

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'phone' => $validated['phone'] ?? null,
        'location' => $validated['location'] ?? null,
        'avatar' => $avatarPath,
    ]);

    return redirect()->route('login')->with('success', 'Account created successfully. Please login.');
}

    // تسجيل الدخول
public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (!Auth::attempt($credentials)) {
        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    // تسجيل دخول ناجح
    $request->session()->regenerate(); // مهم لأمان الجلسة

    return redirect()->route('products.index'); // يروح للصفحة الرئيسية للمنتجات
}

    // تسجيل الخروج
    public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
}

    // عرض البروفايل
    public function profile()
    {
        return response()->json(Auth::user());
    }

    // تحديث البروفايل
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $user->update($request->only('name', 'phone', 'location', 'avatar'));
        return response()->json($user);
    }
    public function showLoginForm()
    {
        return view('auth.login');
    }

public function showRegisterForm()
    {
        return view('auth.register');
    }

}
