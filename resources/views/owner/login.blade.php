@extends('layouts.app')

@section('title', 'بوابة صاحب الكافيه | كافيهات غزة')

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-10">
        <div class="panel-warm">
            <div class="flex p-1.5 rounded-2xl mb-6 gap-1.5" style="background: var(--cream-dark); border: 1px solid var(--border-warm);">
                <button type="button" id="tabBtnLogin" class="tab-btn active" onclick="switchOwnerTab('login')">🔑 دخول صاحب الكافيه</button>
                <button type="button" id="tabBtnRegister" class="tab-btn" onclick="switchOwnerTab('register')">🏪 تسجيل كافيه جديد</button>
            </div>

            <!-- نموذج تسجيل الدخول -->
            <div id="ownerLoginTab">
                <div class="text-center mb-5">
                    <h2 class="text-2xl font-extrabold" style="color: var(--espresso);">دخول إلى لوحة كافيهك</h2>
                    <p class="text-sm mt-1" style="color: var(--text-muted);">استخدم اسم المستخدم وكلمة المرور المسجلين عند إضافة الكافيه</p>
                </div>

                <form method="POST" action="{{ route('owner.login.submit') }}" class="space-y-4 max-w-md mx-auto">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold mb-1">اسم المستخدم</label>
                        <input type="text" name="username" value="{{ old('username') }}" required placeholder="barista1" class="input-warm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">كلمة المرور</label>
                        <input type="password" name="password" required placeholder="••••••" class="input-warm">
                    </div>
                    <button type="submit" class="btn-espresso w-full py-3 text-base">تسجيل الدخول</button>
                </form>
            </div>

            <!-- نموذج تسجيل كافيه جديد -->
            <div id="ownerRegisterTab" class="hidden">
                <div class="text-center mb-5">
                    <h2 class="text-2xl font-extrabold" style="color: var(--espresso);">تسجيل كافيه جديد</h2>
                    <p class="text-sm mt-1" style="color: var(--text-muted);">أنشئ حساباً لكافيهك وأرسل بياناته لمراجعة مدير النظام</p>
                </div>

                <form method="POST" action="{{ route('owner.register') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl" style="background: var(--cream); border: 1px solid var(--border-warm);">
                        <div>
                            <label class="block text-sm font-bold mb-1">اسم المستخدم للدخول لاحقاً *</label>
                            <input type="text" name="username" value="{{ old('username') }}" required placeholder="مثال: mycafe2026" class="input-warm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">كلمة المرور *</label>
                            <input type="password" name="password" required placeholder="••••••" class="input-warm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold mb-1">اسم الكافيه *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="مثال: كافيه روتانا" class="input-warm">
                        </div>
                                           <div>
                        <label class="block text-sm font-bold mb-1">المدينة *</label>
                        <input type="text" name="city" value="{{ old('city') }}" required placeholder="مثال: خانيونس" class="input-warm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">الحي (اختياري)</label>
                        <input type="text" name="neighborhood" value="{{ old('neighborhood') }}" placeholder="مثال: وسط البلد" class="input-warm">
                    </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">الشارع *</label>
                            <input type="text" name="street" value="{{ old('street') }}" required placeholder="مثال: شارع الجلاء" class="input-warm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">أقرب معلم *</label>
                            <input type="text" name="landmark" value="{{ old('landmark') }}" required placeholder="مثال: قرب مفترق السرايا" class="input-warm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">مصدر الكهرباء *</label>
                            <select name="power_source" required class="input-warm">
                                <option value="solar">ألواح طاقة شمسية</option>
                                <option value="generator">ماتور</option>
                                <option value="both">طاقة + ماتور</option>
                                <option value="none">لا يوجد</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">ساعات توفر الكهرباء *</label>
                            <input type="text" name="power_hours" value="{{ old('power_hours') }}" required placeholder="8 ص - 10 م" class="input-warm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">رقم الواتساب</label>
                            <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" placeholder="970590000000" class="input-warm">
                        </div>
                        <div class="flex items-end">
                            <label class="flex items-center gap-2.5 w-full p-2.5 rounded-xl cursor-pointer border border-[#e5d8c8] bg-[#faf6f0] font-bold text-sm">
                                <input type="checkbox" name="has_private_rooms" value="1" class="w-4 h-4 accent-amber-700">
                                <span>🚪 يوجد غرف فردية مغلقة</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-1">صورة الكافيه (اختياري)</label>
                        <input type="file" name="image" accept="image/*" class="input-warm">
                    </div>

                    <div class="p-4 rounded-2xl border border-[#e5d8c8] bg-[#faf6f0]">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <label class="font-extrabold text-sm">🌐 باقات وسرعات الإنترنت</label>
                            <button type="button" class="btn-outline-warm text-xs" onclick="addPlanRow('regPlansBox')">+ إضافة باقة</button>
                        </div>
                        <div id="regPlansBox" class="space-y-2.5"></div>
                    </div>

                    <button type="submit" class="btn-caramel w-full py-3 text-base">🚀 تسجيل الكافيه وإرساله للمراجعة</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let regPlanIdx = 0;
        function switchOwnerTab(tab) {
            const isLogin = tab === 'login';
            document.getElementById('ownerLoginTab').classList.toggle('hidden', !isLogin);
            document.getElementById('ownerRegisterTab').classList.toggle('hidden', isLogin);
            document.getElementById('tabBtnLogin').classList.toggle('active', isLogin);
            document.getElementById('tabBtnRegister').classList.toggle('active', !isLogin);
            if (!isLogin && document.getElementById('regPlansBox').children.length === 0) {
                addPlanRow('regPlansBox');
            }
        }
        function addPlanRow(containerId) {
            const box = document.getElementById(containerId);
            const i = regPlanIdx++;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 items-center';
            row.innerHTML = `
                <input type="text" name="plans[${i}][speed_label]" placeholder="السرعة (مثال: 10 ميجا)" class="input-warm sm:col-span-5">
                <input type="number" step="0.5" min="0" name="plans[${i}][price]" placeholder="السعر (₪)" class="input-warm sm:col-span-3">
                <input type="text" name="plans[${i}][duration]" value="للساعة" placeholder="المدة" class="input-warm sm:col-span-3">
                <button type="button" onclick="this.parentElement.remove()" class="sm:col-span-1 py-2 rounded-xl bg-red-50 text-red-700 font-extrabold border border-red-200 cursor-pointer">&times;</button>
            `;
            box.appendChild(row);
        }
    </script>
@endsection