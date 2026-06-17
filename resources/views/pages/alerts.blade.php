@extends('layouts.app')
@section('title', 'تنبيهاتي العقارية')
@section('content')
<div style="padding-top:90px"></div>
<div class="container py-4">
    <div class="row g-4">

        {{-- Create Alert --}}
        <div class="col-lg-5">
            <div class="nk-filter-panel">
                <h4 class="nk-filter-title mb-4"><i class="bi bi-bell-plus me-2"></i>إنشاء تنبيه جديد</h4>
                <form method="POST" action="{{ route('alerts.store') }}">
                    @csrf
                    <div class="nk-filter-group">
                        <label class="nk-filter-label">نوع الوحدة</label>
                        <select name="type" class="nk-sel w-100">
                            <option value="any">أي نوع</option>
                            <option value="apartment">شقة</option>
                            <option value="villa">فيلا</option>
                            <option value="duplex">دوبلكس</option>
                            <option value="penthouse">بنت هاوس</option>
                        </select>
                    </div>
                    <div class="nk-filter-group">
                        <label class="nk-filter-label">الغرض</label>
                        <div class="d-flex gap-2">
                            <label class="nk-check-pill"><input type="radio" name="purpose" value="any" checked><span>الكل</span></label>
                            <label class="nk-check-pill"><input type="radio" name="purpose" value="sale"><span>بيع</span></label>
                            <label class="nk-check-pill"><input type="radio" name="purpose" value="rent"><span>إيجار</span></label>
                        </div>
                    </div>
                    <div class="nk-filter-group">
                        <label class="nk-filter-label">نطاق السعر (ج.م)</label>
                        <div class="row g-2">
                            <div class="col-6"><input type="number" name="min_price" class="nk-input" placeholder="من"></div>
                            <div class="col-6"><input type="number" name="max_price" class="nk-input" placeholder="إلى"></div>
                        </div>
                    </div>
                    <div class="nk-filter-group">
                        <label class="nk-filter-label">الحد الأدنى لعدد الغرف</label>
                        <select name="min_bedrooms" class="nk-sel w-100">
                            <option value="">أي عدد</option>
                            @foreach(range(1,5) as $n)
                                <option value="{{ $n }}">{{ $n }}+ غرف</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="nk-filter-group">
                        <label class="nk-filter-label">التشطيب</label>
                        <select name="finishing" class="nk-sel w-100">
                            <option value="any">أي تشطيب</option>
                            <option value="super_lux">سوبر لوكس</option>
                            <option value="lux">لوكس</option>
                            <option value="semi_finished">نصف تشطيب</option>
                        </select>
                    </div>
                    <button type="submit" class="nk-btn-gold w-100">
                        <i class="bi bi-bell me-2"></i>إنشاء التنبيه
                    </button>
                </form>
            </div>
        </div>

        {{-- Existing Alerts --}}
        <div class="col-lg-7">
            <h4 class="nk-sec-title mb-4">تنبيهاتي الحالية <em>({{ $alerts->count() }})</em></h4>
            @forelse($alerts as $alert)
            <div class="nk-alert-item mb-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="nk-alert-badges mb-2">
                            <span class="nk-tag">{{ $alert->type === 'any' ? 'كل الأنواع' : $alert->type }}</span>
                            <span class="nk-tag">{{ $alert->purpose === 'any' ? 'بيع وإيجار' : ($alert->purpose === 'sale' ? 'للبيع' : 'للإيجار') }}</span>
                            @if($alert->min_bedrooms)
                                <span class="nk-tag">{{ $alert->min_bedrooms }}+ غرف</span>
                            @endif
                        </div>
                        <p class="text-muted small mb-0">
                            @if($alert->min_price || $alert->max_price)
                                السعر:
                                @if($alert->min_price) من {{ number_format($alert->min_price) }} ج.م @endif
                                @if($alert->max_price) حتى {{ number_format($alert->max_price) }} ج.م @endif
                            @else
                                أي سعر
                            @endif
                        </p>
                        @if($alert->last_notified_at)
                            <p class="text-muted small mb-0">آخر إشعار: {{ $alert->last_notified_at->diffForHumans() }}</p>
                        @endif
                    </div>
                    <form action="{{ route('alerts.destroy', $alert) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="nk-icon-action text-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
            @empty
                <div class="nk-empty-state" style="min-height:200px">
                    <div class="nk-empty-icon">🔔</div>
                    <p class="text-muted">لا توجد تنبيهات حتى الآن. أنشئ تنبيهك الأول!</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
