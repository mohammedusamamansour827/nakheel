@extends('layouts.admin')
@section('title', 'لوحة الإدارة')

@section('content')
<h1 class="admin-page-title">لوحة <em>الإدارة</em></h1>

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
    @foreach([
        ['label'=>'إجمالي العقارات','val'=>$stats['total_properties'],'icon'=>'house','color'=>'gold'],
        ['label'=>'عقارات للبيع','val'=>$stats['for_sale'],'icon'=>'tag','color'=>'blue'],
        ['label'=>'عقارات للإيجار','val'=>$stats['for_rent'],'icon'=>'key','color'=>'green'],
        ['label'=>'إجمالي المستخدمين','val'=>$stats['total_users'],'icon'=>'people','color'=>'purple'],
        ['label'=>'إجمالي المشاهدات','val'=>number_format($stats['total_views']),'icon'=>'eye','color'=>'teal'],
        ['label'=>'عروض مميّزة','val'=>$stats['featured'],'icon'=>'star','color'=>'orange'],
    ] as $card)
    <div class="col-6 col-lg-2">
        <div class="admin-stat-card color-{{ $card['color'] }}">
            <i class="bi bi-{{ $card['icon'] }}"></i>
            <div class="admin-stat-val">{{ $card['val'] }}</div>
            <div class="admin-stat-lbl">{{ $card['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4 mb-4">
    {{-- Monthly Chart --}}
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5>الإضافات الشهرية {{ now()->year }}</h5>
            </div>
            <canvas id="monthlyChart" height="80"></canvas>
        </div>
    </div>

    {{-- Type Distribution --}}
    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5>توزيع أنواع العقارات</h5>
            </div>
            <canvas id="typeChart" height="160"></canvas>
        </div>
    </div>
</div>

{{-- Recent Properties --}}
<div class="admin-card">
    <div class="admin-card-header d-flex justify-content-between">
        <h5>أحدث العقارات المضافة</h5>
        <a href="{{ route('admin.properties.index') }}" class="nk-btn-gold btn-sm">عرض الكل</a>
    </div>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>العنوان</th>
                    <th>النوع</th>
                    <th>الغرض</th>
                    <th>السعر</th>
                    <th>الحالة</th>
                    <th>المشاهدات</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentProperties as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>
                        <a href="{{ route('properties.show', $p->slug) }}" class="text-gold text-decoration-none">
                            {{ Str::limit($p->title, 45) }}
                        </a>
                    </td>
                    <td><span class="nk-tag">{{ $p->type_arabic }}</span></td>
                    <td><span class="nk-cbadge nk-cbadge-{{ $p->purpose }} d-inline-block">{{ $p->purpose_arabic }}</span></td>
                    <td>{{ $p->price_formatted }}</td>
                    <td>
                        <span class="admin-status admin-status-{{ $p->status }}">
                            @switch($p->status)
                                @case('available') متاح @break
                                @case('sold') مباع @break
                                @case('rented') مؤجر @break
                                @case('reserved') محجوز @break
                            @endswitch
                        </span>
                    </td>
                    <td>{{ number_format($p->views_count) }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.properties.edit', $p) }}" class="admin-action-btn">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.properties.destroy', $p) }}" method="POST"
                                  onsubmit="return confirm('هل أنت متأكد من حذف هذا العقار؟')">
                                @csrf @method('DELETE')
                                <button class="admin-action-btn danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Monthly Chart
const monthlyData = @json($monthlyData->keyBy('month'));
const months = ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'];
const monthVals = months.map((_, i) => monthlyData[i+1]?.count || 0);

new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'عقارات مضافة',
            data: monthVals,
            backgroundColor: 'rgba(201,168,76,0.3)',
            borderColor: '#C9A84C',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { labels: { color: '#E8E0D0' } } },
        scales: {
            x: { ticks: { color: '#8A8070' }, grid: { color: 'rgba(255,255,255,0.05)' } },
            y: { ticks: { color: '#8A8070' }, grid: { color: 'rgba(255,255,255,0.05)' } }
        }
    }
});

// Type Distribution Chart
const typeData = @json($typeDistribution);
new Chart(document.getElementById('typeChart'), {
    type: 'doughnut',
    data: {
        labels: typeData.map(t => ({apartment:'شقة',villa:'فيلا',duplex:'دوبلكس',penthouse:'بنت هاوس',studio:'ستوديو',townhouse:'تاون هاوس'}[t.type]||t.type)),
        datasets: [{
            data: typeData.map(t => t.count),
            backgroundColor: ['#C9A84C','#4CAF50','#2196F3','#9C27B0','#FF5722','#009688'],
            borderColor: '#141410',
            borderWidth: 3,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { color: '#E8E0D0', padding: 12 } } }
    }
});
</script>
@endpush
