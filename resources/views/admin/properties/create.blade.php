@extends('layouts.admin')
@section('title', isset($property) ? 'تعديل العقار' : 'إضافة عقار جديد')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="admin-page-title mb-0">
        {{ isset($property) ? 'تعديل' : 'إضافة' }} <em>عقار</em>
    </h1>
    <a href="{{ route('admin.properties.index') }}" class="nk-btn-outline">← رجوع</a>
</div>

<form method="POST"
      action="{{ isset($property) ? route('admin.properties.update', $property) : route('admin.properties.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if(isset($property)) @method('PUT') @endif

    <div class="row g-4">

        {{-- Basic Info --}}
        <div class="col-lg-8">
            <div class="admin-card mb-4">
                <div class="admin-card-header"><h5>المعلومات الأساسية</h5></div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="admin-label">عنوان الوحدة (عربي) *</label>
                        <input type="text" name="title" class="nk-input w-100 @error('title') is-invalid @enderror"
                               value="{{ old('title', $property->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="admin-label">عنوان الوحدة (إنجليزي)</label>
                        <input type="text" name="title_en" class="nk-input w-100"
                               value="{{ old('title_en', $property->title_en ?? '') }}">
                    </div>
                    <div class="col-12">
                        <label class="admin-label">وصف الوحدة (عربي) *</label>
                        <textarea name="description" class="nk-input w-100" rows="5" required>{{ old('description', $property->description ?? '') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="admin-label">وصف الوحدة (إنجليزي)</label>
                        <textarea name="description_en" class="nk-input w-100" rows="3">{{ old('description_en', $property->description_en ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Classification --}}
            <div class="admin-card mb-4">
                <div class="admin-card-header"><h5>التصنيف</h5></div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="admin-label">نوع الوحدة *</label>
                        <select name="type" class="nk-sel w-100" required>
                            @foreach(['apartment'=>'شقة','villa'=>'فيلا','duplex'=>'دوبلكس','penthouse'=>'بنت هاوس','studio'=>'ستوديو','townhouse'=>'تاون هاوس'] as $val=>$lbl)
                            <option value="{{ $val }}" {{ old('type', $property->type ?? '') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="admin-label">الغرض *</label>
                        <select name="purpose" class="nk-sel w-100" required>
                            <option value="sale" {{ old('purpose', $property->purpose ?? '') === 'sale' ? 'selected' : '' }}>للبيع</option>
                            <option value="rent" {{ old('purpose', $property->purpose ?? '') === 'rent' ? 'selected' : '' }}>للإيجار</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="admin-label">حالة الوحدة *</label>
                        <select name="status" class="nk-sel w-100" required>
                            <option value="available" {{ old('status', $property->status ?? '') === 'available' ? 'selected' : '' }}>متاح</option>
                            <option value="reserved" {{ old('status', $property->status ?? '') === 'reserved' ? 'selected' : '' }}>محجوز</option>
                            <option value="sold" {{ old('status', $property->status ?? '') === 'sold' ? 'selected' : '' }}>مباع</option>
                            <option value="rented" {{ old('status', $property->status ?? '') === 'rented' ? 'selected' : '' }}>مؤجر</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Pricing & Dimensions --}}
            <div class="admin-card mb-4">
                <div class="admin-card-header"><h5>السعر والمساحة</h5></div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="admin-label">السعر (ج.م) *</label>
                        <input type="number" name="price" class="nk-input w-100" min="0" step="1000"
                               value="{{ old('price', $property->price ?? '') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="admin-label">نوع السعر *</label>
                        <select name="price_type" class="nk-sel w-100">
                            <option value="total" {{ old('price_type', $property->price_type ?? '') === 'total' ? 'selected' : '' }}>إجمالي</option>
                            <option value="monthly" {{ old('price_type', $property->price_type ?? '') === 'monthly' ? 'selected' : '' }}>شهري</option>
                            <option value="yearly" {{ old('price_type', $property->price_type ?? '') === 'yearly' ? 'selected' : '' }}>سنوي</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="admin-label">المساحة (م²) *</label>
                        <input type="number" name="area" class="nk-input w-100" min="0" step="0.5"
                               value="{{ old('area', $property->area ?? '') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="admin-label">غرف النوم *</label>
                        <input type="number" name="bedrooms" class="nk-input w-100" min="0"
                               value="{{ old('bedrooms', $property->bedrooms ?? 0) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="admin-label">الحمامات *</label>
                        <input type="number" name="bathrooms" class="nk-input w-100" min="0"
                               value="{{ old('bathrooms', $property->bathrooms ?? 0) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="admin-label">الدور</label>
                        <input type="number" name="floor" class="nk-input w-100"
                               value="{{ old('floor', $property->floor ?? '') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="admin-label">إجمالي الأدوار</label>
                        <input type="number" name="total_floors" class="nk-input w-100"
                               value="{{ old('total_floors', $property->total_floors ?? '') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="admin-label">عمر العقار (سنة)</label>
                        <input type="number" name="age_years" class="nk-input w-100" min="0"
                               value="{{ old('age_years', $property->age_years ?? 0) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="admin-label">التشطيب *</label>
                        <select name="finishing" class="nk-sel w-100" required>
                            <option value="super_lux" {{ old('finishing', $property->finishing ?? '') === 'super_lux' ? 'selected' : '' }}>سوبر لوكس</option>
                            <option value="lux" {{ old('finishing', $property->finishing ?? '') === 'lux' ? 'selected' : '' }}>لوكس</option>
                            <option value="semi_finished" {{ old('finishing', $property->finishing ?? '') === 'semi_finished' ? 'selected' : '' }}>نصف تشطيب</option>
                            <option value="core_shell" {{ old('finishing', $property->finishing ?? '') === 'core_shell' ? 'selected' : '' }}>بدون تشطيب</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="admin-label">الفرش *</label>
                        <select name="furnished" class="nk-sel w-100" required>
                            <option value="furnished" {{ old('furnished', $property->furnished ?? '') === 'furnished' ? 'selected' : '' }}>مفروشة</option>
                            <option value="semi_furnished" {{ old('furnished', $property->furnished ?? '') === 'semi_furnished' ? 'selected' : '' }}>نصف مفروش</option>
                            <option value="unfurnished" {{ old('furnished', $property->furnished ?? '') === 'unfurnished' ? 'selected' : '' }}>غير مفروشة</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Amenities --}}
            <div class="admin-card mb-4">
                <div class="admin-card-header"><h5>المميزات والخدمات</h5></div>
                <div class="row g-3">
                    @foreach([
                        'has_garden'=>'حديقة خاصة', 'has_roof'=>'سطح خاص',
                        'has_elevator'=>'أسانسير', 'has_parking'=>'موقف سيارة',
                        'has_security'=>'أمن وحراسة', 'has_club_access'=>'كلوب هاوس',
                        'has_pool'=>'حمام سباحة', 'has_gym'=>'جيم',
                        'has_balcony'=>'بلكونة', 'has_storage'=>'مخزن',
                    ] as $field => $label)
                    <div class="col-6 col-md-4 col-lg-3">
                        <label class="nk-check-pill w-100">
                            <input type="checkbox" name="{{ $field }}" value="1"
                                   {{ old($field, $property->{$field} ?? false) ? 'checked' : '' }}>
                            <span>{{ $label }}</span>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Images --}}
            <div class="admin-card mb-4">
                <div class="admin-card-header"><h5>الصور</h5></div>
                @if(isset($property) && $property->images->count())
                <div class="row g-2 mb-3">
                    @foreach($property->images as $img)
                    <div class="col-4 col-md-3 position-relative">
                        <img src="{{ $img->url }}" class="w-100 rounded" style="height:90px;object-fit:cover" alt="">
                        <form action="{{ route('admin.properties.images.destroy', [$property, $img]) }}" method="POST"
                              class="position-absolute top-0 end-0 m-1">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm p-0 px-1"><i class="bi bi-x"></i></button>
                        </form>
                    </div>
                    @endforeach
                </div>
                @endif
                <div class="admin-upload-zone" id="uploadZone">
                    <i class="bi bi-cloud-upload" style="font-size:2rem;color:var(--gold)"></i>
                    <p class="mt-2 mb-1">اسحب الصور هنا أو انقر للاختيار</p>
                    <p class="text-muted small">JPG, PNG, WEBP — حتى 5MB لكل صورة</p>
                    <input type="file" name="images[]" id="imageInput" multiple accept="image/*" style="display:none">
                </div>
                <div id="imagePreview" class="row g-2 mt-2"></div>
            </div>
        </div>

        {{-- Right Sidebar --}}
        <div class="col-lg-4">
            {{-- Contact Info --}}
            <div class="admin-card mb-4">
                <div class="admin-card-header"><h5>معلومات التواصل</h5></div>
                <div class="d-flex flex-column gap-3">
                    <div>
                        <label class="admin-label">اسم المالك / الوسيط</label>
                        <input type="text" name="contact_name" class="nk-input w-100"
                               value="{{ old('contact_name', $property->contact_name ?? '') }}">
                    </div>
                    <div>
                        <label class="admin-label">رقم الهاتف</label>
                        <input type="text" name="contact_phone" class="nk-input w-100"
                               value="{{ old('contact_phone', $property->contact_phone ?? '') }}">
                    </div>
                    <div>
                        <label class="admin-label">رقم الواتساب</label>
                        <input type="text" name="contact_whatsapp" class="nk-input w-100"
                               value="{{ old('contact_whatsapp', $property->contact_whatsapp ?? '') }}">
                    </div>
                </div>
            </div>

            {{-- Publishing --}}
            <div class="admin-card mb-4">
                <div class="admin-card-header"><h5>النشر</h5></div>
                <div class="d-flex flex-column gap-3">
                    <label class="d-flex align-items-center gap-2 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                               {{ old('is_active', $property->is_active ?? true) ? 'checked' : '' }}
                               class="form-check-input">
                        <span>نشر على الموقع</span>
                    </label>
                    <label class="d-flex align-items-center gap-2 cursor-pointer">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1"
                               {{ old('is_featured', $property->is_featured ?? false) ? 'checked' : '' }}
                               class="form-check-input">
                        <span>⭐ عرض مميّز</span>
                    </label>
                    <label class="d-flex align-items-center gap-2 cursor-pointer">
                        <input type="hidden" name="is_verified" value="0">
                        <input type="checkbox" name="is_verified" value="1"
                               {{ old('is_verified', $property->is_verified ?? false) ? 'checked' : '' }}
                               class="form-check-input">
                        <span>✅ موثّق</span>
                    </label>
                </div>
            </div>

            {{-- SEO --}}
            <div class="admin-card mb-4">
                <div class="admin-card-header"><h5>SEO</h5></div>
                <div class="d-flex flex-column gap-3">
                    <div>
                        <label class="admin-label">Meta Title</label>
                        <input type="text" name="meta_title" class="nk-input w-100"
                               value="{{ old('meta_title', $property->meta_title ?? '') }}" maxlength="255">
                    </div>
                    <div>
                        <label class="admin-label">Meta Description</label>
                        <textarea name="meta_description" class="nk-input w-100" rows="3" maxlength="500">{{ old('meta_description', $property->meta_description ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <button type="submit" class="nk-btn-gold w-100">
                <i class="bi bi-check-lg me-2"></i>
                {{ isset($property) ? 'حفظ التعديلات' : 'إضافة العقار' }}
            </button>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
document.getElementById('uploadZone').addEventListener('click', () => document.getElementById('imageInput').click());
document.getElementById('imageInput').addEventListener('change', function() {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    [...this.files].forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const col = document.createElement('div');
            col.className = 'col-4';
            col.innerHTML = `<img src="${e.target.result}" class="w-100 rounded" style="height:80px;object-fit:cover">`;
            preview.appendChild(col);
        };
        reader.readAsDataURL(file);
    });
});
</script>
@endpush
