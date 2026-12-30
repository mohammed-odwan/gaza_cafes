@extends('layouts.app')

@section('title', 'لوحة مدير النظام | كافيهات غزة')

@section('content')
    @php
        $powerLabels = [
            'solar' => 'ألواح طاقة شمسية',
            'generator' => 'ماتور',
            'both' => 'طاقة + ماتور',
            'none' => 'لا يوجد',
        ];
        $approvedCount = $allCafes->where('status', 'approved')->count();
    @endphp

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <div class="flex flex-col lg:flex-row gap-6 items-start">

            <!-- القائمة الجانبية (Espresso Sidebar) -->
            <aside class="admin-sidebar w-full lg:w-72 shrink-0 p-5 lg:sticky lg:top-24">
                <div class="flex items-center gap-3 pb-5 mb-4 border-b border-white/10">
                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-xl shadow" style="background: linear-gradient(135deg, var(--caramel), var(--caramel-dark));">
                        🛡️
                    </div>
                    <div>
                        <h2 class="font-extrabold text-base leading-tight text-white">لوحة المدير التنفيذية</h2>
                        <p class="text-xs text-amber-200/80">إدارة منصة كافيهات غزة</p>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <button type="button" class="admin-nav-btn active" data-tab="overview" onclick="switchAdminTab('overview')">
                        <span class="flex items-center gap-2.5"><span>📊</span><span>نظرة عامة</span></span>
                    </button>
                    <button type="button" class="admin-nav-btn" data-tab="pending" onclick="switchAdminTab('pending')">
                        <span class="flex items-center gap-2.5"><span>⏳</span><span>طلبات المراجعة</span></span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-extrabold bg-amber-400 text-[#2a1a10]">{{ $pendingCafes->count() }}</span>
                    </button>
                    <button type="button" class="admin-nav-btn" data-tab="cafes" onclick="switchAdminTab('cafes')">
                        <span class="flex items-center gap-2.5"><span>☕</span><span>إدارة الكافيهات</span></span>
                    </button>
                    <button type="button" class="admin-nav-btn" data-tab="add" onclick="switchAdminTab('add')">
                        <span class="flex items-center gap-2.5"><span>➕</span><span>إضافة كافيه مباشر</span></span>
                    </button>
                    <button type="button" class="admin-nav-btn" data-tab="locations" onclick="switchAdminTab('locations')">
                        <span class="flex items-center gap-2.5"><span>📍</span><span>المناطق الجغرافية</span></span>
                    </button>

                    <div class="pt-4 mt-4 border-t border-white/10">
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="w-full py-2.5 px-4 rounded-xl font-bold text-sm text-red-100 bg-red-800/80 hover:bg-red-700 transition cursor-pointer flex items-center justify-center gap-2">
                                <span>🚪</span><span>تسجيل الخروج</span>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- محتوى التبويبات -->
            <div class="flex-1 w-full min-w-0">

                <!-- تبويب 1: نظرة عامة -->
                <div id="admin-tab-overview" class="admin-tab-panel active space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-2xl font-extrabold" style="color: var(--espresso);">📊 نظرة عامة على المنصة</h3>
                            <p class="text-sm mt-0.5" style="color: var(--text-muted);">ملخص حي لأداء الكافيهات والمناطق الجغرافية</p>
                        </div>
                        <button type="button" onclick="switchAdminTab('add')" class="btn-caramel text-sm">+ إضافة كافيه مباشر</button>
                    </div>

                    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
                        <div class="stat-box">
                            <p class="text-xs font-bold mb-1" style="color: var(--text-muted);">إجمالي الكافيهات</p>
                            <p class="text-3xl font-extrabold" style="color: var(--espresso);">{{ $allCafes->count() }}</p>
                        </div>
                        <div class="stat-box">
                            <p class="text-xs font-bold mb-1" style="color: #15803d;">المقبولة للزبائن</p>
                            <p class="text-3xl font-extrabold" style="color: #16a34a;">{{ $approvedCount }}</p>
                        </div>
                        <div class="stat-box">
                            <p class="text-xs font-bold mb-1" style="color: #b45309;">بانتظار المراجعة</p>
                            <p class="text-3xl font-extrabold" style="color: #d97706;">{{ $pendingCafes->count() }}</p>
                        </div>
                        <div class="stat-box">
                            <p class="text-xs font-bold mb-1" style="color: var(--caramel);">المناطق المسجلة</p>
                            <p class="text-3xl font-extrabold" style="color: var(--espresso);">{{ $locations->count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- تبويب 2: طلبات المراجعة -->
                <div id="admin-tab-pending" class="admin-tab-panel space-y-5">
                    <div>
                        <h3 class="text-2xl font-extrabold" style="color: var(--espresso);">⏳ طلبات المراجعة والاعتماد</h3>
                        <p class="text-sm mt-0.5" style="color: var(--text-muted);">راجع تفاصيل الكافيهات الجديدة قبل نشرها في واجهة الزبون</p>
                    </div>

                    <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
                        @forelse($pendingCafes as $cafe)
                            <article class="panel-warm p-5 flex flex-col border-[#fde68a]">
                                <div class="flex items-start justify-between gap-2 mb-1">
                                    <h4 class="font-extrabold text-lg" style="color: var(--espresso);">{{ $cafe->name }}</h4>
                                    <span class="text-xs font-bold px-2 py-0.5 rounded-lg bg-[#faf6f0] border border-[#e5d8c8]">👤 {{ $cafe->owner->username ?? '-' }}</span>
                                </div>
                                <p class="text-xs mb-3 text-[#7a6456] font-semibold">
                                    📍 {{ $cafe->location->city ?? '' }}{{ $cafe->location->neighborhood ? ' - ' . $cafe->location->neighborhood : '' }} — {{ $cafe->street }} ({{ $cafe->landmark }})
                                </p>
                                <div class="flex flex-wrap gap-1.5 mb-4">
                                    <span class="badge-warm badge-gold">⚡ {{ $powerLabels[$cafe->power_source] ?? $cafe->power_source }}</span>
                                    <span class="badge-warm">🕒 {{ $cafe->power_hours }}</span>
                                </div>

                                <div class="mt-auto space-y-2">
                                    <form method="POST" action="{{ route('admin.cafes.approve', $cafe) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-full py-2.5 rounded-xl text-xs font-bold text-white bg-green-700 hover:bg-green-800 cursor-pointer">
                                            ✅ قبول ونشر للزبون
                                        </button>
                                    </form>
                                

                                    <form method="POST" action="{{ route('admin.cafes.reject', $cafe) }}" class="flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="rejection_reason" required placeholder="سبب الرفض..." class="input-warm text-xs py-2">
                                        <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-red-700 hover:bg-red-800 cursor-pointer shrink-0">
                                            ❌ رفض
                                        </button>
                                    </form>
                                </div>
                            </article>
                        @empty
                            <div class="col-span-full panel-warm text-center py-12 text-[#7a6456] font-bold">
                                🎉 ممتاز! لا توجد طلبات بانتظار المراجعة حالياً.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- تبويب 3: إدارة الكافيهات -->
                <div id="admin-tab-cafes" class="admin-tab-panel space-y-5">
                    <div>
                        <h3 class="text-2xl font-extrabold" style="color: var(--espresso);">☕ إدارة جميع الكافيهات</h3>
                        <p class="text-sm mt-0.5" style="color: var(--text-muted);">إخفاء/إظهار أو حذف أي كافيه نهائياً من النظام</p>
                    </div>

                    <div class="panel-warm p-4">
                        <div class="overflow-x-auto rounded-xl border border-[#e5d8c8]">
                            <table class="w-full text-sm text-right">
                                <thead style="background: var(--cream-dark); color: var(--espresso);">
                                    <tr>
                                        <th class="p-3 font-bold">الكافيه</th>
                                        <th class="p-3 font-bold">المنطقة</th>
                                        <th class="p-3 font-bold">الكهرباء</th>
                                        <th class="p-3 font-bold">الحالة</th>
                                        <th class="p-3 font-bold text-center">إجراءات</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#e5d8c8] bg-white">
                                    @forelse($allCafes as $cafe)
                                    <a href="{{ route('admin.cafes.edit', $cafe->id) }}" class="px-3 py-1 text-sm font-bold rounded bg-amber-600 text-white hover:bg-amber-700">
    تعديل
</a>
                                        <tr class="hover:bg-[#faf6f0]/80 transition">
                                            <td class="p-3">
                                                <p class="font-extrabold" style="color: var(--espresso);">{{ $cafe->name }}</p>
                                                <p class="text-xs text-[#7a6456]">👤 {{ $cafe->owner->username ?? '-' }}</p>
                                            </td>
                                            <td class="p-3 text-xs font-semibold">
                                                {{ $cafe->location->city ?? '' }}{{ $cafe->location->neighborhood ? ' - ' . $cafe->location->neighborhood : '' }}
                                            </td>
                                            <td class="p-3 text-xs">
                                                <span class="badge-warm">⚡ {{ $powerLabels[$cafe->power_source] ?? $cafe->power_source }}</span>
                                            </td>
                                            <td class="p-3">
                                                @if($cafe->status === 'approved')
                                                    <span class="badge-warm badge-green">مقبول (ظاهر)</span>
                                                @elseif($cafe->status === 'hidden')
                                                    <span class="badge-warm badge-gray">مخفي</span>
                                                @elseif($cafe->status === 'rejected')
                                                    <span class="badge-warm badge-red">مرفوض</span>
                                                @else
                                                    <span class="badge-warm badge-gold">قيد المراجعة</span>
                                                @endif
                                            </td>
                                            <td class="p-3">
                                                <div class="flex flex-wrap items-center justify-center gap-1.5">
                                                    <form method="POST" action="{{ route('admin.cafes.toggle', $cafe) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-bold border cursor-pointer {{ $cafe->status === 'approved' ? 'bg-slate-100 text-slate-800 border-slate-300' : 'bg-green-700 text-white border-green-700' }}">
                                                            {{ $cafe->status === 'approved' ? 'إخفاء' : 'إظهار' }}
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.cafes.destroy', $cafe) }}" onsubmit="return confirm('هل أنت متأكد من حذف الكافيه نهائياً؟')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-red-50 text-red-700 border border-red-200 cursor-pointer">
                                                            حذف
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="p-6 text-center text-[#7a6456] font-semibold">لا توجد كافيهات مسجلة بعد.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- تبويب 4: إضافة كافيه مباشر -->
                <div id="admin-tab-add" class="admin-tab-panel space-y-5">
                    <div>
                        <h3 class="text-2xl font-extrabold" style="color: var(--espresso);">➕ إضافة كافيه مباشر للزبون</h3>
                        <p class="text-sm mt-0.5" style="color: var(--text-muted);">سيتم نشر الكافيه فوراً بحالة "مقبول"</p>
                    </div>
                    <div class="panel-warm">
                        <form method="POST" action="{{ route('admin.cafes.store') }}" class="space-y-4">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-bold mb-1">اسم الكافيه *</label>
                                    <input type="text" name="name" required placeholder="مثال: سيتي روستر كافيه" class="input-warm">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">المدينة والحي *</label>
                                    <select name="location_id" required class="input-warm">
                                        @foreach($locations as $loc)
                                            <option value="{{ $loc->id }}">{{ $loc->city }}{{ $loc->neighborhood ? ' - ' . $loc->neighborhood : '' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">الشارع *</label>
                                    <input type="text" name="street" required placeholder="مثال: شارع الجلاء" class="input-warm">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">أقرب معلم *</label>
                                    <input type="text" name="landmark" required placeholder="مثال: قرب مول غزة" class="input-warm">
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
                                    <label class="block text-sm font-bold mb-1">ساعات الكهرباء *</label>
                                    <input type="text" name="power_hours" required placeholder="8 ص - 10 م" class="input-warm">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">رقم الواتساب</label>
                                    <input type="text" name="whatsapp" placeholder="970590000000" class="input-warm">
                                </div>
                                <div class="flex items-end pb-0.5">
                                    <label class="flex items-center gap-2.5 w-full p-2.5 rounded-xl cursor-pointer border border-[#e5d8c8] bg-[#faf6f0] font-bold text-sm">
                                        <input type="checkbox" name="has_private_rooms" value="1" class="w-4 h-4 accent-amber-700">
                                        <span>🚪 يوجد غرف فردية مغلقة</span>
                                    </label>
                                </div>
                            </div>
                            <button type="submit" class="btn-caramel w-full py-3 text-base">🚀 إضافة ونشر الكافيه فوراً للزبون</button>
                        </form>
                    </div>
                </div>

                <!-- تبويب 5: المناطق الجغرافية -->
                <div id="admin-tab-locations" class="admin-tab-panel space-y-5">
                    <div>
                        <h3 class="text-2xl font-extrabold" style="color: var(--espresso);">📍 إدارة المناطق الجغرافية</h3>
                        <p class="text-sm mt-0.5" style="color: var(--text-muted);">أضف مدناً وأحياء جديدة أو احذفها</p>
                    </div>
                    <div class="panel-warm">
                        <form method="POST" action="{{ route('admin.locations.store') }}" class="flex flex-wrap gap-3 mb-5">
                            @csrf
                            <input type="text" name="city" required placeholder="المدينة (مثال: رفح)" class="input-warm flex-1 min-w-[180px]">
                            <input type="text" name="neighborhood" placeholder="الحي (مثال: حي الجنينة)" class="input-warm flex-1 min-w-[180px]">
                            <button type="submit" class="btn-espresso">+ إضافة منطقة</button>
                        </form>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach($locations as $loc)
                                <div class="flex items-center justify-between gap-2 p-3 rounded-2xl border border-[#e5d8c8] bg-[#faf6f0]">
                                    <div>
                                        <p class="font-extrabold text-sm">📍 {{ $loc->city }}</p>
                                        <p class="text-xs text-[#7a6456]">{{ $loc->neighborhood ?: 'كامل المدينة' }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('admin.locations.destroy', $loc) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-bold text-red-700 bg-red-50 border border-red-200 hover:bg-red-100 cursor-pointer">&times;</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <script>
        function switchAdminTab(tabName) {
            document.querySelectorAll('.admin-tab-panel').forEach(p => p.classList.remove('active'));
            const panel = document.getElementById(`admin-tab-${tabName}`);
            if (panel) panel.classList.add('active');

            document.querySelectorAll('.admin-nav-btn').forEach(b => {
                b.classList.toggle('active', b.dataset.tab === tabName);
            });
        }
    </script>
@endsection
