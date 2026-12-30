@extends('layouts.app')

@section('title', $cafe->name . ' | كافيهات غزة')

@section('content')
    @php
        $powerLabels = [
            'solar' => 'ألواح طاقة شمسية',
            'generator' => 'ماتور',
            'both' => 'طاقة + ماتور',
            'none' => 'لا يوجد',
        ];
        $imgUrl = $cafe->image ? asset('storage/' . $cafe->image) : 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=900&q=80';
    @endphp

    <main class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm font-bold mb-4 hover:underline" style="color: var(--espresso);">
            → العودة إلى قائمة الكافيهات
        </a>

        <div class="panel-warm p-0 overflow-hidden">
            <div class="h-64 sm:h-80 bg-[#3b2618]">
                <img src="{{ $imgUrl }}" alt="{{ $cafe->name }}" class="w-full h-full object-cover">
            </div>

            <div class="p-6 sm:p-8">
                <div class="flex flex-wrap items-start justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold" style="color: var(--espresso);">{{ $cafe->name }}</h2>
                        <p class="text-sm font-bold mt-1" style="color: var(--caramel);">
                            📍 {{ $cafe->location->city ?? '' }}{{ $cafe->location->neighborhood ? ' - ' . $cafe->location->neighborhood : '' }}
                        </p>
                    </div>
                    <span class="badge-warm {{ $cafe->has_private_rooms ? 'badge-green' : 'badge-gray' }}">
                        {{ $cafe->has_private_rooms ? '🚪 تتوفر غرف فردية مغلقة' : 'جلسات مشتركة فقط' }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl mb-6 text-sm" style="background: var(--cream); border: 1px solid var(--border-warm);">
                    <div><strong class="block text-xs mb-0.5 text-[#7a6456]">📍 العنوان الدقيق:</strong><span class="font-bold">{{ $cafe->street }}</span></div>
                    <div><strong class="block text-xs mb-0.5 text-[#7a6456]">🧭 أقرب معلم:</strong><span class="font-bold">{{ $cafe->landmark }}</span></div>
                    <div><strong class="block text-xs mb-0.5 text-[#7a6456]">⚡ مصدر الكهرباء:</strong><span class="font-bold">{{ $powerLabels[$cafe->power_source] ?? $cafe->power_source }}</span></div>
                    <div><strong class="block text-xs mb-0.5 text-[#7a6456]">🕒 ساعات التوفر:</strong><span class="font-bold">{{ $cafe->power_hours }}</span></div>
                </div>

                <h3 class="font-extrabold text-lg mb-3">🌐 سرعات وباقات الإنترنت</h3>
                <div class="overflow-x-auto rounded-xl border border-[#e5d8c8] mb-6">
                    <table class="w-full text-sm text-right">
                        <thead style="background: var(--cream-dark); color: var(--espresso);">
                            <tr>
                                <th class="p-3 font-bold">السرعة / الباقة</th>
                                <th class="p-3 font-bold">السعر</th>
                                <th class="p-3 font-bold">المدة</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#e5d8c8]">
                            @forelse($cafe->internetPlans as $plan)
                                <tr>
                                    <td class="p-3 font-bold">{{ $plan->speed_label }}</td>
                                    <td class="p-3 font-extrabold text-[#a66b2e]">{{ $plan->price }} ₪</td>
                                    <td class="p-3">{{ $plan->duration }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="p-4 text-center text-[#7a6456]">لم تُضف باقات إنترنت بعد.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($cafe->whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $cafe->whatsapp) }}" target="_blank" rel="noopener noreferrer"
                       class="w-full flex items-center justify-center gap-2 py-3.5 rounded-xl text-white font-extrabold text-base transition hover:opacity-95"
                       style="background: var(--whatsapp);">
                        <span>💬</span><span>تواصل مباشر عبر واتساب</span>
                    </a>
                @endif
            </div>
        </div>
    </main>
@endsection