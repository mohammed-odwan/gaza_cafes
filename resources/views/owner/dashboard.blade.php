@extends('layouts.app')

@section('title', 'لوحة إدارة كافيهك | كافيهات غزة')

@section('content')
    <main class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div>
                <h2 class="text-2xl font-extrabold" style="color: var(--espresso);">🏪 لوحة إدارة كافيهك</h2>
                <p class="text-sm mt-0.5" style="color: var(--text-muted);">
                    مسجّل الدخول باسم: <strong style="color: var(--caramel);">{{ auth()->user()->username }}</strong>
                </p>
            </div>
            <form method="POST" action="{{ route('owner.logout') }}">
                @csrf
                <button type="submit" class="px-4 py-2.5 rounded-xl font-bold text-sm text-white bg-red-700 hover:bg-red-800 cursor-pointer">
                    🚪 تسجيل الخروج
                </button>
            </form>
        </div>

        @if($cafe)
            <!-- شريط حالة الكافيه -->
            <div class="mb-5">
                @if($cafe->status === 'approved')
                    <div class="p-4 rounded-2xl text-sm font-bold" style="background: var(--success-bg); color: var(--success); border: 1px solid #bbf7d0;">
                        ✅ كافيهك مقبول وظاهر حالياً لجميع الزوار في صفحة الزبون.
                    </div>
                @elseif($cafe->status === 'rejected')
                    <div class="p-4 rounded-2xl text-sm font-bold" style="background: var(--danger-bg); color: var(--danger); border: 1px solid #fecaca;">
                        ❌ تم رفض طلب استضافة الكافيه.<br>
                        <span class="font-semibold">سبب الرفض: {{ $cafe->rejection_reason ?? 'يرجى مراجعة البيانات وإعادة الحفظ.' }}</span>
                    </div>
                @elseif($cafe->status === 'hidden')
                    <div class="p-4 rounded-2xl text-sm font-bold" style="background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1;">
                        👁️ كافيهك مخفي مؤقتاً عن صفحة الزبون من قبل مدير النظام.
                    </div>
                @else
                    <div class="p-4 rounded-2xl text-sm font-bold" style="background: var(--warning-bg); color: var(--warning); border: 1px solid #fde68a;">
                        ⏳ كافيهك قيد المراجعة حالياً بانتظار موافقة مدير النظام.
                    </div>
                @endif
            </div>

            <div class="panel-warm">
                <h3 class="text-lg font-extrabold mb-4 pb-3 border-b border-[#e5d8c8]">✏️ تعديل بيانات الكافيه والباقات</h3>
                <form method="POST" action="{{ route('owner.cafes.update', $cafe) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold mb-1">اسم الكافيه *</label>
                            <input type="text" name="name" value="{{ old('name', $cafe->name) }}" required class="input-warm">
                        </div>
                                              <div>
                            <label class="block text-sm font-bold mb-1">المدينة *</label>
                            <input type="text" name="city" value="{{ old('city', $cafe->location->city ?? '') }}" required class="input-warm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">الحي (اختياري)</label>
                            <input type="text" name="neighborhood" value="{{ old('neighborhood', $cafe->location->neighborhood ?? '') }}" class="input-warm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">الشارع *</label>
                            <input type="text" name="street" value="{{ old('street', $cafe->street) }}" required class="input-warm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">أقرب معلم *</label>
                            <input type="text" name="landmark" value="{{ old('landmark', $cafe->landmark) }}" required class="input-warm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">مصدر الكهرباء *</label>
                            <select name="power_source" required class="input-warm">
                                <option value="solar" {{ $cafe->power_source === 'solar' ? 'selected' : '' }}>ألواح طاقة شمسية</option>
                                <option value="generator" {{ $cafe->power_source === 'generator' ? 'selected' : '' }}>ماتور</option>
                                <option value="both" {{ $cafe->power_source === 'both' ? 'selected' : '' }}>طاقة + ماتور</option>
                                <option value="none" {{ $cafe->power_source === 'none' ? 'selected' : '' }}>لا يوجد</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">ساعات توفر الكهرباء *</label>
                            <input type="text" name="power_hours" value="{{ old('power_hours', $cafe->power_hours) }}" required class="input-warm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-1">رقم الواتساب</label>
                            <input type="text" name="whatsapp" value="{{ old('whatsapp', $cafe->whatsapp) }}" class="input-warm">
                        </div>
                        <div class="flex items-end">
                            <label class="flex items-center gap-2.5 w-full p-2.5 rounded-xl cursor-pointer border border-[#e5d8c8] bg-[#faf6f0] font-bold text-sm">
                                <input type="checkbox" name="has_private_rooms" value="1" {{ $cafe->has_private_rooms ? 'checked' : '' }} class="w-4 h-4 accent-amber-700">
                                <span>🚪 يوجد غرف فردية مغلقة</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-1">تحديث صورة الكافيه (اختياري)</label>
                        <input type="file" name="image" accept="image/*" class="input-warm">
                    </div>

                    <div class="p-4 rounded-2xl border border-[#e5d8c8] bg-[#faf6f0]">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <label class="font-extrabold text-sm">🌐 سرعات وباقات الإنترنت</label>
                            <button type="button" class="btn-outline-warm text-xs" onclick="addOwnerPlanRow()">+ إضافة باقة</button>
                        </div>
                        <div id="ownerPlansBox" class="space-y-2.5">
                            @foreach($cafe->internetPlans as $idx => $plan)
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                    <input type="text" name="plans[{{ $idx }}][speed_label]" value="{{ $plan->speed_label }}" placeholder="السرعة" class="input-warm sm:col-span-5">
                                    <input type="number" step="0.5" min="0" name="plans[{{ $idx }}][price]" value="{{ $plan->price }}" placeholder="السعر (₪)" class="input-warm sm:col-span-3">
                                    <input type="text" name="plans[{{ $idx }}][duration]" value="{{ $plan->duration }}" placeholder="المدة" class="input-warm sm:col-span-3">
                                    <button type="button" onclick="this.parentElement.remove()" class="sm:col-span-1 py-2 rounded-xl bg-red-50 text-red-700 font-extrabold border border-red-200 cursor-pointer">&times;</button>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="btn-caramel w-full py-3 text-base">💾 حفظ التعديلات</button>
                </form>
            </div>
        @else
            <div class="panel-warm text-center py-10 font-bold text-[#7a6456]">
                لا يوجد كافيه مرتبط بهذا الحساب حالياً.
            </div>
        @endif
    </main>

    <script>
        let ownerPlanIdx = {{ $cafe ? $cafe->internetPlans->count() : 0 }};
        function addOwnerPlanRow() {
            const box = document.getElementById('ownerPlansBox');
            const i = ownerPlanIdx++;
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