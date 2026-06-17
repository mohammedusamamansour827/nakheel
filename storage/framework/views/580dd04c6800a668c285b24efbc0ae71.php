<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تسجيل الدخول — عقارات النخيل</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
<link rel="stylesheet" href="<?php echo e(asset('css/nakheel.css')); ?>">
<style>
.auth-page{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem;background:radial-gradient(ellipse at 60% 50%,rgba(201,168,76,0.06) 0%,transparent 60%),var(--dark)}
.auth-card{background:rgba(255,255,255,0.025);border:0.5px solid var(--border);border-radius:20px;padding:2.5rem;width:100%;max-width:420px}
.auth-logo{text-align:center;margin-bottom:2rem}
.auth-title{font-size:1.4rem;font-weight:900;margin-bottom:0.4rem;color:#FAF5E8}
.auth-sub{color:var(--muted);font-size:0.82rem}
.form-group{margin-bottom:1.1rem}
.auth-input{width:100%;background:rgba(255,255,255,0.04);border:0.5px solid rgba(201,168,76,0.2);border-radius:9px;padding:0.75rem 1rem;color:#D4C8A8;font-family:'Cairo',sans-serif;font-size:0.88rem;transition:border-color 0.2s}
.auth-input:focus{outline:none;border-color:var(--gold);background:rgba(255,255,255,0.06)}
.auth-input::placeholder{color:var(--muted)}
.auth-divider{text-align:center;color:var(--muted);font-size:0.78rem;margin:1rem 0;position:relative}
.auth-divider::before,.auth-divider::after{content:'';position:absolute;top:50%;width:42%;height:0.5px;background:var(--border)}
.auth-divider::before{right:0}.auth-divider::after{left:0}
.auth-link{color:var(--gold-light);text-decoration:none;font-size:0.82rem;font-weight:600}
.auth-link:hover{color:var(--gold)}
</style>
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">
            <a href="<?php echo e(route('home')); ?>" class="nk-brand justify-content-center">
                <div class="nk-emblem" style="width:46px;height:46px;font-size:1.4rem">🌴</div>
                <div>
                    <div class="nk-brand-name" style="font-size:1.1rem">عقارات النخيل</div>
                    <div class="nk-brand-tag">Nakheel Compound</div>
                </div>
            </a>
        </div>

        <h1 class="auth-title text-center">مرحباً بعودتك</h1>
        <p class="auth-sub text-center mb-4">سجّل دخولك لإدارة مفضلتك وتنبيهاتك</p>

        <?php if(session('status')): ?>
            <div style="background:rgba(82,183,136,0.1);border:0.5px solid #52B788;color:#52B788;padding:0.7rem 1rem;border-radius:8px;font-size:0.82rem;margin-bottom:1rem">
                <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label class="admin-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="auth-input" value="<?php echo e(old('email')); ?>"
                       placeholder="your@email.com" required autofocus>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p style="color:#E76F51;font-size:0.75rem;margin-top:4px"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="form-group">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="admin-label mb-0">كلمة المرور</label>
                    <?php if(Route::has('password.request')): ?>
                        <a href="<?php echo e(route('password.request')); ?>" class="auth-link" style="font-size:0.75rem">نسيت كلمة المرور؟</a>
                    <?php endif; ?>
                </div>
                <input type="password" name="password" class="auth-input" placeholder="••••••••" required>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p style="color:#E76F51;font-size:0.75rem;margin-top:4px"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="d-flex align-items-center gap-2 mb-3">
                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                <label for="remember" style="font-size:0.82rem;color:var(--muted);cursor:pointer">تذكرني</label>
            </div>
            <button type="submit" class="nk-btn-gold w-100" style="padding:0.82rem;font-size:0.95rem">
                تسجيل الدخول
            </button>
        </form>

        <div class="auth-divider mt-4">أو</div>
        <p class="text-center" style="font-size:0.82rem;color:var(--muted)">
            ليس لديك حساب؟
            <a href="<?php echo e(route('register')); ?>" class="auth-link">سجّل الآن مجاناً</a>
        </p>
    </div>
</div>
</body>
</html>
<?php /**PATH /home/mohammed/Desktop/nakheel1/resources/views/auth/login.blade.php ENDPATH**/ ?>