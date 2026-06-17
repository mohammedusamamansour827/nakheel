<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><title>إعادة تعيين كلمة المرور — عقارات النخيل</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
<link rel="stylesheet" href="{{ asset('css/nakheel.css') }}">
<style>
.auth-page{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem;background:var(--dark)}
.auth-card{background:rgba(255,255,255,0.025);border:0.5px solid var(--border);border-radius:20px;padding:2.5rem;width:100%;max-width:420px}
.auth-input{width:100%;background:rgba(255,255,255,0.04);border:0.5px solid rgba(201,168,76,0.2);border-radius:9px;padding:0.72rem 1rem;color:#D4C8A8;font-family:'Cairo',sans-serif;font-size:0.88rem}
.auth-input:focus{outline:none;border-color:var(--gold)}
.auth-input::placeholder{color:var(--muted)}
</style>
</head>
<body>
<div class="auth-page">
<div class="auth-card">
    <h1 style="font-size:1.3rem;font-weight:900;color:#FAF5E8;text-align:center;margin-bottom:1.5rem">إعادة تعيين كلمة المرور</h1>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div class="mb-3">
            <label class="admin-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="auth-input" value="{{ old('email', $request->email) }}" required>
            @error('email')<p style="color:#E76F51;font-size:0.75rem;margin-top:4px">{{ $message }}</p>@enderror
        </div>
        <div class="mb-3">
            <label class="admin-label">كلمة المرور الجديدة</label>
            <input type="password" name="password" class="auth-input" placeholder="8 أحرف على الأقل" required>
            @error('password')<p style="color:#E76F51;font-size:0.75rem;margin-top:4px">{{ $message }}</p>@enderror
        </div>
        <div class="mb-4">
            <label class="admin-label">تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation" class="auth-input" required>
        </div>
        <button type="submit" class="nk-btn-gold w-100" style="padding:0.82rem">حفظ كلمة المرور الجديدة</button>
    </form>
</div>
</div>
</body>
</html>
