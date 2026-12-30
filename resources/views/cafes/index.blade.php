@extends('layouts.app')

@section('title', 'دليل كافيهات ومساحات العمل في قطاع غزة')

@section('content')
    <div class="hero-cafe py-12 sm:py-16 px-4">
        <div class="max-w-6xl mx-auto text-center">
            <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold mb-4 bg-white/15 border border-white/25 text-amber-100">
                ☕ مساحات عمل، إنترنت سريع، وكهرباء مستمرة في قطاع غزة
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold mb-3 leading-tight">
                اكتشف أفضل الكافيهات ومساحات العمل حولك
            </h2>
            <p class="text-amber-100/90 max-w-2xl mx-auto mb-8 text-sm sm:text-base">
                تصفية ذكية حسب المدينة، الحي، مصدر الكهرباء (طاقة شمسية أو ماتور)، وتوفر الغرف الفردية المغلقة.
            </p>

            <form method="GET" action="{{ route('home') }}" class="filter-glass p-4 max-w-5xl mx-auto">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-center">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 ابحث باسم الكافيه..." class="input-warm">

                    <select name="location_id" class="input-warm">
                        <option value="">📍 كل المدن والأحياء</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->city }}{{ $loc->neighborhood ? ' - ' . $loc->neighborhood : '' }}
                            </option>
                        @endforeach
                    </select>

                    <select name="power_source" class="input-warm">
                        <option value="">⚡ كل مصادر الكهرباء</option>
                        <option value="solar" {{ request('power_source') == 'solar' ? 'selected' : '' }}>ألواح طاقة شمسية</option>
                        <option value="generator" {{ request('power_source') == 'generator' ? 'selected' : '' }}>ماتور</option>
                        <option value="both" {{ request('power_source') == 'both' ? 'selected' : '' }}>طاقة + ماتور</option>
                        <option value="none" {{ request('power_source') == 'none' ? 'selected' : '' }}>لا يوجد</option>
                    </select>

                    <label class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl bg-white/15 border border-white/25 cursor-pointer text-sm font-bold text-white">
                        <input type="checkbox" name="private_rooms" value="1" {{ request()->boolean('private_rooms') ? 'checked' : '' }} class="w-4 h-4 accent-amber-500">
                        <span>🚪 غرف مغلقة</span>
                    </label>

                    <button type="submit" class="btn-caramel w-full py-2.5">بحث وتصفية</button>
                </div>
            </form>
        </div>
    </div>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <div>
                <h3 class="text-2xl font-extrabold" style="color: var(--espresso);">الكافيهات المتاحة ({{ $cafes->count() }})</h3>
                <p class="text-xs font-semibold mt-0.5" style="color: var(--text-muted);">تظهر هنا الكافيهات المعتمدة من مدير النظام فقط</p>
            </div>
            <a href="{{ route('owner.login') }}" class="btn-caramel text-sm">+ سجّل كافيهك الآن</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($cafes as $cafe)
                @php
                    $powerLabels = [
                        'solar' => 'ألواح طاقة شمسية',
                        'generator' => 'ماتور',
                        'both' => 'طاقة + ماتور',
                        'none' => 'لا يوجد',
                    ];
                    $minPrice = $cafe->internetPlans->min('price');
                    $imgUrl = $cafe->image ? asset('storage/' . $cafe->image) : 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=900&q=80';
                @endphp
                <article class="cafe-card">
                    <div class="cafe-img-box">
                        <img src="{{ $imgUrl }}" alt="{{ $cafe->name }}">
                        @if($cafe->has_private_rooms)
                            <span class="absolute top-3 right-3 badge-warm badge-green shadow">🚪 غرف مغلقة</span>
                        @endif
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <h4 class="text-lg font-extrabold mb-1" style="color: var(--espresso);">{{ $cafe->name }}</h4>
                        <p class="text-xs font-bold mb-3" style="color: var(--text-muted);">
                            📍 {{ $cafe->location->city ?? '' }}{{ $cafe->location->neighborhood ? ' - ' . $cafe->location->neighborhood : '' }} — {{ $cafe->street }}
                        </p>
                        <div class="flex flex-wrap gap-1.5 mb-4">
                            <span class="badge-warm badge-gold">⚡ {{ $powerLabels[$cafe->power_source] ?? $cafe->power_source }}</span>
                            <span class="badge-warm">🕒 {{ $cafe->power_hours }}</span>
                        </div>
                        <div class="mt-auto pt-3 border-t border-[#e5d8c8] flex items-center justify-between gap-2">
                            <span class="font-extrabold text-sm" style="color: var(--caramel-dark);">
                                {{ $minPrice !== null ? 'يبدأ من ' . $minPrice . ' ₪' : 'تواصل للسعر' }}
                            </span>
                            <a href="{{ route('cafes.show', $cafe) }}" class="btn-espresso text-xs px-4 py-2">التفاصيل والباقات</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full panel-warm text-center py-12 text-[#7a6456] font-bold">
                    لا توجد كافيهات مطابقة لخيارات البحث الحالية.
                </div>
            @endforelse
        </div>
    </main>
@endsection