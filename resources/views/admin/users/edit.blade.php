@extends('layouts.admin')
@section('title', 'تعديل المستخدم')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="admin-page-title mb-0">تعديل <em>المستخدم</em></h1>
    <a href="{{ route('admin.users.index') }}" class="nk-btn-outline">← رجوع</a>
</div>

<div class="admin-card" style="max-width:560px">
    <div class="admin-card-header"><h5>بيانات المستخدم</h5></div>
    <div style="padding:1.5rem">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf @method('PATCH')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="admin-label">الاسم</label>
                    <input type="text" name="name" class="nk-input w-100" value="{{ old('name', $user->name) }}" required>
                    @error('name')<p style="color:#E76F51;font-size:0.75rem;margin-top:4px">{{ $message }}</p>@enderror
                </div>
                <div class="col-md-6">
                    <label class="admin-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="nk-input w-100" value="{{ old('email', $user->email) }}" required>
                    @error('email')<p style="color:#E76F51;font-size:0.75rem;margin-top:4px">{{ $message }}</p>@enderror
                </div>
                <div class="col-md-6">
                    <label class="admin-label">رقم الهاتف</label>
                    <input type="text" name="phone" class="nk-input w-100" value="{{ old('phone', $user->phone) }}">
                </div>
                <div class="col-md-6">
                    <label class="admin-label d-block mb-2">الحالة</label>
                    <label class="nk-check-pill">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ $user->is_active ? 'checked' : '' }}>
                        <span>حساب نشط</span>
                    </label>
                </div>
                <div class="col-12 pt-2">
                    <button type="submit" class="nk-btn-gold">حفظ التعديلات</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
