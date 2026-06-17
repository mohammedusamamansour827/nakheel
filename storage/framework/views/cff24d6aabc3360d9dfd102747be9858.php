<?php $__env->startSection('title', 'ذكاء الأسعار — تحليل سوق العقارات'); ?>

<?php $__env->startSection('content'); ?>
<div style="padding-top:90px"></div>
<div class="container py-4">
    <div class="nk-sec-head mb-4">
        <div>
            <h1 class="nk-sec-title">ذكاء <em>الأسعار</em></h1>
            <p class="nk-sec-sub">تحليل حيّ وشامل لأسعار سوق عقارات كمبوند النخيل</p>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        <?php $__currentLoopData = [
            ['label'=>'متوسط سعر الشقة','val'=>number_format($data['avg_apartment']),'unit'=>'جنيه مصري','icon'=>'building'],
            ['label'=>'متوسط سعر الفيلا','val'=>number_format($data['avg_villa']),'unit'=>'جنيه مصري','icon'=>'house'],
            ['label'=>'متوسط سعر الدوبلكس','val'=>number_format($data['avg_duplex']),'unit'=>'جنيه مصري','icon'=>'layers'],
            ['label'=>'متوسط سعر المتر','val'=>number_format($data['avg_per_meter']),'unit'=>'ج.م / م²','icon'=>'bounding-box'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-lg-3">
            <div class="nk-intel-card text-center" style="padding:1.5rem">
                <i class="bi bi-<?php echo e($m['icon']); ?>" style="font-size:1.5rem;color:var(--gold);display:block;margin-bottom:0.7rem"></i>
                <div class="nk-intel-label"><?php echo e($m['label']); ?></div>
                <div class="nk-intel-val"><?php echo e($m['val']); ?></div>
                <div class="nk-intel-unit"><?php echo e($m['unit']); ?></div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-6">
            <div class="nk-chart-card">
                <div class="nk-chart-title">متوسط السعر حسب نوع الوحدة</div>
                <canvas id="typeChart" height="200"></canvas>
            </div>
        </div>

        
        <div class="col-lg-6">
            <div class="nk-chart-card">
                <div class="nk-chart-title">عدد الإضافات الشهرية</div>
                <canvas id="monthlyChart" height="200"></canvas>
            </div>
        </div>

        
        <div class="col-12">
            <div class="nk-chart-card">
                <div class="nk-chart-title mb-3">تفصيل متوسط السعر حسب النوع</div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>نوع الوحدة</th>
                                <th>عدد الوحدات</th>
                                <th>متوسط السعر</th>
                                <th>نسبة الإشغال</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $data['by_type']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <?php $types = ['apartment'=>'شقة','villa'=>'فيلا','duplex'=>'دوبلكس','penthouse'=>'بنت هاوس','studio'=>'ستوديو','townhouse'=>'تاون هاوس'] ?>
                                    <span class="nk-tag"><?php echo e($types[$row->type] ?? $row->type); ?></span>
                                </td>
                                <td><?php echo e($row->count); ?></td>
                                <td class="text-gold fw-bold"><?php echo e(number_format($row->avg_price)); ?> ج.م</td>
                                <td>
                                    <div style="background:rgba(255,255,255,0.05);border-radius:4px;height:6px;overflow:hidden;width:120px">
                                        <div style="background:var(--gold);height:100%;width:<?php echo e(min(100, ($row->count / max(1, $data['by_type']->sum('count'))) * 100)); ?>%"></div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
const typeData = <?php echo json_encode($data['by_type'], 15, 512) ?>;
const typeLabels = { apartment:'شقة', villa:'فيلا', duplex:'دوبلكس', penthouse:'بنت هاوس', studio:'ستوديو', townhouse:'تاون هاوس' };

new Chart(document.getElementById('typeChart'), {
    type: 'bar',
    data: {
        labels: typeData.map(t => typeLabels[t.type] || t.type),
        datasets: [{
            label: 'متوسط السعر (ج.م)',
            data: typeData.map(t => t.avg_price),
            backgroundColor: 'rgba(201,168,76,0.25)',
            borderColor: '#C9A84C',
            borderWidth: 2,
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { labels: { color: '#E8E0D0', font: { family: 'Cairo' } } } },
        scales: {
            x: { ticks: { color: '#8A8070', font:{family:'Cairo'} }, grid: { color: 'rgba(255,255,255,0.04)' } },
            y: { ticks: { color: '#8A8070', callback: v => v.toLocaleString('ar-EG') + ' ج.م' }, grid: { color: 'rgba(255,255,255,0.04)' } }
        }
    }
});

const monthlyData = <?php echo json_encode($data['monthly'], 15, 512) ?>;
const months = ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'];
const sorted = [...monthlyData].sort((a,b)=>a.month-b.month);

new Chart(document.getElementById('monthlyChart'), {
    type: 'line',
    data: {
        labels: sorted.map(d => months[d.month-1]),
        datasets: [{
            label: 'وحدات مضافة',
            data: sorted.map(d => d.count),
            borderColor: '#C9A84C',
            backgroundColor: 'rgba(201,168,76,0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#C9A84C',
            pointRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { labels: { color: '#E8E0D0', font: { family: 'Cairo' } } } },
        scales: {
            x: { ticks: { color: '#8A8070', font:{family:'Cairo'} }, grid: { color: 'rgba(255,255,255,0.04)' } },
            y: { ticks: { color: '#8A8070' }, grid: { color: 'rgba(255,255,255,0.04)' } }
        }
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/mohammed/Desktop/nakheel1/resources/views/pages/price-intelligence.blade.php ENDPATH**/ ?>