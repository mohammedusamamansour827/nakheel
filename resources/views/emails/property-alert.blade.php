<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تنبيه عقاري — عقارات النخيل</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { background: #0D0D0B; font-family: 'Segoe UI', Arial, sans-serif; direction: rtl; }
  .wrapper { max-width: 600px; margin: 30px auto; }
  .card { background: #141410; border-radius: 16px; overflow: hidden; border: 1px solid rgba(201,168,76,0.2); }

  /* Header */
  .header { background: linear-gradient(135deg, #6B4F0F, #C9A84C); padding: 32px 24px; text-align: center; }
  .header-logo { font-size: 2rem; margin-bottom: 6px; }
  .header-title { font-size: 1.4rem; font-weight: 900; color: #0D0D0B; margin: 0; }
  .header-sub { font-size: 0.8rem; color: rgba(13,13,11,0.7); margin-top: 4px; }

  /* Body */
  .body { padding: 28px 24px; }
  .greeting { font-size: 1rem; color: #E8E0D0; margin-bottom: 8px; }
  .intro { font-size: 0.88rem; color: #8A8070; line-height: 1.7; margin-bottom: 24px; }

  /* Property Card */
  .prop-card { background: rgba(201,168,76,0.06); border: 1px solid rgba(201,168,76,0.2); border-radius: 12px; padding: 20px; margin-bottom: 24px; }
  .prop-badge { display: inline-block; background: #C9A84C; color: #0D0D0B; font-size: 0.7rem; font-weight: 800; padding: 3px 10px; border-radius: 4px; margin-bottom: 10px; }
  .prop-title { font-size: 1.05rem; font-weight: 800; color: #FAF5E8; margin-bottom: 10px; line-height: 1.4; }
  .prop-price { font-size: 1.5rem; font-weight: 900; color: #E8C97A; margin-bottom: 14px; }
  .prop-specs { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 14px; }
  .spec { font-size: 0.82rem; color: #A89E88; }
  .prop-tags { display: flex; gap: 6px; flex-wrap: wrap; }
  .tag { font-size: 0.7rem; background: rgba(255,255,255,0.06); color: #8A8070; padding: 3px 9px; border-radius: 4px; }

  /* CTA Button */
  .cta-wrap { text-align: center; margin-bottom: 24px; }
  .cta-btn { display: inline-block; background: linear-gradient(135deg, #8B6914, #C9A84C); color: #0D0D0B; text-decoration: none; padding: 14px 36px; border-radius: 9px; font-weight: 800; font-size: 0.95rem; letter-spacing: 0.3px; }

  /* Info Box */
  .info-box { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 10px; padding: 16px; margin-bottom: 24px; }
  .info-box p { font-size: 0.8rem; color: #8A8070; line-height: 1.65; margin: 0; }
  .info-box strong { color: #C9A84C; }

  /* Footer */
  .footer { background: rgba(0,0,0,0.3); padding: 18px 24px; text-align: center; border-top: 1px solid rgba(201,168,76,0.1); }
  .footer p { font-size: 0.72rem; color: #5A5040; margin: 0 0 6px; }
  .footer a { color: #8A8070; text-decoration: none; }
  .footer a:hover { color: #C9A84C; }
  .divider { height: 1px; background: rgba(201,168,76,0.1); margin: 20px 0; }
</style>
</head>
<body>
<div class="wrapper">
  <div class="card">

    {{-- Header --}}
    <div class="header">
      <div class="header-logo">🌴</div>
      <h1 class="header-title">عقارات النخيل</h1>
      <p class="header-sub">كمبوند النخيل · التجمع الأول · القاهرة الجديدة</p>
    </div>

    {{-- Body --}}
    <div class="body">

      <p class="greeting">مرحباً <strong style="color:#E8C97A">{{ $recipient->name }}</strong> 👋</p>
      <p class="intro">
        لديك تنبيه عقاري مفعّل على منصة النخيل — ووجدنا وحدة جديدة تم إضافتها للتو وتطابق معايير بحثك تماماً!
      </p>

      {{-- Property Card --}}
      <div class="prop-card">
        <span class="prop-badge">
          {{ $property->purpose === 'sale' ? '🏷 للبيع' : '🔑 للإيجار' }}
        </span>

        <div class="prop-title">{{ $property->title }}</div>

        <div class="prop-price">
          {{ number_format($property->price) }} ج.م
          @if($property->purpose === 'rent')
            <span style="font-size:0.75rem;color:#8A8070;font-weight:400">
              / {{ $property->price_type === 'monthly' ? 'شهرياً' : 'سنوياً' }}
            </span>
          @endif
        </div>

        <div class="prop-specs">
          @if($property->bedrooms)
            <span class="spec">🛏 {{ $property->bedrooms }} غرف نوم</span>
          @endif
          @if($property->bathrooms)
            <span class="spec">🚿 {{ $property->bathrooms }} حمام</span>
          @endif
          <span class="spec">📐 {{ number_format($property->area) }} م²</span>
          @if($property->floor)
            <span class="spec">🏢 الدور {{ $property->floor }}</span>
          @endif
        </div>

        <div class="prop-tags">
          <span class="tag">{{ $property->finishing_arabic }}</span>
          <span class="tag">{{ $property->furnished_arabic }}</span>
          <span class="tag">{{ $property->type_arabic }}</span>
          @if($property->is_verified)
            <span class="tag" style="color:#52B788;border-color:rgba(82,183,136,0.3)">✅ موثّق</span>
          @endif
        </div>
      </div>

      {{-- CTA --}}
      <div class="cta-wrap">
        <a href="{{ route('properties.show', $property->slug) }}" class="cta-btn">
          عرض تفاصيل الوحدة ←
        </a>
      </div>

      <div class="divider"></div>

      {{-- Contact Info --}}
      @if($property->contact_phone || $property->contact_whatsapp)
      <div class="info-box">
        <p>
          <strong>للتواصل المباشر مع المالك:</strong><br><br>
          @if($property->contact_name)
            👤 {{ $property->contact_name }}<br>
          @endif
          @if($property->contact_phone)
            📞 <a href="tel:{{ $property->contact_phone }}" style="color:#C9A84C">{{ $property->contact_phone }}</a><br>
          @endif
          @if($property->contact_whatsapp)
            💬 <a href="https://wa.me/{{ preg_replace('/\D/', '', $property->contact_whatsapp) }}" style="color:#25D366">واتساب مباشر</a>
          @endif
        </p>
      </div>
      @endif

      {{-- Price Per Meter --}}
      <div class="info-box">
        <p>
          <strong>تحليل السعر:</strong><br><br>
          سعر المتر لهذه الوحدة:
          <strong style="color:#E8C97A">{{ number_format($property->price_per_meter) }} ج.م/م²</strong><br>
          متوسط كمبوند النخيل:
          <strong style="color:#E8C97A">42,500 ج.م/م²</strong><br><br>
          @if($property->price_per_meter <= 42500)
            <span style="color:#52B788">✅ هذه الوحدة بسعر جيد مقارنة بمتوسط الكمبوند</span>
          @else
            <span style="color:#F4A261">⚠️ سعر الوحدة أعلى من متوسط الكمبوند</span>
          @endif
        </p>
      </div>

    </div>

    {{-- Footer --}}
    <div class="footer">
      <p>تلقيت هذا البريد لأنك فعّلت تنبيهاً عقارياً على منصة عقارات النخيل</p>
      <p>
        <a href="{{ route('alerts.index') }}">إدارة تنبيهاتي</a>
        &nbsp;·&nbsp;
        <a href="{{ route('home') }}">الموقع الرسمي</a>
      </p>
      <div class="divider"></div>
      <p>© {{ date('Y') }} عقارات النخيل · التجمع الأول، القاهرة الجديدة</p>
    </div>

  </div>
</div>
</body>
</html>