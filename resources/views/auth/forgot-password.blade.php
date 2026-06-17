{{-- FORGOT PASSWORD --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><title>نسيت كلمة المرور — عقارات النخيل</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
<link rel="stylesheet" href="{{ asset('css/nakheel.css') }}">
<style>
.auth-page{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem;background:var(--dark)}
.auth-card{background:rgba(255,255,255,0.025);border:0.5px solid var(--border);border-radius:20px;padding:2.5rem;width:100%;max-width:420px}
.auth-input{width:100%;background:rgba(255,255,255,0.04);border:0.5px solid rgba(201,168,76,0.2);border-radius:9px;padding:0.72rem 1rem;color:#D4C8A8;font-family:'Cairo',sans-serif;font-size:0.88rem;transition:border-color 0.2s}
.auth-input:focus{outline:none;border-color:var(--gold)}
.auth-input::placeholder{color:var(--muted)}
</style>
</head>
<body>
<div class="auth-page">
<div class="auth-card">
    <div style="text-align:center;margin-bottom:1.8rem">
        <div style="font-size:2.5rem;margin-bottom:0.5rem">🔑</div>
        <h1 style="font-size:1.3rem;font-weight:900;color:#FAF5E8">نسيت كلمة المرور؟</h1>
        <p style="color:var(--muted);font-size:0.82rem;margin-top:0.5rem">أدخل بريدك الإلكتروني وسنرسل لك رابط إعادة التعيين</p>
    </div>
    @if(session('status'))
        <div style="background:rgba(82,183,136,0.1);border:0.5px solid #52B788;color:#52B788;padding:0.75rem 1rem;border-radius:8px;font-size:0.82rem;margin-bottom:1rem">
            {{ session('status') }}
        </div>
    @endif
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label class="admin-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="auth-input" value="{{ old('email') }}" placeholder="your@email.com" required>
            @error('email')<p style="color:#E76F51;font-size:0.75rem;margin-top:4px">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="nk-btn-gold w-100" style="padding:0.82rem">إرسال رابط إعادة التعيين</button>
    </form>
    <p class="text-center mt-3" style="font-size:0.82rem;color:var(--muted)">
        <a href="{{ route('login') }}" style="color:var(--gold-light);text-decoration:none">← العودة لتسجيل الدخول</a>
    </p>
</div>
</div>
</body>
</html>
