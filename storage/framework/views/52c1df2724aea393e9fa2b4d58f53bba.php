<?php $__env->startSection('title', 'إدارة العقارات'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="admin-page-title mb-0">إدارة <em>العقارات</em></h1>
    <a href="<?php echo e(route('admin.properties.create')); ?>" class="nk-btn-gold">
        <i class="bi bi-plus-lg me-1"></i>إضافة عقار جديد
    </a>
</div>


<div class="admin-card mb-4">
    <form method="GET" class="row g-2">
        <div class="col-md-4">
            <input type="text" name="search" class="nk-input w-100" placeholder="ابحث بالعنوان..." value="<?php echo e(request('search')); ?>">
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
                <?php $__empty_1 = true; $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-muted"><?php echo e($p->id); ?></td>
                    <td>
                        <?php if($p->thumbnail): ?>
                            <img src="<?php echo e($p->thumbnail); ?>" alt="" class="admin-thumb">
                        <?php else: ?>
                            <div class="admin-thumb-placeholder">🏠</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?php echo e(route('properties.show', $p->slug)); ?>" target="_blank" class="text-gold text-decoration-none">
                            <?php echo e(Str::limit($p->title, 50)); ?>

                        </a>
                    </td>
                    <td><span class="nk-tag"><?php echo e($p->type_arabic); ?></span></td>
                    <td>
                        <span class="nk-cbadge nk-cbadge-<?php echo e($p->purpose); ?> d-inline-block">
                            <?php echo e($p->purpose_arabic); ?>

                        </span>
                    </td>
                    <td class="text-gold fw-bold"><?php echo e($p->price_formatted); ?></td>
                    <td><?php echo e(number_format($p->area)); ?> م²</td>
                    <td>
                        <span class="admin-status admin-status-<?php echo e($p->status); ?>">
                            <?php switch($p->status):
                                case ('available'): ?> متاح <?php break; ?>
                                <?php case ('sold'): ?> مباع <?php break; ?>
                                <?php case ('rented'): ?> مؤجر <?php break; ?>
                                <?php case ('reserved'): ?> محجوز <?php break; ?>
                            <?php endswitch; ?>
                        </span>
                    </td>
                    <td>
                        <form action="<?php echo e(route('admin.properties.toggle-featured', $p)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button class="admin-toggle <?php echo e($p->is_featured ? 'on' : 'off'); ?>">
                                <i class="bi bi-star<?php echo e($p->is_featured ? '-fill' : ''); ?>"></i>
                            </button>
                        </form>
                    </td>
                    <td><?php echo e(number_format($p->views_count)); ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="<?php echo e(route('admin.properties.edit', $p)); ?>" class="admin-action-btn" title="تعديل">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?php echo e(route('properties.show', $p->slug)); ?>" target="_blank" class="admin-action-btn" title="معاينة">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form action="<?php echo e(route('admin.properties.destroy', $p)); ?>" method="POST"
                                  onsubmit="return confirm('هل أنت متأكد؟')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="admin-action-btn danger" title="حذف"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="11" class="text-center text-muted py-5">لا توجد عقارات</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="p-3"><?php echo e($properties->links('components.pagination')); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/mohammed/Desktop/nakheel1/resources/views/admin/properties/index.blade.php ENDPATH**/ ?>