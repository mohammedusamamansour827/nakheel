@extends('layouts.admin')
@section('title', 'إدارة العقارات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="admin-page-title mb-0">إدارة <em>العقارات</em></h1>
    <a href="{{ route('admin.properties.create') }}" class="nk-btn-gold">
        <i class="bi bi-plus-lg me-1"></i>إضافة عقار جديد
    </a>
</div>

{{-- Filters --}}
<div class="admin-card mb-4">
    <form method="GET" class="row g-2">
        <div class="col-md-4">
            <input type="text" name="search" class="nk-input w-100" placeholder="ابحث بالعنوان..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <select name="type" class="nk-sel w-100">
                <option value="">كل الأنواع</option>
                <option value="apartment">شقة</option>
                <option value="villa">فيلا</option>
                <option value="duplex">دوبلكس</option>
                <option value="penthouse">بنت هاوس</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="purpose" class="nk-sel w-100">
                <option value="">الكل</option>
                <option value="sale">للبيع</option>
                <option value="rent">للإيجار</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="nk-sel w-100">
                <option value="">كل الحالات</option>
                <option value="available">متاح</option>
                <option value="sold">مباع</option>
                <option value="rented">مؤجر</option>
                <option value="reserved">محجوز</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="nk-btn-gold w-100">بحث</button>
        </div>
    </form>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الصورة</th>
                    <th>العنوان</th>
                    <th>النوع</th>
                    <th>الغرض</th>
                    <th>السعر</th>
                    <th>المساحة</th>
                    <th>الحالة</th>
                    <th>مميّز</th>
                    <th>المشاهدات</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($properties as $p)
                <tr>
                    <td class="text-muted">{{ $p->id }}</td>
                    <td>
                        @if($p->thumbnail)
                            <img src="{{ $p->thumbnail }}" alt="" class="admin-thumb">
                        @else
                            <div class="admin-thumb-placeholder">🏠</div>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('properties.show', $p->slug) }}" target="_blank" class="text-gold text-decoration-none">
                            {{ Str::limit($p->title, 50) }}
                        </a>
                    </td>
                    <td><span class="nk-tag">{{ $p->type_arabic }}</span></td>
                    <td>
                        <span class="nk-cbadge nk-cbadge-{{ $p->purpose }} d-inline-block">
                            {{ $p->purpose_arabic }}
                        </span>
                    </td>
                    <td class="text-gold fw-bold">{{ $p->price_formatted }}</td>
                    <td>{{ number_format($p->area) }} م²</td>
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
                    <td>
                        <form action="{{ route('admin.properties.toggle-featured', $p) }}" method="POST">
                            @csrf
                            <button class="admin-toggle {{ $p->is_featured ? 'on' : 'off' }}">
                                <i class="bi bi-star{{ $p->is_featured ? '-fill' : '' }}"></i>
                            </button>
                        </form>
                    </td>
                    <td>{{ number_format($p->views_count) }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.properties.edit', $p) }}" class="admin-action-btn" title="تعديل">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="{{ route('properties.show', $p->slug) }}" target="_blank" class="admin-action-btn" title="معاينة">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form action="{{ route('admin.properties.destroy', $p) }}" method="POST"
                                  onsubmit="return confirm('هل أنت متأكد؟')">
                                @csrf @method('DELETE')
                                <button class="admin-action-btn danger" title="حذف"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="11" class="text-center text-muted py-5">لا توجد عقارات</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $properties->links('components.pagination') }}</div>
</div>
@endsection
