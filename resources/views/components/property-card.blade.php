<div class="nk-prop-card {{ $featured ?? false ? 'featured' : '' }}">
    {{-- Image --}}
    <a href="{{ route('properties.show', $property->slug) }}" class="nk-card-img-wrap">
    @if($property->thumbnail)
        <img src="{{ $property->thumbnail }}"
             alt="{{ $property->title }}"
             loading="lazy"
             style="width:100%;height:100%;object-fit:cover">
    @else
        <div class="nk-card-img-placeholder" style="
            height:100%;
            background:linear-gradient(135deg,#1A1510,#252015);
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            gap:8px;
        ">
            <span style="font-size:2.5rem">
                @switch($property->type)
                    @case('villa') 🏡 @break
                    @case('penthouse') 🏙 @break
                    @case('duplex') 🏢 @break
                    @case('studio') 🛋 @break
                    @case('townhouse') 🏘 @break
                    @default 🏠
                @endswitch
            </span>
            <span style="font-size:0.72rem;color:#5A5040;font-weight:600">لا توجد صور</span>
        </div>
    @endif

    {{-- Badges --}}
    <span class="nk-cbadge nk-cbadge-{{ $property->purpose }}">
        {{ $property->purpose === 'sale' ? 'للبيع' : 'للإيجار' }}
    </span>
    @if(isset($featured) && $featured)
        <span class="nk-cbadge-featured">⭐ مميّزة</span>
    @endif
    @if($property->is_verified)
        <span class="nk-cbadge-verified">
            <i class="bi bi-patch-check-fill"></i> موثّق
        </span>
    @endif
</a>

    {{-- Body --}}
    <div class="nk-card-body">
        <div class="nk-card-type">{{ $property->type_arabic }} · الدور {{ $property->floor ?? '—' }}</div>
        <h3 class="nk-card-title">
            <a href="{{ route('properties.show', $property->slug) }}">{{ $property->title }}</a>
        </h3>
        <div class="nk-card-price">
            {{ $property->price_formatted }}
            @if($property->purpose === 'rent')
                <span>/ {{ $property->price_type === 'monthly' ? 'شهر' : 'سنة' }}</span>
            @endif
        </div>

        <div class="nk-card-specs">
            @if($property->bedrooms)
                <span class="nk-spec"><i class="bi bi-door-open"></i> {{ $property->bedrooms }} غرف</span>
            @endif
            @if($property->bathrooms)
                <span class="nk-spec"><i class="bi bi-droplet"></i> {{ $property->bathrooms }} حمام</span>
            @endif
            <span class="nk-spec"><i class="bi bi-bounding-box"></i> {{ number_format($property->area) }} م²</span>
        </div>

        <div class="nk-card-footer">
            <div class="d-flex gap-1 flex-wrap">
                <span class="nk-tag">{{ $property->finishing_arabic }}</span>
                <span class="nk-tag">{{ $property->furnished_arabic }}</span>
            </div>
            <div class="d-flex gap-1">
                {{-- Favorite --}}
                @auth
                    <form action="{{ route('favorites.toggle', $property) }}" method="POST">
                        @csrf
                        <button type="submit" class="nk-icon-action" title="حفظ">
                            <i class="bi bi-heart{{ $property->isFavoritedBy(auth()->user()) ? '-fill text-gold' : '' }}"></i>
                        </button>
                    </form>
                @endauth
                {{-- Compare --}}
                <form action="{{ route('compare.add', $property) }}" method="POST">
                    @csrf
                    <button type="submit" class="nk-icon-action" title="مقارنة">
                        <i class="bi bi-bar-chart"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
