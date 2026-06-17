<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>إنشاء حساب — عقارات النخيل</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
<link rel="stylesheet" href="{{ asset('css/nakheel.css') }}">
<style>
.auth-page{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem;background:radial-gradient(ellipse at 60% 50%,rgba(201,168,76,0.06) 0%,transparent 60%),var(--dark)}
.auth-card{background:rgba(255,255,255,0.025);border:0.5px solid var(--border);border-radius:20px;padding:2.5rem;width:100%;max-width:440px}
.auth-input{width:100%;background:rgba(255,255,255,0.04);border:0.5px solid rgba(201,168,76,0.2);border-radius:9px;padding:0.72rem 1rem;color:#D4C8A8;font-family:'Cairo',sans-serif;font-size:0.88rem;transition:border-color 0.2s}
.auth-input:focus{outline:none;border-color:var(--gold);background:rgba(255,255,255,0.06)}
.auth-input::placeholder{color:var(--muted)}
.auth-link{color:var(--gold-light);text-decoration:none;font-size:0.82rem;font-weight:600}
</style>
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div style="text-align:center;margin-bottom:1.8rem">
            <a href="{{ route('home') }}" class="nk-brand justify-content-center">
                <div class="nk-emblem" style="width:44px;height:44px;font-size:1.3rem">🌴</div>
                <div class="nk-brand-name" style="font-size:1.05rem">عقارات النخيل</div>
            </a>
        </div>

        <h1 style="font-size:1.35rem;font-weight:900;color:#FAF5E8;text-align:center;margin-bottom:0.4rem">إنشاء حساب جديد</h1>
        <p style="color:var(--muted);font-size:0.82rem;text-align:center;margin-bottom:1.8rem">سجّل مجاناً للوصول لكل مميزات المنصة</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
                <label class="admin-label">الاسم الكامل</label>
                <input type="text" name="name" class="auth-input" value="{{ old('name') }}" placeholder="اسمك الكامل" required autofocus>
                @error('name')<p style="color:#E76F51;font-size:0.75rem;margin-top:4px">{{ $message }}</p>@enderror
            </div>
            <div class="mb-3">
                <label class="admin-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="auth-input" value="{{ old('email') }}" placeholder="your@email.com" required>
                @error('email')<p style="color:#E76F51;font-size:0.75rem;margin-top:4px">{{ $message }}</p>@enderror
            </div>
            <div class="mb-3">
                <label class="admin-label">رقم الهاتف (اختياري)</label>
                <input type="tel" name="phone" class="auth-input" value="{{ old('phone') }}" placeholder="+20 1XX XXX XXXX">
            </div>
            <div class="mb-3">
                <label class="admin-label">كلمة المرور</label>
                <input type="password" name="password" class="auth-input" placeholder="8 أحرف على الأقل" required>
                @error('password')<p style="color:#E76F51;font-size:0.75rem;margin-top:4px">{{ $message }}</p>@enderror
            </div>
            <div class="mb-4">
                <label class="admin-label">تأكيد كلمة المرور</label>
                <input type="password" name="password_confirmation" class="auth-input" placeholder="أعد كتابة كلمة المرور" required>
            </div>
            <button type="submit" class="nk-btn-gold w-100" style="padding:0.82rem;font-size:0.95rem">
                إنشاء الحساب — مجاناً
            </button>
        </form>

        <p class="text-center mt-3" style="font-size:0.82rem;color:var(--muted)">
            لديك حساب بالفعل؟
            <a href="{{ route('login') }}" class="auth-link">سجّل دخولك</a>
        </p>
    </div>
</div>
</body>
</html>
