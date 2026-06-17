@extends('layouts.app')
@section('title', 'الملف الشخصي')

@section('content')
<div style="padding-top:90px"></div>
<div class="container py-4" style="max-width:680px">
    <h2 class="nk-sec-title mb-4">ملفي <em>الشخصي</em></h2>

    <div class="nk-filter-panel mb-4">
        <h5 class="nk-filter-title">بياناتي الشخصية</h5>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf @method('PATCH')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="admin-label">الاسم الكامل</label>
                    <input type="text" name="name" class="nk-input w-100" value="{{ old('name', $user->name) }}" required>
                    @error('name')<p style="color:#E76F51;font-size:0.75rem;margin-top:4px">{{ $message }}</p>@enderror
                </div>
                <div class="col-md-6">
                    <label class="admin-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="nk-input w-100" value="{{ old('email', $user->email) }}" required>
                    @error('email')<p style="color:#E76F51;font-size:0.75rem;margin-top:4px">{{ $message }}</p>@enderror
                </div>
                <div class="col-12">
                    <label class="admin-label">رقم الهاتف</label>
                    <input type="tel" name="phone" class="nk-input w-100" value="{{ old('phone', $user->phone) }}">
                </div>
                <div class="col-12">
                    <button type="submit" class="nk-btn-gold">حفظ البيانات</button>
                </div>
            </div>
        </form>
    </div>

    <div class="nk-filter-panel mb-4">
        <h5 class="nk-filter-title">تغيير كلمة المرور</h5>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf @method('PATCH')
            <div class="row g-3">
                <input type="hidden" name="name" value="{{ $user->name }}">
                <input type="hidden" name="email" value="{{ $user->email }}">
                <div class="col-12">
                    <label class="admin-label">كلمة المرور الحالية</label>
                    <input type="password" name="current_password" class="nk-input w-100">
                    @error('current_password')<p style="color:#E76F51;font-size:0.75rem;margin-top:4px">{{ $message }}</p>@enderror
                </div>
                <div class="col-md-6">
                    <label class="admin-label">كلمة المرور الجديدة</label>
                    <input type="password" name="password" class="nk-input w-100">
                </div>
                <div class="col-md-6">
                    <label class="admin-label">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" class="nk-input w-100">
                </div>
                <div class="col-12">
                    <button type="submit" class="nk-btn-gold">تغيير كلمة المرور</button>
                </div>
            </div>
        </form>
    </div>

    <div class="nk-filter-panel" style="border-color:rgba(231,111,81,0.3)">
        <h5 class="nk-filter-title" style="color:#E76F51">حذف الحساب</h5>
        <p class="text-muted small mb-3">سيتم حذف حسابك وكل بياناتك نهائياً. هذا الإجراء لا يمكن التراجع عنه.</p>
        <form method="POST" action="{{ route('profile.destroy') }}"
              onsubmit="return confirm('هل أنت متأكد تماماً؟ لا يمكن التراجع.')">
            @csrf @method('DELETE')
            <div class="row g-2">
                <div class="col-md-6">
                    <input type="password" name="password" class="nk-input w-100" placeholder="أدخل كلمة مرورك للتأكيد">
                    @error('password')<p style="color:#E76F51;font-size:0.75rem;margin-top:4px">{{ $message }}</p>@enderror
                </div>
                <div class="col-md-6">
                    <button type="submit" style="background:rgba(231,111,81,0.1);border:0.5px solid #E76F51;color:#E76F51;padding:0.6rem 1.2rem;border-radius:7px;font-family:'Cairo',sans-serif;font-weight:700;cursor:pointer">
                        حذف حسابي نهائياً
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
