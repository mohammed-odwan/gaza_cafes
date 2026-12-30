@extends('layouts.app')

@section('title', 'دخول مدير النظام | كافيهات غزة')

@section('content')
    <div class="max-w-md mx-auto px-4 py-14">
        <div class="panel-warm text-center relative overflow-hidden">
            <div class="absolute top-0 inset-x-0 h-2" style="background: linear-gradient(90deg, var(--espresso), var(--caramel));"></div>
            <div class="w-16 h-16 mx-auto rounded-2xl flex items-center justify-center text-3xl mb-4 mt-2 shadow-lg" style="background: linear-gradient(135deg, var(--espresso), var(--caramel)); color: #fff;">
                🔐
            </div>
            <h2 class="text-2xl font-extrabold mb-1" style="color: var(--espresso);">دخول مدير النظام</h2>
            <p class="text-sm mb-6" style="color: var(--text-muted);">لوحة تحكم كاملة لإدارة المناطق والكافيهات</p>

            <form method="POST" action="{{ route('admin.login.submit') }}" class="text-right space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-bold mb-1">اسم المستخدم</label>
                    <input type="text" name="username" value="{{ old('username') }}" required placeholder="admin" class="input-warm">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">كلمة المرور</label>
                    <input type="password" name="password" required placeholder="••••••" class="input-warm">
                </div>
                <label class="flex items-center gap-2 text-xs font-bold text-[#7a6456] cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 accent-amber-700">
                    <span>تذكرني على هذا الجهاز</span>
                </label>
                <button type="submit" class="btn-espresso w-full py-3 text-base">تسجيل الدخول إلى لوحة المدير</button>
            </form>
        </div>
    </div>
@endsection