@extends('layouts.app')
@section('title', 'مقارنة الوحدات')

@section('content')
<div style="padding-top: 90px;"></div>
<div class="container py-4">
    <div class="nk-sec-head mb-4">
        <div>
            <h2 class="nk-sec-title">مقارنة <em>الوحدات</em></h2>
            <p class="nk-sec-sub">قارن بين {{ $properties->count() }} وحدة جنباً إلى جنب</p>
        </div>
        @if($properties->count())
        <form action="{{ route('compare.clear') }}" method="POST">
            @csrf @method('DELETE')
            <button class="nk-btn-outline">مسح الكل</button>
        </form>
        @endif
    </div>

    @if($properties->count() < 2)
        <div class="nk-empty-state">
            <div class="nk-empty-icon">⚖️</div>
            <h4>أضف وحدتين على الأقل للمقارنة</h4>
            <p class="text-muted">تصفح العقارات وانقر على أيقونة المقارنة لإضافة وحدات</p>
            <a href="{{ route('properties.index') }}" class="nk-btn-gold">تصفح العقارات</a>
        </div>
    @else
    <div class="table-responsive">
        <table class="nk-compare-table">
            <thead>
                <tr>
                    <th>المعيار</th>
                    @foreach($properties as $p)
                    <th>
                        <div class="nk-compare-header">
                            <div class="nk-compare-img">
                                @if($p->thumbnail)
                                    <img src="{{ $p->thumbnail }}" alt="{{ $p->title }}">
                                @else
                                    <div class="nk-compare-placeholder">🏠</div>
                                @endif
                            </div>
                            <div class="nk-compare-name">{{ Str::limit($p->title, 50) }}</div>
                            <div class="d-flex gap-1 justify-content-center mt-1">
                                <a href="{{ route('properties.show', $p->slug) }}" class="nk-btn-gold btn-sm">عرض</a>
                                <form action="{{ route('compare.remove', $p) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="nk-btn-outline btn-sm">إزالة</button>
                                </form>
                            </div>
                        </div>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @php
                    $rows = [
                        ['label' => 'السعر', 'field' => 'price_formatted', 'best' => 'min', 'raw' => 'price'],
                        ['label' => 'الغرض', 'field' => 'purpose_arabic'],
                        ['label' => 'النوع', 'field' => 'type_arabic'],
                        ['label' => 'المساحة (م²)', 'field' => 'area', 'best' => 'max', 'raw' => 'area'],
                        ['label' => 'غرف النوم', 'field' => 'bedrooms', 'best' => 'max', 'raw' => 'bedrooms'],
                        ['label' => 'الحمامات', 'field' => 'bathrooms', 'best' => 'max', 'raw' => 'bathrooms'],
                        ['label' => 'الدور', 'field' => 'floor'],
                        ['label' => 'التشطيب', 'field' => 'finishing_arabic'],
                        ['label' => 'الفرش', 'field' => 'furnished_arabic'],
                        ['label' => 'سعر المتر', 'field' => 'price_per_meter', 'best' => 'min', 'raw' => 'price_per_meter', 'format' => 'currency'],
                        ['label' => 'حديقة', 'field' => 'has_garden', 'bool' => true],
                        ['label' => 'أسانسير', 'field' => 'has_elevator', 'bool' => true],
                        ['label' => 'موقف سيارة', 'field' => 'has_parking', 'bool' => true],
                        ['label' => 'حمام سباحة', 'field' => 'has_pool', 'bool' => true],
                        ['label' => 'كلوب هاوس', 'field' => 'has_club_access', 'bool' => true],
                    ];
                @endphp

                @foreach($rows as $row)
                <tr>
                    <td class="nk-compare-label">{{ $row['label'] }}</td>
                    @foreach($properties as $p)
                        @php
                            $val = $p->{$row['field']};
                            $isBest = false;
                            if (!empty($row['raw']) && !empty($row['best'])) {
                                $rawVals = $properties->pluck($row['raw']);
                                $best = $row['best'] === 'min' ? $rawVals->min() : $rawVals->max();
                                $isBest = $p->{$row['raw']} == $best;
                            }
                            $isBool = !empty($row['bool']);
                        @endphp
                        <td class="{{ $isBest ? 'nk-compare-best' : '' }}">
                            @if($isBool)
                                @if($val)
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                @else
                                    <i class="bi bi-x-circle text-muted"></i>
                                @endif
                            @elseif(!empty($row['format']) && $row['format'] === 'currency')
                                {{ number_format($val) }} ج.م
                            @else
                                {{ $val ?? '—' }}
                            @endif
                            @if($isBest) <span class="nk-best-badge">الأفضل</span> @endif
                        </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
