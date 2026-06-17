<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تحقق من بريدك — عقارات النخيل</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
<link rel="stylesheet" href="{{ asset('css/nakheel.css') }}">
<style>
.auth-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    background: var(--dark);
}
.auth-card {
    background: rgba(255,255,255,0.025);
    border: 0.5px solid var(--border);
    border-radius: 20px;
    padding: 2.5rem;
    width: 100%;
    max-width: 460px;
    text-align: center;
}
.verify-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    display: block;
}
.auth-input {
    width: 100%;
    background: rgba(255,255,255,0.04);
    border: 0.5px solid rgba(201,168,76,0.2);
    border-radius: 9px;
    padding: 0.72rem 1rem;
    color: #D4C8A8;
    font-family: 'Cairo', sans-serif;
    font-size: 0.88rem;
}
</style>
</head>
<body>
<div class="auth-page">
    <div class="auth-card">

        <span class="verify-icon">📧</span>

        <h1 style="font-size:1.4rem;font-weight:900;color:#FAF5E8;margin-bottom:0.5rem">
            تحقق من بريدك الإلكتروني
        </h1>

        <p style="color:var(--muted);font-size:0.86rem;line-height:1.75;margin-bottom:1.5rem">
            أرسلنا لك رابط التحقق على بريدك الإلكتروني.
            افتح البريد واضغط على الرابط لتفعيل حسابك.
        </p>

        @if(session('success'))
            <div style="background:rgba(82,183,136,0.1);border:0.5px solid #52B788;color:#52B788;padding:0.75rem 1rem;border-radius:8px;font-size:0.82rem;margin-bottom:1rem">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div style="background:rgba(201,168,76,0.06);border:0.5px solid rgba(201,168,76,0.2);border-radius:10px;padding:1rem;margin-bottom:1.5rem">
            <p style="color:var(--muted);font-size:0.8rem;margin:0">
                لم يصلك البريد؟ تفقد مجلد <strong style="color:#C9A84C">Spam</strong> أو اضغط زر إعادة الإرسال
            </p>
        </div>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="nk-btn-gold w-100" style="padding:0.82rem;font-size:0.95rem">
                📨 إعادة إرسال رابط التحقق
            </button>
        </form>

        <div style="margin-top:1.2rem">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="background:transparent;border:none;color:var(--muted);font-size:0.82rem;font-family:'Cairo',sans-serif;cursor:pointer">
                    تسجيل الخروج والعودة لاحقاً
                </button>
            </form>
        </div>

    </div>
</div>
</body>
</html>