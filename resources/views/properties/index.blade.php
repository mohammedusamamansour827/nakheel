@extends('layouts.app')

@section('title', 'تصفح العقارات')

@section('content')
<div style="padding-top: 80px;"></div>

<div class="container py-4">
    <div class="row g-4">

        {{-- ── SIDEBAR FILTERS ── --}}
        <div class="col-lg-3">
            <div class="nk-filter-panel">
                <h5 class="nk-filter-title"><i class="bi bi-sliders me-2"></i>فلترة النتائج</h5>
                <form method="GET" action="{{ route('properties.index') }}" id="filterForm">

                    <div class="nk-filter-group">
                        <label class="nk-filter-label">الغرض</label>
                        <div class="d-flex gap-2">
                            <label class="nk-check-pill">
                                <input type="radio" name="purpose" value="" {{ empty($filters['purpose']) ? 'checked' : '' }}>
                                <span>الكل</span>
                            </label>
                            <label class="nk-check-pill">
                                <input type="radio" name="purpose" value="sale" {{ ($filters['purpose'] ?? '') === 'sale' ? 'checked' : '' }}>
                                <span>بيع</span>
                            </label>
                            <label class="nk-check-pill">
                                <input type="radio" name="purpose" value="rent" {{ ($filters['purpose'] ?? '') === 'rent' ? 'checked' : '' }}>
                                <span>إيجار</span>
                            </label>
                        </div>
                    </div>

                    <div class="nk-filter-group">
                        <label class="nk-filter-label">نوع الوحدة</label>
                        <select name="type" class="nk-sel w-100">
                            <option value="">كل الأنواع</option>
                            <option value="apartment" {{ ($filters['type'] ?? '') === 'apartment' ? 'selected' : '' }}>شقة</option>
                            <option value="villa" {{ ($filters['type'] ?? '') === 'villa' ? 'selected' : '' }}>فيلا</option>
                            <option value="duplex" {{ ($filters['type'] ?? '') === 'duplex' ? 'selected' : '' }}>دوبلكس</option>
                            <option value="penthouse" {{ ($filters['type'] ?? '') === 'penthouse' ? 'selected' : '' }}>بنت هاوس</option>
                            <option value="studio" {{ ($filters['type'] ?? '') === 'studio' ? 'selected' : '' }}>ستوديو</option>
                            <option value="townhouse" {{ ($filters['type'] ?? '') === 'townhouse' ? 'selected' : '' }}>تاون هاوس</option>
                        </select>
                    </div>

                    <div class="nk-filter-group">
                        <label class="nk-filter-label">السعر (ج.م)</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="nk-input" placeholder="من"
                                       value="{{ $filters['min_price'] ?? '' }}">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="nk-input" placeholder="إلى"
                                       value="{{ $filters['max_price'] ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="nk-filter-group">
                        <label class="nk-filter-label">المساحة (م²)</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_area" class="nk-input" placeholder="من"
                                       value="{{ $filters['min_area'] ?? '' }}">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_area" class="nk-input" placeholder="إلى"
                                       value="{{ $filters['max_area'] ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="nk-filter-group">
                        <label class="nk-filter-label">عدد الغرف</label>
                        <select name="bedrooms" class="nk-sel w-100">
                            <option value="">أي عدد</option>
                            @foreach(range(1,5) as $n)
                                <option value="{{ $n }}" {{ ($filters['bedrooms'] ?? '') == $n ? 'selected' : '' }}>{{ $n }}{{ $n === 5 ? '+' : '' }} غرف</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="nk-filter-group">
                        <label class="nk-filter-label">التشطيب</label>
                        <select name="finishing" class="nk-sel w-100">
                            <option value="">كل التشطيبات</option>
                            <option value="super_lux" {{ ($filters['finishing'] ?? '') === 'super_lux' ? 'selected' : '' }}>سوبر لوكس</option>
                            <option value="lux" {{ ($filters['finishing'] ?? '') === 'lux' ? 'selected' : '' }}>لوكس</option>
                            <option value="semi_finished" {{ ($filters['finishing'] ?? '') === 'semi_finished' ? 'selected' : '' }}>نصف تشطيب</option>
                            <option value="core_shell" {{ ($filters['finishing'] ?? '') === 'core_shell' ? 'selected' : '' }}>بدون تشطيب</option>
                        </select>
                    </div>

                    <div class="nk-filter-group">
                        <label class="nk-filter-label">الفرش</label>
                        <select name="furnished" class="nk-sel w-100">
                            <option value="">كل الحالات</option>
                            <option value="furnished" {{ ($filters['furnished'] ?? '') === 'furnished' ? 'selected' : '' }}>مفروشة</option>
                            <option value="semi_furnished" {{ ($filters['furnished'] ?? '') === 'semi_furnished' ? 'selected' : '' }}>نصف مفروش</option>
                            <option value="unfurnished" {{ ($filters['furnished'] ?? '') === 'unfurnished' ? 'selected' : '' }}>غير مفروشة</option>
                        </select>
                    </div>

                    <button type="submit" class="nk-btn-gold w-100 mb-2">
                        <i class="bi bi-search me-2"></i>تطبيق الفلاتر
                    </button>
                    <a href="{{ route('properties.index') }}" class="nk-btn-outline w-100 text-center d-block">
                        إعادة تعيين
                    </a>
                </form>
            </div>
        </div>

        {{-- ── RESULTS ── --}}
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="text-muted mb-0">
                    تم العثور على <strong>{{ $properties->total() }}</strong> وحدة
                </p>
                <select class="nk-sel" style="width:auto" onchange="window.location = this.value">
                    <option value="">ترتيب حسب</option>
                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}">الأحدث</option>
                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}">السعر: من الأقل</option>
                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}">السعر: من الأعلى</option>
                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'area']) }}">المساحة</option>
                </select>
            </div>

            @if($properties->count())
                <div class="row g-3">
                    @foreach($properties as $property)
                        <div class="col-12 col-md-6 col-xl-4">
                            @include('components.property-card', compact('property'))
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $properties->links('components.pagination') }}
                </div>
            @else
                <div class="nk-empty-state">
                    <div class="nk-empty-icon">🔍</div>
                    <h4>لا توجد نتائج</h4>
                    <p class="text-muted">جرّب تغيير معايير البحث أو أزل بعض الفلاتر</p>
                    <a href="{{ route('properties.index') }}" class="nk-btn-gold">عرض كل الوحدات</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
