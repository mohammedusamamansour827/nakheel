<?php $__env->startSection('title', 'عقارات النخيل — ابحث عن وحدتك'); ?>

<?php $__env->startSection('content'); ?>


<section class="nk-hero">
    <img src="<?php echo e(asset('images/compound-gate.jpg')); ?>"
         alt="بوابة كمبوند النخيل الرئيسية"
         class="nk-hero-img">
    <div class="nk-hero-ov1"></div>
    <div class="nk-hero-ov2"></div>
    <div class="nk-hero-ov3"></div>

    <div class="nk-hero-content">

        <div class="nk-live-badge">
            <span class="nk-live-dot"></span>
            مباشر · <?php echo e($stats['total']); ?> وحدة متاحة الآن داخل الكمبوند
        </div>

        <h1 class="nk-hero-title">
            ابحث عن وحدتك<br>
            في <em>النخيل</em><br>
            بكل سهولة وثقة
        </h1>

        <p class="nk-hero-sub">
            بوابتك الوحيدة لعقارات كمبوند النخيل — التجمع الأول، القاهرة الجديدة.<br>
            لا واتساب، لا فيسبوك. فقط عقارات موثّقة وأسعار حقيقية.
        </p>

        
        <div class="nk-search-box">
            <form action="<?php echo e(route('properties.search')); ?>" method="GET">
                <div class="nk-search-tabs mb-3">
                    <button type="submit" name="purpose" value="sale"
                            class="nk-stab <?php echo e(request('purpose') !== 'rent' ? 'active' : ''); ?>">
                        للبيع
                    </button>
                    <button type="submit" name="purpose" value="rent"
                            class="nk-stab <?php echo e(request('purpose') === 'rent' ? 'active' : ''); ?>">
                        للإيجار
                    </button>
                </div>

                <div class="row g-2 mb-2">
                    <div class="col-6 col-md-4">
                        <select name="type" class="nk-sel">
                            <option value="">نوع الوحدة</option>
                            <option value="apartment">شقة</option>
                            <option value="villa">فيلا</option>
                            <option value="duplex">دوبلكس</option>
                            <option value="penthouse">بنت هاوس</option>
                            <option value="studio">ستوديو</option>
                            <option value="townhouse">تاون هاوس</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-4">
                        <select name="bedrooms" class="nk-sel">
                            <option value="">عدد الغرف</option>
                            <option value="1">1 غرفة</option>
                            <option value="2">2 غرفة</option>
                            <option value="3">3 غرف</option>
                            <option value="4">4 غرف</option>
                            <option value="5">5+ غرف</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-4">
                        <select name="max_price" class="nk-sel">
                            <option value="">نطاق السعر</option>
                            <option value="2000000">حتى 2 مليون</option>
                            <option value="5000000">حتى 5 مليون</option>
                            <option value="10000000">حتى 10 مليون</option>
                            <option value="20000000">حتى 20 مليون</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-4">
                        <select name="finishing" class="nk-sel">
                            <option value="">التشطيب</option>
                            <option value="super_lux">سوبر لوكس</option>
                            <option value="lux">لوكس</option>
                            <option value="semi_finished">نصف تشطيب</option>
                            <option value="core_shell">بدون تشطيب</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-4">
                        <select name="furnished" class="nk-sel">
                            <option value="">الفرش</option>
                            <option value="furnished">مفروشة</option>
                            <option value="semi_furnished">نصف مفروش</option>
                            <option value="unfurnished">غير مفروشة</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-4">
                        <select name="min_area" class="nk-sel">
                            <option value="">المساحة (من)</option>
                            <option value="50">50 م²</option>
                            <option value="100">100 م²</option>
                            <option value="150">150 م²</option>
                            <option value="200">200 م²</option>
                            <option value="300">300 م²</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="nk-btn-search w-100">
                    <i class="bi bi-search me-2"></i> ابحث الآن
                </button>
            </form>
        </div>
    </div>
</section>


<div class="nk-stats-strip">
    <div class="nk-stat">
        <span class="nk-stat-num"><?php echo e(number_format($stats['total'])); ?></span>
        <span class="nk-stat-lbl">إجمالي الوحدات</span>
    </div>
    <div class="nk-stat">
        <span class="nk-stat-num"><?php echo e(number_format($stats['for_sale'])); ?></span>
        <span class="nk-stat-lbl">وحدة للبيع</span>
    </div>
    <div class="nk-stat">
        <span class="nk-stat-num"><?php echo e(number_format($stats['for_rent'])); ?></span>
        <span class="nk-stat-lbl">وحدة للإيجار</span>
    </div>
    <div class="nk-stat">
        <span class="nk-stat-num"><?php echo e(number_format($stats['avg_per_m2'])); ?></span>
        <span class="nk-stat-lbl">متوسط سعر المتر (ج.م)</span>
    </div>
    <div class="nk-stat">
        <span class="nk-stat-num"><?php echo e($stats['verified_pct']); ?>%</span>
        <span class="nk-stat-lbl">عقارات موثّقة</span>
    </div>
</div>


<?php if($featured->count()): ?>
<section class="nk-sec nk-sec-alt">
    <div class="container">
        <div class="nk-sec-head">
            <div>
                <h2 class="nk-sec-title">الوحدات <em>المميّزة</em></h2>
                <p class="nk-sec-sub">أبرز العقارات المعروضة حالياً داخل النخيل</p>
            </div>
            <a href="<?php echo e(route('properties.index', ['featured' => 1])); ?>" class="nk-btn-all">عرض الكل <i class="bi bi-arrow-left ms-1"></i></a>
        </div>
        <div class="row g-3">
            <?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <?php echo $__env->make('components.property-card', ['property' => $property, 'featured' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>


<?php if($latest->count()): ?>
<section class="nk-sec">
    <div class="container">
        <div class="nk-sec-head">
            <div>
                <h2 class="nk-sec-title">أحدث <em>الإضافات</em></h2>
                <p class="nk-sec-sub">وحدات أُضيفت خلال الـ 48 ساعة الماضية</p>
            </div>
            <a href="<?php echo e(route('properties.index')); ?>" class="nk-btn-all">عرض الكل <i class="bi bi-arrow-left ms-1"></i></a>
        </div>
        <div class="row g-3">
            <?php $__currentLoopData = $latest; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <?php echo $__env->make('components.property-card', compact('property'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>


<section class="nk-sec nk-sec-alt">
    <div class="container">
        <div class="nk-sec-head">
            <div>
                <h2 class="nk-sec-title">لماذا <em>بوابة النخيل؟</em></h2>
                <p class="nk-sec-sub">نحل مشكلة البحث الفوضوي عبر الواتساب والفيسبوك للأبد</p>
            </div>
        </div>
        <div class="row g-3">
            <?php $__currentLoopData = [
                ['icon' => 'slash-circle', 'title' => 'لا فوضى فيسبوك', 'desc' => 'كل الوحدات في مكان واحد منظّم، بدلاً من التنقل بين آلاف المنشورات وإعادة النشر'],
                ['icon' => 'patch-check', 'title' => 'عقارات موثّقة', 'desc' => 'كل إعلان يمر بمراجعة يدوية للتحقق من صحة البيانات والأسعار قبل النشر'],
                ['icon' => 'currency-dollar', 'title' => 'أسعار حقيقية', 'desc' => 'لا سعر مبالغ فيه ولا غامض — شاهد متوسط سعر المتر الحقيقي للكمبوند'],
                ['icon' => 'lightning-charge', 'title' => 'بحث فوري', 'desc' => 'فلاتر متقدمة تضيّق نتائج البحث في ثوانٍ بالضبط حسب احتياجك'],
                ['icon' => 'bell', 'title' => 'تنبيهات فورية', 'desc' => 'فعّل تنبيهك وسنُرسل لك إشعاراً فور توفّر وحدة تطابق مواصفاتك بالضبط'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $why): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-md-4 col-lg">
                <div class="nk-why-card">
                    <div class="nk-why-icon">
                        <i class="bi bi-<?php echo e($why['icon']); ?>"></i>
                    </div>
                    <h5 class="nk-why-title"><?php echo e($why['title']); ?></h5>
                    <p class="nk-why-desc"><?php echo e($why['desc']); ?></p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="nk-sec">
    <div class="container">
        <div class="nk-sec-head">
            <div>
                <h2 class="nk-sec-title">ذكاء <em>الأسعار</em></h2>
                <p class="nk-sec-sub">تحليل حيّ لأسعار السوق داخل الكمبوند</p>
            </div>
            <a href="<?php echo e(route('price.intelligence')); ?>" class="nk-btn-all">التقرير الكامل <i class="bi bi-arrow-left ms-1"></i></a>
        </div>
        <div class="row g-3">
            <?php $__currentLoopData = [
                ['label' => 'متوسط سعر الشقة', 'val' => '3.8M', 'unit' => 'جنيه مصري', 'change' => '↑ 8% هذا الشهر'],
                ['label' => 'متوسط سعر الفيلا', 'val' => '11.2M', 'unit' => 'جنيه مصري', 'change' => '↑ 5% هذا الشهر'],
                ['label' => 'متوسط الدوبلكس', 'val' => '7.1M', 'unit' => 'جنيه مصري', 'change' => '↑ 6% هذا الشهر'],
                ['label' => 'سعر المتر المربع', 'val' => '42,500', 'unit' => 'ج.م / م²', 'change' => '↑ 12% سنوياً'],
                ['label' => 'متوسط الإيجار الشهري', 'val' => '22,000', 'unit' => 'ج.م / شهر', 'change' => '↑ 15% سنوياً'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $intel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-md-4 col-lg">
                <div class="nk-intel-card">
                    <div class="nk-intel-label"><?php echo e($intel['label']); ?></div>
                    <div class="nk-intel-val"><?php echo e($intel['val']); ?></div>
                    <div class="nk-intel-unit"><?php echo e($intel['unit']); ?></div>
                    <div class="nk-intel-change"><?php echo e($intel['change']); ?></div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="nk-sec pb-0">
    <div class="container">
        <div class="nk-alert-banner">
            <div>
                <h3 class="nk-alert-title">🔔 فعّل تنبيهك العقاري الآن</h3>
                <p class="nk-alert-sub">
                    حدد نوع الوحدة والميزانية وعدد الغرف — وسنُرسل لك إشعاراً فور إضافة وحدة تطابق ما تبحث عنه. مجاناً تماماً.
                </p>
            </div>
            <a href="<?php echo e(auth()->check() ? route('alerts.index') : route('register')); ?>" class="nk-btn-gold flex-shrink-0">
                ابدأ الآن — مجاناً
            </a>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/mohammed/Desktop/nakheel1/resources/views/pages/home.blade.php ENDPATH**/ ?>