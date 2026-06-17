<?php $__env->startSection('title', 'لوحة الإدارة'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="admin-page-title">لوحة <em>الإدارة</em></h1>


<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['label'=>'إجمالي العقارات','val'=>$stats['total_properties'],'icon'=>'house','color'=>'gold'],
        ['label'=>'عقارات للبيع','val'=>$stats['for_sale'],'icon'=>'tag','color'=>'blue'],
        ['label'=>'عقارات للإيجار','val'=>$stats['for_rent'],'icon'=>'key','color'=>'green'],
        ['label'=>'إجمالي المستخدمين','val'=>$stats['total_users'],'icon'=>'people','color'=>'purple'],
        ['label'=>'إجمالي المشاهدات','val'=>number_format($stats['total_views']),'icon'=>'eye','color'=>'teal'],
        ['label'=>'عروض مميّزة','val'=>$stats['featured'],'icon'=>'star','color'=>'orange'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-6 col-lg-2">
        <div class="admin-stat-card color-<?php echo e($card['color']); ?>">
            <i class="bi bi-<?php echo e($card['icon']); ?>"></i>
            <div class="admin-stat-val"><?php echo e($card['val']); ?></div>
            <div class="admin-stat-lbl"><?php echo e($card['label']); ?></div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="row g-4 mb-4">
    
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5>الإضافات الشهرية <?php echo e(now()->year); ?></h5>
            </div>
            <canvas id="monthlyChart" height="80"></canvas>
        </div>
    </div>

    
    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5>توزيع أنواع العقارات</h5>
            </div>
            <canvas id="typeChart" height="160"></canvas>
        </div>
    </div>
</div>


<div class="admin-card">
    <div class="admin-card-header d-flex justify-content-between">
        <h5>أحدث العقارات المضافة</h5>
        <a href="<?php echo e(route('admin.properties.index')); ?>" class="nk-btn-gold btn-sm">عرض الكل</a>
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
                <?php $__currentLoopData = $recentProperties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($p->id); ?></td>
                    <td>
                        <a href="<?php echo e(route('properties.show', $p->slug)); ?>" class="text-gold text-decoration-none">
                            <?php echo e(Str::limit($p->title, 45)); ?>

                        </a>
                    </td>
                    <td><span class="nk-tag"><?php echo e($p->type_arabic); ?></span></td>
                    <td><span class="nk-cbadge nk-cbadge-<?php echo e($p->purpose); ?> d-inline-block"><?php echo e($p->purpose_arabic); ?></span></td>
                    <td><?php echo e($p->price_formatted); ?></td>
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
                    <td><?php echo e(number_format($p->views_count)); ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="<?php echo e(route('admin.properties.edit', $p)); ?>" class="admin-action-btn">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="<?php echo e(route('admin.properties.destroy', $p)); ?>" method="POST"
                                  onsubmit="return confirm('هل أنت متأكد من حذف هذا العقار؟')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="admin-action-btn danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Monthly Chart
const monthlyData = <?php echo json_encode($monthlyData->keyBy('month'), 15, 512) ?>;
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
const typeData = <?php echo json_encode($typeDistribution, 15, 512) ?>;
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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/mohammed/Desktop/nakheel1/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>