{{-- FAVORITES --}}
@extends('layouts.app')
@section('title', 'المفضلة')
@section('content')
<div style="padding-top:90px"></div>
<div class="container py-4">
    <h2 class="nk-sec-title mb-4">وحداتي <em>المفضّلة</em></h2>
    @if($favorites->count())
        <div class="row g-3">
            @foreach($favorites as $property)
            <div class="col-12 col-md-6 col-lg-4">
                @include('components.property-card', compact('property'))
            </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $favorites->links('components.pagination') }}</div>
    @else
        <div class="nk-empty-state">
            <div class="nk-empty-icon">❤️</div>
            <h4>قائمتك فارغة</h4>
            <p class="text-muted">احفظ الوحدات التي تعجبك للرجوع إليها لاحقاً</p>
            <a href="{{ route('properties.index') }}" class="nk-btn-gold">تصفح العقارات</a>
        </div>
    @endif
</div>
@endsection
