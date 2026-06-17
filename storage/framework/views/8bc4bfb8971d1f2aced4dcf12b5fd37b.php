<?php $__env->startSection('title', 'مقارنة الوحدات'); ?>

<?php $__env->startSection('content'); ?>
<div style="padding-top: 90px;"></div>
<div class="container py-4">
    <div class="nk-sec-head mb-4">
        <div>
            <h2 class="nk-sec-title">مقارنة <em>الوحدات</em></h2>
            <p class="nk-sec-sub">قارن بين <?php echo e($properties->count()); ?> وحدة جنباً إلى جنب</p>
        </div>
        <?php if($properties->count()): ?>
        <form action="<?php echo e(route('compare.clear')); ?>" method="POST">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button class="nk-btn-outline">مسح الكل</button>
        </form>
        <?php endif; ?>
    </div>

    <?php if($properties->count() < 2): ?>
        <div class="nk-empty-state">
            <div class="nk-empty-icon">⚖️</div>
            <h4>أضف وحدتين على الأقل للمقارنة</h4>
            <p class="text-muted">تصفح العقارات وانقر على أيقونة المقارنة لإضافة وحدات</p>
            <a href="<?php echo e(route('properties.index')); ?>" class="nk-btn-gold">تصفح العقارات</a>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="nk-compare-table">
            <thead>
                <tr>
                    <th>المعيار</th>
                    <?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th>
                        <div class="nk-compare-header">
                            <div class="nk-compare-img">
                                <?php if($p->thumbnail): ?>
                                    <img src="<?php echo e($p->thumbnail); ?>" alt="<?php echo e($p->title); ?>">
                                <?php else: ?>
                                    <div class="nk-compare-placeholder">🏠</div>
                                <?php endif; ?>
                            </div>
                            <div class="nk-compare-name"><?php echo e(Str::limit($p->title, 50)); ?></div>
                            <div class="d-flex gap-1 justify-content-center mt-1">
                                <a href="<?php echo e(route('properties.show', $p->slug)); ?>" class="nk-btn-gold btn-sm">عرض</a>
                                <form action="<?php echo e(route('compare.remove', $p)); ?>" method="POST">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="nk-btn-outline btn-sm">إزالة</button>
                                </form>
                            </div>
                        </div>
                    </th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            </thead>
            <tbody>
                <?php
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
                ?>

                <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="nk-compare-label"><?php echo e($row['label']); ?></td>
                    <?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $val = $p->{$row['field']};
                            $isBest = false;
                            if (!empty($row['raw']) && !empty($row['best'])) {
                                $rawVals = $properties->pluck($row['raw']);
                                $best = $row['best'] === 'min' ? $rawVals->min() : $rawVals->max();
                                $isBest = $p->{$row['raw']} == $best;
                            }
                            $isBool = !empty($row['bool']);
                        ?>
                        <td class="<?php echo e($isBest ? 'nk-compare-best' : ''); ?>">
                            <?php if($isBool): ?>
                                <?php if($val): ?>
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                <?php else: ?>
                                    <i class="bi bi-x-circle text-muted"></i>
                                <?php endif; ?>
                            <?php elseif(!empty($row['format']) && $row['format'] === 'currency'): ?>
                                <?php echo e(number_format($val)); ?> ج.م
                            <?php else: ?>
                                <?php echo e($val ?? '—'); ?>

                            <?php endif; ?>
                            <?php if($isBest): ?> <span class="nk-best-badge">الأفضل</span> <?php endif; ?>
                        </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/mohammed/Desktop/nakheel1/resources/views/pages/compare.blade.php ENDPATH**/ ?>