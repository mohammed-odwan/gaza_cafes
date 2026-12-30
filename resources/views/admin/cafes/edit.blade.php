@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">تعديل الكافيه: {{ $cafe->name }}</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold underline">رجوع للوحة التحكم</a>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-4">
            <ul class="list-disc pr-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.cafes.update', $cafe->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-6 rounded-xl shadow">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-bold mb-1">اسم الكافيه *</label>
            <input type="text" name="name" value="{{ old('name', $cafe->name) }}" required class="input-warm w-full">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold mb-1">المدينة *</label>
                <input type="text" name="city" value="{{ old('city', $cafe->location->city ?? '') }}" required class="input-warm w-full">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">الحي (اختياري)</label>
                <input type="text" name="neighborhood" value="{{ old('neighborhood', $cafe->location->neighborhood ?? '') }}" class="input-warm w-full">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold mb-1">الشارع *</label>
                <input type="text" name="street" value="{{ old('street', $cafe->street) }}" required class="input-warm w-full">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">أقرب معلم</label>
                <input type="text" name="landmark" value="{{ old('landmark', $cafe->landmark) }}" class="input-warm w-full">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold mb-1">مصدر الطاقة *</label>
                <input type="text" name="power_source" value="{{ old('power_source', $cafe->power_source) }}" required class="input-warm w-full">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">ساعات الطاقة *</label>
                <input type="text" name="power_hours" value="{{ old('power_hours', $cafe->power_hours) }}" required class="input-warm w-full">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold mb-1">رقم الواتساب *</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp', $cafe->whatsapp) }}" required class="input-warm w-full">
            </div>
            <div>
                <label class="block text-sm font-bold mb-1">حالة الكافيه *</label>
                <select name="status" class="input-warm w-full">
                    <option value="pending" {{ old('status', $cafe->status) == 'pending' ? 'selected' : '' }}>قيد المراجعة</option>
                    <option value="approved" {{ old('status', $cafe->status) == 'approved' ? 'selected' : '' }}>معتمد</option>
                    <option value="rejected" {{ old('status', $cafe->status) == 'rejected' ? 'selected' : '' }}>مرفوض</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold mb-1">سبب الرفض (إن وجد)</label>
            <textarea name="rejection_reason" rows="2" class="input-warm w-full">{{ old('rejection_reason', $cafe->rejection_reason) }}</textarea>
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="has_private_rooms" id="has_private_rooms" value="1" {{ old('has_private_rooms', $cafe->has_private_rooms) ? 'checked' : '' }}>
            <label for="has_private_rooms" class="text-sm font-bold">يتوفر غرف خاصة / مغلقة</label>
        </div>

        <div>
            <label class="block text-sm font-bold mb-1">صورة جديدة للكافيه (اختياري)</label>
            <input type="file" name="image" accept="image/*" class="input-warm w-full">
        </div>

        <button type="submit" class="btn-primary w-full py-2 font-bold">حفظ التعديلات</button>
    </form>
</div>
@endsection