<?php $__env->startSection('title', 'تصفح العقارات'); ?>

<?php $__env->startSection('content'); ?>
<div style="padding-top: 80px;"></div>

<div class="container py-4">
    <div class="row g-4">

        
        <div class="col-lg-3">
            <div class="nk-filter-panel">
                <h5 class="nk-filter-title"><i class="bi bi-sliders me-2"></i>فلترة النتائج</h5>
                <form method="GET" action="<?php echo e(route('properties.index')); ?>" id="filterForm">

                    <div class="nk-filter-group">
                        <label class="nk-filter-label">الغرض</label>
                        <div class="d-flex gap-2">
                            <label class="nk-check-pill">
                                <input type="radio" name="purpose" value="" <?php echo e(empty($filters['purpose']) ? 'checked' : ''); ?>>
                                <span>الكل</span>
                            </label>
                            <label class="nk-check-pill">
                                <input type="radio" name="purpose" value="sale" <?php echo e(($filters['purpose'] ?? '') === 'sale' ? 'checked' : ''); ?>>
                                <span>بيع</span>
                            </label>
                            <label class="nk-check-pill">
                                <input type="radio" name="purpose" value="rent" <?php echo e(($filters['purpose'] ?? '') === 'rent' ? 'checked' : ''); ?>>
                                <span>إيجار</span>
                            </label>
                        </div>
                    </div>

                    <div class="nk-filter-group">
                        <label class="nk-filter-label">نوع الوحدة</label>
                        <select name="type" class="nk-sel w-100">
                            <option value="">كل الأنواع</option>
                            <option value="apartment" <?php echo e(($filters['type'] ?? '') === 'apartment' ? 'selected' : ''); ?>>شقة</option>
                            <option value="villa" <?php echo e(($filters['type'] ?? '') === 'villa' ? 'selected' : ''); ?>>فيلا</option>
                            <option value="duplex" <?php echo e(($filters['type'] ?? '') === 'duplex' ? 'selected' : ''); ?>>دوبلكس</option>
                            <option value="penthouse" <?php echo e(($filters['type'] ?? '') === 'penthouse' ? 'selected' : ''); ?>>بنت هاوس</option>
                            <option value="studio" <?php echo e(($filters['type'] ?? '') === 'studio' ? 'selected' : ''); ?>>ستوديو</option>
                            <option value="townhouse" <?php echo e(($filters['type'] ?? '') === 'townhouse' ? 'selected' : ''); ?>>تاون هاوس</option>
                        </select>
                    </div>

                    <div class="nk-filter-group">
                        <label class="nk-filter-label">السعر (ج.م)</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="nk-input" placeholder="من"
                                       value="<?php echo e($filters['min_price'] ?? ''); ?>">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="nk-input" placeholder="إلى"
                                       value="<?php echo e($filters['max_price'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="nk-filter-group">
                        <label class="nk-filter-label">المساحة (م²)</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_area" class="nk-input" placeholder="من"
                                       value="<?php echo e($filters['min_area'] ?? ''); ?>">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_area" class="nk-input" placeholder="إلى"
                                       value="<?php echo e($filters['max_area'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="nk-filter-group">
                        <label class="nk-filter-label">عدد الغرف</label>
                        <select name="bedrooms" class="nk-sel w-100">
                            <option value="">أي عدد</option>
                            <?php $__currentLoopData = range(1,5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($n); ?>" <?php echo e(($filters['bedrooms'] ?? '') == $n ? 'selected' : ''); ?>><?php echo e($n); ?><?php echo e($n === 5 ? '+' : ''); ?> غرف</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="nk-filter-group">
                        <label class="nk-filter-label">التشطيب</label>
                        <select name="finishing" class="nk-sel w-100">
                            <option value="">كل التشطيبات</option>
                            <option value="super_lux" <?php echo e(($filters['finishing'] ?? '') === 'super_lux' ? 'selected' : ''); ?>>سوبر لوكس</option>
                            <option value="lux" <?php echo e(($filters['finishing'] ?? '') === 'lux' ? 'selected' : ''); ?>>لوكس</option>
                            <option value="semi_finished" <?php echo e(($filters['finishing'] ?? '') === 'semi_finished' ? 'selected' : ''); ?>>نصف تشطيب</option>
                            <option value="core_shell" <?php echo e(($filters['finishing'] ?? '') === 'core_shell' ? 'selected' : ''); ?>>بدون تشطيب</option>
                        </select>
                    </div>

                    <div class="nk-filter-group">
                        <label class="nk-filter-label">الفرش</label>
                        <select name="furnished" class="nk-sel w-100">
                            <option value="">كل الحالات</option>
                            <option value="furnished" <?php echo e(($filters['furnished'] ?? '') === 'furnished' ? 'selected' : ''); ?>>مفروشة</option>
                            <option value="semi_furnished" <?php echo e(($filters['furnished'] ?? '') === 'semi_furnished' ? 'selected' : ''); ?>>نصف مفروش</option>
                            <option value="unfurnished" <?php echo e(($filters['furnished'] ?? '') === 'unfurnished' ? 'selected' : ''); ?>>غير مفروشة</option>
                        </select>
                    </div>

                    <button type="submit" class="nk-btn-gold w-100 mb-2">
                        <i class="bi bi-search me-2"></i>تطبيق الفلاتر
                    </button>
                    <a href="<?php echo e(route('properties.index')); ?>" class="nk-btn-outline w-100 text-center d-block">
                        إعادة تعيين
                    </a>
                </form>
            </div>
        </div>

        
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="text-muted mb-0">
                    تم العثور على <strong><?php echo e($properties->total()); ?></strong> وحدة
                </p>
                <select class="nk-sel" style="width:auto" onchange="window.location = this.value">
                    <option value="">ترتيب حسب</option>
                    <option value="<?php echo e(request()->fullUrlWithQuery(['sort' => 'newest'])); ?>">الأحدث</option>
                    <option value="<?php echo e(request()->fullUrlWithQuery(['sort' => 'price_asc'])); ?>">السعر: من الأقل</option>
                    <option value="<?php echo e(request()->fullUrlWithQuery(['sort' => 'price_desc'])); ?>">السعر: من الأعلى</option>
                    <option value="<?php echo e(request()->fullUrlWithQuery(['sort' => 'area'])); ?>">المساحة</option>
                </select>
            </div>

            <?php if($properties->count()): ?>
                <div class="row g-3">
                    <?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-12 col-md-6 col-xl-4">
                            <?php echo $__env->make('components.property-card', compact('property'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="mt-4">
                    <?php echo e($properties->links('components.pagination')); ?>

                </div>
            <?php else: ?>
                <div class="nk-empty-state">
                    <div class="nk-empty-icon">🔍</div>
                    <h4>لا توجد نتائج</h4>
                    <p class="text-muted">جرّب تغيير معايير البحث أو أزل بعض الفلاتر</p>
                    <a href="<?php echo e(route('properties.index')); ?>" class="nk-btn-gold">عرض كل الوحدات</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/mohammed/Desktop/nakheel1/resources/views/properties/index.blade.php ENDPATH**/ ?>